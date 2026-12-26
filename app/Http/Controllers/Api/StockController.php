<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StockBatchResource;
use App\Http\Resources\StockCardRowResource;
use App\Http\Resources\StockSummaryRowResource;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Warehouse;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\JsonResponse;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'product_id' => ['sometimes', 'integer'],
            'warehouse_id' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'in:available,quarantine,disposed'],
            'expiring_within_days' => ['sometimes', 'integer', 'min:1'],
            'expired' => ['sometimes', 'in:true,false,1,0'],
            'include_empty' => ['sometimes', 'in:true,false,1,0'],
        ]);

        $includeEmpty = filter_var($filters['include_empty'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $expiredOnly = array_key_exists('expired', $filters)
            ? filter_var($filters['expired'], FILTER_VALIDATE_BOOLEAN)
            : null;

        $query = StockBatch::query()
            ->with(['product:id,code,name'])
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->when(! $includeEmpty, fn ($q) => $q->where('qty_on_hand', '>', 0))
            ->when($filters['product_id'] ?? null, fn ($q, $v) => $q->where('product_id', $v))
            ->when($filters['warehouse_id'] ?? null, fn ($q, $v) => $q->where('warehouse_id', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($expiredOnly === true, fn ($q) => $q->whereDate('expiry_date', '<', today()))
            ->when($expiredOnly === false, fn ($q) => $q->whereDate('expiry_date', '>=', today()))
            ->when(isset($filters['expiring_within_days']), function ($q) use ($filters) {
                $days = (int) $filters['expiring_within_days'];
                $q->whereDate('expiry_date', '>=', today())
                    ->whereDate('expiry_date', '<=', today()->addDays($days));
            })
            ->orderBy('expiry_date')
            ->orderBy('id');

        return ApiResponse::paginated($query->paginate((int) ($filters['per_page'] ?? 20)), StockBatchResource::class);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $canViewCost = $user->hasPermission('products.view_cost');

        $data = $request->validate(
            [
                'warehouse_id' => [
                    'required',
                    'integer',
                    function ($a, $v, $fail) use ($tenantId, $branchId) {
                        if (
                            ! Warehouse::query()
                                ->where('tenant_id', $tenantId)
                                ->where('branch_id', $branchId)
                                ->whereKey($v)
                                ->exists()
                        ) {
                            $fail('Gudang tidak valid untuk cabang ini');
                        }
                    },
                ],
                'product_id' => ['required', 'integer'],
                'batch_number' => ['required', 'string', 'max:255'],
                'expiry_date' => ['sometimes', 'nullable', 'date'],
                'qty' => ['required', 'numeric', 'gt:0'],
                'status' => ['sometimes', 'in:available,quarantine'],
                'cost_per_base' => ['sometimes', 'numeric', 'min:0'],
            ]
        );

        $batchNumber = trim((string) $data['batch_number']);
        $expiryDate = $data['expiry_date'] ?? null;

        // Identitas lot unik per (tenant, cabang, gudang, produk, batch_number, expiry_date).
        // Input manual adalah stok pembuka; lot yang sama tidak boleh dibuat dua baris
        // karena membingungkan FEFO, kartu stok, dan nilai stok. Penambahan lot yang
        // sama harus lewat posting pembelian (baris receipt baru per faktur pembelian)
        // atau koreksi stok opname, bukan baris opening kedua.
        $duplicate = StockBatch::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->where('warehouse_id', $data['warehouse_id'])
            ->where('product_id', $data['product_id'])
            ->whereRaw('LOWER(TRIM(batch_number)) = ?', [Str::lower($batchNumber)])
            ->when(empty($expiryDate), fn ($q) => $q->whereNull('expiry_date'), fn ($q) => $q->whereDate('expiry_date', $expiryDate))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'batch_number' => ['Batch dengan nomor, produk, gudang, dan tanggal kedaluwarsa yang sama sudah ada. Gunakan batch yang sudah ada, atau catat penambahan stok lewat Pembelian (posting faktur) / Stok Opname.'],
            ]);
        }

        $cost = $canViewCost ? (string) ($data['cost_per_base'] ?? '0.00') : '0.00';

        $batch = StockBatch::query()
            ->getConnection()->transaction(
                fn () => tap(
                    StockBatch::query()->create([
                        'tenant_id' => $tenantId,
                        'branch_id' => $branchId,
                        'warehouse_id' => $data['warehouse_id'],
                        'product_id' => $data['product_id'],
                        'batch_number' => $batchNumber,
                        'expiry_date' => $expiryDate,
                        'qty_on_hand' => $data['qty'],
                        'cost_per_base' => $cost,
                        'status' => $data['status'] ?? 'available',
                        'created_by' => $user->id,
                        'updated_by' => $user->id,

                    ]),
                    function (StockBatch $batch) use ($data, $cost, $tenantId, $branchId, $user) {
                        StockMovement::query()->create([
                            'tenant_id' => $tenantId,
                            'branch_id' => $branchId,
                            'warehouse_id' => $data['warehouse_id'],
                            'product_id' => $data['product_id'],
                            'stock_batch_id' => $batch->id,
                            'movement_type' => 'opening',
                            'qty_change' => $data['qty'],
                            'unit_cost' => $cost,
                            'ref_type' => 'stock_batches',
                            'ref_id' => $batch->id,
                            'movement_at' => now(),
                            'created_by' => $user->id,
                        ]);
                    }
                )
            );

        return $this->detailedResponse($batch, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);
        $user = $request->user();

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }
        $batch = $this->scopedBatch($user->tenant_id, $branchId, $id);

        return $this->detailedResponse($batch);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $data = $request->validate([
            'status' => ['required', 'in:available,quarantine'],
        ]);

        $batch = $this->scopedBatch($request->user()->tenant_id, $branchId, $id);
        $batch->update([
            'status' => $data['status'],
            'updated_by' => $request->user()->id,
        ]);

        return $this->detailedResponse($batch);
    }

    public function summary(Request $request): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();
        $tenantId = $user->tenant_id;
        $canViewCost = $user->hasPermission('products.view_cost');

        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
            'warehouse_id' => ['sometimes', 'integer'],
            'product_category_id' => ['sometimes', 'integer'],
            'below_min' => ['sometimes', 'in:true,false,1,0'],
        ]);

        $belowMin = array_key_exists('below_min', $filters)
            ? filter_var($filters['below_min'], FILTER_VALIDATE_BOOLEAN)
            : null;

        $query = Product::query()
            ->select([
                'products.id',
                'products.code',
                'products.name',
                'products.base_unit_id',
                'products.min_stock_base',
                DB::raw('SUM(sb.qty_on_hand) AS qty_total_base'),
                DB::raw("SUM(CASE WHEN sb.status = 'available' AND (sb.expiry_date IS NULL OR sb.expiry_date >= CURRENT_DATE) THEN sb.qty_on_hand ELSE 0 END) AS qty_ready_sale_base"),
                DB::raw("SUM(CASE WHEN sb.status = 'quarantine' THEN sb.qty_on_hand ELSE 0 END) AS qty_quarantine_base"),
                DB::raw('SUM(CASE WHEN sb.expiry_date < CURRENT_DATE THEN sb.qty_on_hand ELSE 0 END) AS qty_expired_base'),
                DB::raw('MIN(sb.expiry_date) FILTER (WHERE sb.qty_on_hand > 0 AND sb.expiry_date >= CURRENT_DATE) AS nearest_expiry_date'),
                DB::raw('SUM(sb.qty_on_hand * sb.cost_per_base) AS weighted_cost_sum'),
            ])
            ->join('stock_batches as sb', function ($join) use ($tenantId, $branchId, $filters) {
                $join->on('sb.product_id', '=', 'products.id')
                    ->where('sb.tenant_id', $tenantId)
                    ->where('sb.branch_id', $branchId)
                    ->whereIn('sb.status', ['available', 'quarantine']);

                if (! empty($filters['warehouse_id'])) {
                    $join->where('sb.warehouse_id', $filters['warehouse_id']);
                }
            })
            ->where('products.tenant_id', $tenantId)
            ->where('products.is_active', true)
            ->when($filters['q'] ?? null, function ($q) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $q->where(fn ($sub) => $sub->where('products.code', 'ilike', $term)
                    ->orWhere('products.name', 'ilike', $term)
                    ->orWhere('products.generic_name', 'ilike', $term));
            })
            ->when($filters['product_category_id'] ?? null, fn ($q, $v) => $q->where('products.product_category_id', $v))
            ->groupBy('products.id', 'products.code', 'products.name', 'products.base_unit_id', 'products.min_stock_base')
            ->when($belowMin !== null, function ($q) use ($belowMin) {
                $op = $belowMin ? '<' : '>=';
                $q->havingRaw("SUM(CASE WHEN sb.status = 'available' AND (sb.expiry_date IS NULL OR sb.expiry_date >= CURRENT_DATE) THEN sb.qty_on_hand ELSE 0 END) {$op} products.min_stock_base");
            })
            ->orderBy('products.name')
            ->orderBy('products.id');

        $paginator = $query->paginate((int) ($filters['per_page'] ?? 20));

        // avg_cost_per_base = rata-rata berbobot qty (bcmath), hanya dengan products.view_cost.
        $rows = $paginator->getCollection()->map(function (Product $product) use ($canViewCost) {
            $product->avg_cost_per_base = $canViewCost && bccomp((string) $product->qty_total_base, '0', 4) > 0
                ? bcdiv((string) $product->weighted_cost_sum, (string) $product->qty_total_base, 2)
                : null;

            return $product;
        });
        $paginator->setCollection($rows);

        return ApiResponse::paginated($paginator, StockSummaryRowResource::class);
    }

    public function card(Request $request): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $user = $request->user();
        $tenantId = $user->tenant_id;
        $canViewCost = $user->hasPermission('products.view_cost');

        $data = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('tenant_id', $tenantId)->where('is_active', true),
            ],
            'warehouse_id' => ['sometimes', 'integer'],
            'stock_batch_id' => ['sometimes', 'integer'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date'],
            'movement_type' => ['sometimes', 'in:opening,purchase_in,sale_out,sale_return_in,purchase_return_out,transfer_out,transfer_in,opname_adjust,disposal_out,compounding_out,correction'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        if (
            ! empty($data['warehouse_id']) && ! Warehouse::query()
                ->where('tenant_id', $tenantId)
                ->where('branch_id', $branchId)
                ->whereKey($data['warehouse_id'])
                ->exists()
        ) {
            return ApiResponse::error('validation_failed', 'Gudang tidak valid untuk cabang ini.', 422, [
                'errors' => ['warehouse_id' => ['Gudang tidak valid untuk cabang ini']],
            ]);
        }

        $base = StockMovement::query()
            ->where('stock_movements.tenant_id', $tenantId)
            ->where('stock_movements.branch_id', $branchId)
            ->where('stock_movements.product_id', $data['product_id']);

        // opening_balance_base = saldo sebelum `from` (per produk + gudang).
        $openingBalance = '0.0000';
        if (! empty($data['from'])) {
            $openingQuery = (clone $base)
                ->where('stock_movements.movement_at', '<', Carbon::parse($data['from'])->startOfDay());

            if (! empty($data['warehouse_id'])) {
                $openingQuery->where('stock_movements.warehouse_id', $data['warehouse_id']);
            }

            $openingBalance = bcadd('0', (string) $openingQuery->sum('qty_change'), 4);
        }

        // Window dihitung sebelum LIMIT/OFFSET => balance_after tetap benar di halaman mana pun.
        $query = (clone $base)
            ->select([
                'stock_movements.*',
                'sb.batch_number',
                'sb.expiry_date',
                DB::raw('SUM(stock_movements.qty_change) OVER (PARTITION BY stock_movements.warehouse_id ORDER BY stock_movements.movement_at, stock_movements.id) AS balance_after'),
            ])
            ->join('stock_batches as sb', 'sb.id', '=', 'stock_movements.stock_batch_id')
            ->when($data['warehouse_id'] ?? null, fn ($q, $v) => $q->where('stock_movements.warehouse_id', $v))
            ->when($data['stock_batch_id'] ?? null, fn ($q, $v) => $q->where('stock_movements.stock_batch_id', $v))
            ->when($data['from'] ?? null, fn ($q, $v) => $q->whereDate('stock_movements.movement_at', '>=', $v))
            ->when($data['to'] ?? null, fn ($q, $v) => $q->whereDate('stock_movements.movement_at', '<=', $v))
            ->when($data['movement_type'] ?? null, fn ($q, $v) => $q->where('stock_movements.movement_type', $v))
            ->orderBy('stock_movements.movement_at')
            ->orderBy('stock_movements.id');

        $paginator = $query->paginate((int) ($data['per_page'] ?? 20));
        $rows = $paginator->getCollection();
        $byType = $rows->groupBy('ref_type');
        $docNumbers = [];

        // purchase_in / purchase_return_out -> ref_type 'purchase_items'
        $purchaseItemIds = $byType->get('purchase_items')?->pluck('ref_id')->filter()->all() ?? [];
        if ($purchaseItemIds !== []) {
            $itemToPurchase = PurchaseItem::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $purchaseItemIds)
                ->pluck('purchase_id', 'id');
            $purchaseNumbers = Purchase::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $itemToPurchase->unique()->filter()->all())
                ->pluck('number', 'id');
            foreach ($itemToPurchase as $itemId => $purchaseId) {
                $docNumbers['purchase_items'][$itemId] = $purchaseNumbers->get($purchaseId);
            }
        }

        // sale_out / sale_return_in -> ref_type 'sale_items'
        $saleItemIds = $byType->get('sale_items')?->pluck('ref_id')->filter()->all() ?? [];
        if ($saleItemIds !== []) {
            $itemToSale = SaleItem::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $saleItemIds)
                ->pluck('sale_id', 'id');
            $saleNumbers = Sale::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $itemToSale->unique()->filter()->all())
                ->pluck('number', 'id');
            foreach ($itemToSale as $itemId => $saleId) {
                $docNumbers['sale_items'][$itemId] = $saleNumbers->get($saleId);
            }
        }

        // opname_adjust -> ref_type 'stock_opname_items' (ERD v3): ref_id = stock_opname_items.id,
        // nomor dokumen diambil lewat header stock_opnames.
        $opnameItemIds = $byType->get('stock_opname_items')?->pluck('ref_id')->filter()->all() ?? [];
        if ($opnameItemIds !== []) {
            $itemToOpname = StockOpnameItem::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $opnameItemIds)
                ->pluck('stock_opname_id', 'id');
            $opnameNumbers = StockOpname::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $itemToOpname->unique()->filter()->all())
                ->pluck('number', 'id');
            foreach ($itemToOpname as $itemId => $opnameId) {
                $docNumbers['stock_opname_items'][$itemId] = $opnameNumbers->get($opnameId);
            }
        }

        // Legacy: movement lama dengan ref_type 'stock_opnames' (ref_id = stock_opnames.id).
        $opnameIds = $byType->get('stock_opnames')?->pluck('ref_id')->filter()->all() ?? [];
        if ($opnameIds !== []) {
            $docNumbers['stock_opnames'] = StockOpname::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $opnameIds)
                ->pluck('number', 'id')
                ->all();
        }

        $rows->each(function (StockMovement $row) use ($docNumbers, $canViewCost) {
            $row->ref_document_number = $docNumbers[$row->ref_type][$row->ref_id] ?? null;
            $row->can_view_cost = $canViewCost;
        });

        $product = Product::query()
            ->where('tenant_id', $tenantId)
            ->findOrFail($data['product_id']);

        return response()->json([
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'code' => $product->code,
                    'name' => $product->name,
                    'base_unit_id' => $product->base_unit_id,
                ],
                'opening_balance_base' => $openingBalance,
                'rows' => StockCardRowResource::collection($rows)->resolve(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'from' => $paginator->firstItem(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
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

    private function scopedBatch(int $tenantId, int $branchId, string $id): StockBatch
    {
        return StockBatch::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->findOrFail($id);
    }

    private function detailedResponse(StockBatch $batch, int $status = 200): JsonResponse
    {
        $batch->loadMissing(['product:id,code,name']);

        return ApiResponse::data(new StockBatchResource($batch), $status);
    }
}
