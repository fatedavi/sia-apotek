<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StockOpnameResource;
use App\Models\DocumentSequence;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockOpnameController extends Controller
{
    /**
     * Daftar opname (items kosong pada daftar, sesuai kontrak).
     */
    public function index(Request $request): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'warehouse_id' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'in:draft,counting,approved,canceled'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date'],
        ]);

        $opnames = StockOpname::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->where('branch_id', $branchId)
            ->when($filters['warehouse_id'] ?? null, fn ($q, $v) => $q->where('warehouse_id', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('opname_date', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('opname_date', '<=', $v))
            ->latest('id')
            ->paginate((int) ($filters['per_page'] ?? 20));

        return ApiResponse::paginated($opnames, StockOpnameResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();
        $tenantId = $user->tenant_id;

        $data = $request->validate([
            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id')
                    ->where('tenant_id', $tenantId)
                    ->where('branch_id', $branchId),
            ],
            'opname_date' => ['required', 'date'],
            'product_ids' => ['sometimes', 'nullable', 'array'],
            'product_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('products', 'id')
                    ->where('tenant_id', $tenantId)
                    ->where('is_active', true),
            ],
        ]);

        // normalisasi product_ids
        $productIds = array_values(array_unique(array_map('intval', $data['product_ids'] ?? [])));
        $productIds = $productIds === [] ? null : $productIds;

        $opname = StockOpname::query()
            ->getConnection()
            ->transaction(function () use ($data, $tenantId, $branchId, $user, $productIds) {
                return StockOpname::query()->create([
                    'tenant_id' => $tenantId,
                    'branch_id' => $branchId,
                    'warehouse_id' => $data['warehouse_id'],
                    'product_ids' => $productIds,
                    'number' => $this->nextNumber($tenantId, $branchId, $user->id),
                    'opname_date' => $data['opname_date'],
                    'status' => 'draft',
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

            });

        return $this->opnameResponse($opname, 201);

    }

    public function show(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $opname = $this->scopedOpname($request->user()->tenant_id, $branchId, $id);

        return $this->opnameResponse($opname);
    }

    public function start(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();

        $opname = StockOpname::query()
            ->getConnection()
            ->transaction(function () use ($user, $branchId, $id) {
                $opname = StockOpname::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->findOrFail($id);
                if ($opname->status !== 'draft') {
                    return ApiResponse::error('conflict', 'Only draft stock opnames can be started.', 409);
                }
                /** @var Collection<int, StockBatch> $batches */
                $batches = StockBatch::query()
                    ->where('tenant_id', $opname->tenant_id)
                    ->where('branch_id', $opname->branch_id)
                    ->where('warehouse_id', $opname->warehouse_id)
                    ->where('qty_on_hand', '>', 0)
                    ->whereIn('status', ['available', 'quarantine'])
                    ->when(
                        is_array($opname->product_ids) && $opname->product_ids !== [],
                        fn ($q) => $q->whereIn('product_id', $opname->product_ids)
                    )
                    ->orderBy('id')
                    ->get(['id', 'qty_on_hand']);
                $now = now();
                $items = $batches->map(fn (StockBatch $batch) => [
                    'tenant_id' => $opname->tenant_id,
                    'stock_opname_id' => $opname->id,
                    'stock_batch_id' => $batch->id,
                    'qty_system' => $batch->qty_on_hand, // snapshot
                    'qty_physical' => null,               // belum dihitung (nullable)
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                if ($items !== []) {
                    StockOpnameItem::query()->insert($items);
                }
                $opname->update([
                    'status' => 'counting',
                    'updated_by' => $user->id,
                ]);

                return $opname;
            });
        if ($opname instanceof JsonResponse) {
            return $opname;
        }

        return $this->opnameResponse($opname);

    }

    public function updateItems(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();

        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.stock_batch_id' => ['required', 'integer', 'distinct'],
            'items.*.qty_physical' => ['required', 'numeric', 'min:0'],
        ]);

        $opname = StockOpname::query()
            ->getConnection()
            ->transaction(function () use ($user, $branchId, $data, $id) {
                $opname = StockOpname::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($opname->status !== 'counting') {
                    return ApiResponse::error('conflict', 'Stock opname items can only be updated while counting.', 409);
                }

                $items = collect($data['items'])->keyBy('stock_batch_id');
                $opnameItems = StockOpnameItem::query()
                    ->where('tenant_id', $opname->tenant_id)
                    ->where('stock_opname_id', $opname->id)
                    ->whereIn('stock_batch_id', $items->keys()->all())
                    ->get()
                    ->keyBy('stock_batch_id');

                $missing = $items->keys()->diff($opnameItems->keys());
                if ($missing->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => ['Beberapa stock_batch_id tidak termasuk dalam opname ini.'],
                    ]);
                }
                $now = now();
                foreach ($opnameItems as $stockBatchId => $item) {
                    $item->update([
                        'qty_physical' => (string) $items->get($stockBatchId)['qty_physical'],
                        'updated_by' => $user->id,
                        'updated_at' => $now,
                    ]);
                }
                $opname->update(['updated_by' => $user->id]);

                return $opname;
            });
        if ($opname instanceof JsonResponse) {
            return $opname;
        }

        return $this->opnameResponse($opname);

    }

    public function cancel(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();

        $opname = StockOpname::query()
            ->getConnection()
            ->transaction(function () use ($user, $branchId, $id) {
                $opname = StockOpname::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if (! in_array($opname->status, ['draft', 'counting'], true)) {
                    return ApiResponse::error('conflict', 'Only draft or counting stock opnames can be canceled.', 409);
                }
                $opname->update([
                    'status' => 'canceled',
                    'updated_by' => $user->id,
                ]);

                return $opname;
            });
        if ($opname instanceof JsonResponse) {
            return $opname;
        }

        return $this->opnameResponse($opname);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();

        $opname = StockOpname::query()
            ->getConnection()
            ->transaction(function () use ($user, $branchId, $id) {
                $opname = StockOpname::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($opname->status !== 'counting') {
                    return ApiResponse::error('conflict', 'Only counting stock opnames can be approved.', 409);
                }
                $items = StockOpnameItem::query()
                    ->where('tenant_id', $opname->tenant_id)
                    ->where('stock_opname_id', $opname->id)
                    ->orderBy('stock_batch_id')
                    ->get();

                if ($items->contains(fn (StockOpnameItem $item) => $item->qty_physical === null)) {
                    return ApiResponse::error('conflict', 'All stock opname items must be counted before approval.', 409);
                }

                $batches = StockBatch::query()
                    ->where('tenant_id', $opname->tenant_id)
                    ->where('branch_id', $opname->branch_id)
                    ->whereIn('id', $items->pluck('stock_batch_id')->all())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $now = now();
                // 1) Hitung & validasi dulu (tanpa mutasi) agar insufficient_stock tidak commit sebagian.
                $planned = [];
                foreach ($items as $item) {
                    $batch = $batches->get($item->stock_batch_id);

                    if ($batch === null) {
                        return ApiResponse::error('conflict', 'Stock batch for opname item is missing.', 409);
                    }
                    $diff = bcsub((string) $item->qty_physical, (string) $item->qty_system, 4);
                    $newQty = bcadd((string) $batch->qty_on_hand, $diff, 4);

                    if (bccomp($newQty, '0', 4) < 0) {
                        return ApiResponse::error('insufficient_stock', 'Stock adjustment would result in negative stock.', 409, [
                            'stock_batch_id' => $batch->id,
                        ]);

                    }
                    $planned[] = [
                        'item' => $item,
                        'batch' => $batch,
                        'diff' => $diff,
                        'new_qty' => $newQty,
                    ];
                }
                // 2) Terapkan ke stok saat ini + tulis movement opname_adjust.
                foreach ($planned as $row) {
                    /** @var StockOpnameItem $item */
                    $item = $row['item'];
                    /** @var StockBatch $batch */
                    $batch = $row['batch'];

                    // Selisih 0: tidak perlu movement/ubah qty, tapi opname tetap bisa di-approve.
                    if (bccomp($row['diff'], '0', 4) === 0) {
                        continue;
                    }

                    $batch->update([
                        'qty_on_hand' => $row['new_qty'],
                        'updated_by' => $user->id,
                    ]);

                    StockMovement::query()->create([
                        'tenant_id' => $opname->tenant_id,
                        'branch_id' => $opname->branch_id,
                        'warehouse_id' => $batch->warehouse_id,
                        'product_id' => $batch->product_id,
                        'stock_batch_id' => $batch->id,
                        'movement_type' => 'opname_adjust',
                        'qty_change' => $row['diff'],
                        'unit_cost' => $batch->cost_per_base,
                        // ERD v3: opname_adjust menunjuk stock_opname_items.id
                        'ref_type' => 'stock_opname_items',
                        'ref_id' => $item->id,
                        'movement_at' => $now,
                        'created_by' => $user->id,
                    ]);
                }

                $opname->update([
                    'status' => 'approved',
                    'approved_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                return $opname;
            });

        if ($opname instanceof JsonResponse) {
            return $opname;
        }

        return $this->opnameResponse($opname);
    }

    private function branchId(Request $request): ?int
    {
        $branchId = $request->attributes->get('branch_id') ?? $request->header('X-Branch-Id');

        return blank($branchId) ? null : (int) $branchId;
    }

    private function missingBranchHeader(): JsonResponse
    {
        return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422, [
            'errors' => ['X-Branch-Id' => ['Header X-Branch-Id wajib diisi.']],
        ]);
    }

    private function opnameResponse(StockOpname $opname, int $status = 200): JsonResponse
    {
        $opname->loadMissing(['items.stockBatch.product:id,name']);

        return ApiResponse::data(new StockOpnameResource($opname), $status);
    }

    private function nextNumber(int $tenantId, int $branchId, int $userId): string
    {
        $period = now()->format('Y');

        $sequence = DocumentSequence::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->where('doc_type', 'stock_opname')
            ->where('period', $period)
            ->lockForUpdate()
            ->first();

        if ($sequence === null) {
            $sequence = DocumentSequence::query()->create([
                'tenant_id' => $tenantId,
                'branch_id' => $branchId,
                'doc_type' => 'stock_opname',
                'period' => $period,
                'prefix' => 'SO',
                'last_number' => 0,
                'created_by' => $userId,
            ]);
        }

        $sequence->increment('last_number');

        return sprintf('%s-%s-%04d', $sequence->prefix, $period, $sequence->last_number);
    }

    private function scopedOpname(int $tenantId, int $branchId, string $id): StockOpname
    {
        return StockOpname::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->findOrFail($id);
    }
}
