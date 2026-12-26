<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseResource;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\DocumentSequence;
use App\Models\ProductCost;
use App\Models\ProductUnit;
use App\Models\Purchase;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Warehouse;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PurchasingController extends Controller
{
    /**
     * Daftar pembelian (items kosong pada daftar, sesuai kontrak).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $purchases = Purchase::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->when($request->query('supplier_id'), fn ($q, $v) => $q->where('supplier_id', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('payment_status') === 'unpaid', fn ($q) => $q->where('paid_amount', 0))
            ->when($request->query('payment_status') === 'paid', fn ($q) => $q->whereColumn('paid_amount', '>=', 'total_amount'))
            ->when($request->query('payment_status') === 'partial', fn ($q) => $q
                ->where('paid_amount', '>', 0)
                ->whereColumn('paid_amount', '<', 'total_amount'))
            ->when($request->query('q'), function ($q, $v) {
                $q->where(function ($inner) use ($v) {
                    $inner->where('number', 'ilike', "%{$v}%")
                        ->orWhere('supplier_invoice_number', 'ilike', "%{$v}%")
                        ->orWhereHas('supplier', fn ($s) => $s
                            ->where('code', 'ilike', "%{$v}%")
                            ->orWhere('name', 'ilike', "%{$v}%"));
                });
            })
            ->when($request->query('from'), fn ($q, $v) => $q->whereDate('invoice_date', '>=', $v))
            ->when($request->query('to'), fn ($q, $v) => $q->whereDate('invoice_date', '<=', $v))
            ->latest('id')
            ->paginate($request->integer('per_page', 15));

        return ApiResponse::paginated($purchases, PurchaseResource::class);
    }

    /** Buat faktur pembelian (pending, belum mengubah stok). */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }
        $request->merge(['branch_id' => $branchId]);

        $data = $request->validate($this->purchaseRules($tenantId, $branchId));
        $data['due_date'] = $this->resolveDueDate($data, $tenantId);
        $tenant = Tenant::query()->findOrFail($tenantId);
        $userId = $user->id;

        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($data, $tenant, $tenantId, $branchId, $userId) {
                $calculated = $this->calculateLines(
                    $data['items'],
                    $tenant,
                    $tenantId,
                    $userId,
                    (string) ($data['discount_amount'] ?? 0),
                );

                $header = Purchase::query()->create([
                    'tenant_id' => $tenantId,
                    'branch_id' => $data['branch_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'number' => $this->nextNumber($tenantId, $branchId, $userId),
                    'supplier_id' => $data['supplier_id'],
                    'supplier_invoice_number' => $data['supplier_invoice_number'],
                    'invoice_date' => $data['invoice_date'],
                    'received_date' => $data['received_date'],
                    'due_date' => $data['due_date'],
                    'status' => 'pending',
                    'subtotal_amount' => $calculated['subtotal'],
                    'discount_amount' => $calculated['discount_total'],
                    'tax_amount' => $calculated['tax_total'],
                    'total_amount' => $calculated['total'],
                    'paid_amount' => '0.00',
                    'created_by' => $userId,
                ]);

                $header->items()->createMany($calculated['lines']);

                return $header;
            });

        return $this->detailResponse($purchase, 201);
    }

    /** Detail pembelian. */
    public function show(Request $request, string $id): JsonResponse
    {
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $purchase = $this->scopedPurchase($request->user()->tenant_id, $branchId, $id);

        return $this->detailResponse($purchase);
    }

    /** Ubah pembelian (hanya pending). */
    public function update(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $purchase = $this->scopedPurchase($tenantId, $branchId, $id);

        if ($purchase->status !== 'pending') {
            return ApiResponse::error('conflict', 'Only pending purchases can be updated.', 409);
        }

        $request->merge(['branch_id' => $branchId]);
        $data = $request->validate($this->purchaseRules($tenantId, $branchId));
        $data['due_date'] = $this->resolveDueDate($data, $tenantId);
        $tenant = Tenant::query()->findOrFail($tenantId);

        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($purchase, $data, $tenant, $tenantId, $user) {
                $calculated = $this->calculateLines(
                    $data['items'],
                    $tenant,
                    $tenantId,
                    $user->id,
                    (string) ($data['discount_amount'] ?? 0),
                );

                $purchase->update([
                    'warehouse_id' => $data['warehouse_id'],
                    'supplier_id' => $data['supplier_id'],
                    'supplier_invoice_number' => $data['supplier_invoice_number'],
                    'invoice_date' => $data['invoice_date'],
                    'received_date' => $data['received_date'],
                    'due_date' => $data['due_date'],
                    'subtotal_amount' => $calculated['subtotal'],
                    'discount_amount' => $calculated['discount_total'],
                    'tax_amount' => $calculated['tax_total'],
                    'total_amount' => $calculated['total'],
                    'updated_by' => $user->id,
                ]);

                $purchase->items()->delete();
                $purchase->items()->createMany($calculated['lines']);

                return $purchase;
            });

        return $this->detailResponse($purchase);
    }

    /**
     * Posting pembelian: stok masuk (batch + movement + product_costs).
     * Satu database transaction.
     */
    public function post(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($tenantId, $branchId, $id, $user) {
                $purchase = Purchase::query()
                    ->where('tenant_id', $tenantId)
                    ->where('branch_id', $branchId)
                    ->with('items')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($purchase->status !== 'pending') {
                    return ApiResponse::error('conflict', 'Only pending purchases can be posted.', 409);
                }

                foreach ($purchase->items as $item) {
                    // Cost per base = (line_total_amount - tax_amount) / qty_base
                    $netExTax = bcsub((string) $item->line_total_amount, (string) $item->tax_amount, 2);
                    $costPerBase = bccomp((string) $item->qty_base, '0', 4) === 1
                        ? bcdiv($netExTax, (string) $item->qty_base, 2)
                        : '0.00';

                    $batch = StockBatch::query()->create([
                        'tenant_id' => $tenantId,
                        'branch_id' => $purchase->branch_id,
                        'warehouse_id' => $purchase->warehouse_id,
                        'product_id' => $item->product_id,
                        'batch_number' => $item->batch_number,
                        'expiry_date' => $item->expiry_date,
                        'qty_on_hand' => $item->qty_base,
                        'cost_per_base' => $costPerBase,
                        'status' => 'available',
                        'created_by' => $user->id,
                    ]);

                    StockMovement::query()->create([
                        'tenant_id' => $tenantId,
                        'branch_id' => $purchase->branch_id,
                        'warehouse_id' => $purchase->warehouse_id,
                        'product_id' => $item->product_id,
                        'stock_batch_id' => $batch->id,
                        'movement_type' => 'purchase_in',
                        'qty_change' => $item->qty_base,
                        'unit_cost' => $costPerBase,
                        'ref_type' => 'purchase_items',
                        'ref_id' => $item->id,
                        'movement_at' => now(),
                        'created_at' => now(),
                        'created_by' => $user->id,
                    ]);

                    $item->update([
                        'stock_batch_id' => $batch->id,
                        'updated_by' => $user->id,
                    ]);

                    // Moving average per (tenant, branch, product)
                    $oldOnHand = (string) StockBatch::query()
                        ->where('tenant_id', $tenantId)
                        ->where('branch_id', $purchase->branch_id)
                        ->where('product_id', $item->product_id)
                        ->whereKeyNot($batch->id)
                        ->sum('qty_on_hand');

                    $costRow = ProductCost::query()
                        ->where('tenant_id', $tenantId)
                        ->where('branch_id', $purchase->branch_id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    $oldAvg = $costRow ? (string) $costRow->avg_cost_per_base : '0.00';
                    $newQty = (string) $item->qty_base;
                    $denom = bcadd($oldOnHand, $newQty, 4);
                    $newAvg = bccomp($denom, '0', 4) === 1
                        ? bcdiv(bcadd(bcmul($oldAvg, $oldOnHand, 6), bcmul($costPerBase, $newQty, 6), 6), $denom, 2)
                        : $costPerBase;

                    $payload = [
                        'avg_cost_per_base' => $newAvg,
                        'last_cost_per_base' => $costPerBase,
                        'updated_by' => $user->id,
                    ];

                    if ($costRow === null) {
                        ProductCost::query()->create($payload + [
                            'tenant_id' => $tenantId,
                            'branch_id' => $purchase->branch_id,
                            'product_id' => $item->product_id,
                            'created_by' => $user->id,
                        ]);
                    } else {
                        $costRow->update($payload);
                    }
                }

                $purchase->update([
                    'status' => 'posted',
                    'updated_by' => $user->id,
                ]);

                return $purchase;
            });

        if ($purchase instanceof JsonResponse) {
            return $purchase;
        }

        return $this->detailResponse($purchase);
    }

    /**
     * Void pembelian (movement lawan append-only, catat activity_logs).
     * Posted hanya boleh di-void bila batch belum terpakai (409 batch_already_used).
     */
    public function void(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->branchId($request);

        if ($branchId === null) {
            return $this->missingBranchHeader();
        }

        $data = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $result = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($tenantId, $branchId, $id, $user, $data) {
                $purchase = Purchase::query()
                    ->where('tenant_id', $tenantId)
                    ->where('branch_id', $branchId)
                    ->with('items')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($purchase->status === 'void') {
                    return ApiResponse::error('conflict', 'Purchase is already voided.', 409);
                }

                $oldStatus = $purchase->status;

                if ($purchase->status === 'posted') {
                    $batchIds = $purchase->items()->pluck('stock_batch_id')->filter()->all();

                    $batches = StockBatch::query()
                        ->where('tenant_id', $tenantId)
                        ->whereIn('id', $batchIds)
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    foreach ($purchase->items as $item) {
                        $batch = $batches->get($item->stock_batch_id);

                        if ($batch === null) {
                            return ApiResponse::error('conflict', 'Stock batch for purchase item is missing.', 409);
                        }

                        if (bccomp((string) $batch->qty_on_hand, (string) $item->qty_base, 4) !== 0) {
                            return ApiResponse::error('batch_already_used', 'Stock batch has already been used, cannot void purchase.', 409);
                        }

                        // Qty bisa kembali sama setelah pemakaian + pengembalian;
                        // keberadaan movement lain tetap menandakan batch pernah terpakai.
                        $hasOtherMovements = StockMovement::query()
                            ->where('tenant_id', $tenantId)
                            ->where('branch_id', $purchase->branch_id)
                            ->where('stock_batch_id', $batch->id)
                            ->whereNot(function ($query) use ($item) {
                                $query->where('movement_type', 'purchase_in')
                                    ->where('ref_type', 'purchase_items')
                                    ->where('ref_id', $item->id);
                            })
                            ->exists();

                        if ($hasOtherMovements) {
                            return ApiResponse::error('batch_already_used', 'Stock batch has already been used, cannot void purchase.', 409);
                        }
                    }

                    foreach ($purchase->items as $item) {
                        $batch = $batches->get($item->stock_batch_id);

                        StockMovement::query()->create([
                            'tenant_id' => $tenantId,
                            'branch_id' => $purchase->branch_id,
                            'warehouse_id' => $purchase->warehouse_id,
                            'product_id' => $item->product_id,
                            'stock_batch_id' => $batch->id,
                            'movement_type' => 'purchase_return_out',
                            'qty_change' => bcmul((string) $item->qty_base, '-1', 4),
                            'unit_cost' => $batch->cost_per_base,
                            'ref_type' => 'purchase_items',
                            'ref_id' => $item->id,
                            'movement_at' => now(),
                            'created_at' => now(),
                            'created_by' => $user->id,
                        ]);

                        $batch->update([
                            'qty_on_hand' => '0.0000',
                            'updated_by' => $user->id,
                        ]);
                    }
                }

                $purchase->update([
                    'status' => 'void',
                    'updated_by' => $user->id,
                ]);

                ActivityLog::query()->create([
                    'tenant_id' => $tenantId,
                    'user_id' => $user->id,
                    'event' => 'voided',
                    'subject_type' => $purchase->getMorphClass(),
                    'subject_id' => $purchase->id,
                    'old_values' => ['status' => $oldStatus],
                    'new_values' => ['status' => 'void', 'reason' => $data['reason']],
                    'logged_at' => now(),
                    'created_at' => now(),
                    'created_by' => $user->id,
                ]);

                return $purchase;
            });

        if ($result instanceof JsonResponse) {
            return $result;
        }

        return $this->detailResponse($result);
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

    private function scopedPurchase(int $tenantId, int $branchId, string $id): Purchase
    {
        return Purchase::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->findOrFail($id);
    }

    private function detailResponse(Purchase $purchase, int $status = 200): JsonResponse
    {
        $purchase->load(['items.stockBatch']);

        return ApiResponse::data(new PurchaseResource($purchase), $status);
    }

    private function nextNumber(int $tenantId, int $branchId, int $userId): string
    {
        $period = now()->format('Y');

        $sequence = DocumentSequence::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->where('doc_type', 'purchase')
            ->where('period', $period)
            ->lockForUpdate()
            ->first();

        if ($sequence === null) {
            $sequence = DocumentSequence::query()->create([
                'tenant_id' => $tenantId,
                'branch_id' => $branchId,
                'doc_type' => 'purchase',
                'period' => $period,
                'prefix' => 'PB',
                'last_number' => 0,
                'created_by' => $userId,
            ]);
        }

        $sequence->increment('last_number');

        return sprintf('%s-%s-%04d', $sequence->prefix, $period, $sequence->last_number);
    }

    private function purchaseRules(int $tenantId, int $branchId): array
    {
        return [
            'branch_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    if (! Branch::query()->where('tenant_id', $tenantId)->whereKey($value)->exists()) {
                        $fail('The selected branch is invalid.');
                    }
                },
            ],
            'supplier_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    if (! Supplier::query()->where('tenant_id', $tenantId)->whereKey($value)->exists()) {
                        $fail('The selected supplier is invalid.');
                    }
                },
            ],
            'warehouse_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId, $branchId) {
                    if (! Warehouse::query()->where('tenant_id', $tenantId)
                        ->where('branch_id', $branchId)->whereKey($value)->exists()) {
                        $fail('The selected warehouse is invalid.');
                    }
                },
            ],
            'supplier_invoice_number' => 'required|string|max:255',
            'invoice_date' => 'required|date',
            'received_date' => 'required|date',
            'due_date' => 'sometimes|nullable|date|after_or_equal:invoice_date',
            'discount_amount' => 'sometimes|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_unit_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    $exists = ProductUnit::query()
                        ->where('tenant_id', $tenantId)
                        ->whereKey($value)
                        ->whereHas('product', fn ($q) => $q->where('is_active', true))
                        ->exists();

                    if (! $exists) {
                        $fail('The selected product unit is invalid.');
                    }
                },
            ],
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.batch_number' => 'required|string|max:255',
            'items.*.expiry_date' => 'required|date',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_pct' => 'sometimes|numeric|min:0|max:100',
        ];
    }

    /**
     * Bawaan due_date: invoice_date + suppliers.payment_term_days (kontrak v1).
     */
    private function resolveDueDate(array $data, int $tenantId): string
    {
        if (! empty($data['due_date'])) {
            return (string) $data['due_date'];
        }

        $termDays = Supplier::query()
            ->where('tenant_id', $tenantId)
            ->whereKey($data['supplier_id'])
            ->value('payment_term_days');

        return Carbon::parse($data['invoice_date'])
            ->addDays((int) ($termDays ?? 0))
            ->toDateString();
    }

    /**
     * Hitung baris & header faktur:
     * diskon baris -> diskon faktur dialokasikan proporsional ke DPP baris -> PPN dari DPP bersih.
     * Semua uang memakai bcmath (2 desimal); sisa pembulatan alokasi diletakkan di baris terakhir.
     *
     * @return array{lines: array<int, array<string, mixed>>, subtotal: string, line_discount_total: string, discount_total: string, tax_total: string, total: string}
     */
    private function calculateLines(
        array $items,
        Tenant $tenant,
        int $tenantId,
        int $userId,
        string $headerDiscount,
    ): array {
        $subtotal = '0.00';
        $lineDiscountTotal = '0.00';
        $netTotal = '0.00';
        $lines = [];
        $seenBatches = [];

        foreach ($items as $index => $item) {
            $unit = ProductUnit::query()
                ->with('product')
                ->where('tenant_id', $tenantId)
                ->findOrFail($item['product_unit_id']);

            // Lot yang sama (produk + nomor batch + ED) tidak boleh muncul dua kali
            // dalam satu faktur: posting akan membuat dua baris stock_batches yang
            // tidak terbedakan. Gabungkan qty-nya ke satu baris item. Penerimaan
            // lot yang sama lewat faktur lain tetap membuat baris receipt tersendiri
            // (satu stock_batches per purchase_items, sesuai kontrak v1/ERD v3).
            $batchNumber = trim((string) $item['batch_number']);
            $batchKey = $unit->product_id.'|'.mb_strtolower($batchNumber).'|'.substr((string) $item['expiry_date'], 0, 10);
            if (isset($seenBatches[$batchKey])) {
                throw ValidationException::withMessages([
                    "items.{$index}.batch_number" => ['Batch dengan produk, nomor batch, dan tanggal kedaluwarsa yang sama sudah ada di faktur ini. Gabungkan ke satu baris item.'],
                ]);
            }
            $seenBatches[$batchKey] = true;

            $gross = bcmul((string) $item['qty'], (string) $item['unit_price'], 2);
            $discPct = (string) ($item['discount_pct'] ?? 0);
            $lineDisc = bcmul($gross, bcdiv($discPct, '100', 6), 2);
            $net = bcsub($gross, $lineDisc, 2);

            $subtotal = bcadd($subtotal, $gross, 2);
            $lineDiscountTotal = bcadd($lineDiscountTotal, $lineDisc, 2);
            $netTotal = bcadd($netTotal, $net, 2);

            $lines[] = [
                'tenant_id' => $tenantId,
                'product_id' => $unit->product_id,
                'product_unit_id' => $unit->id,
                'qty' => $item['qty'],
                'qty_base' => bcmul((string) $item['qty'], (string) $unit->conversion_to_base, 4),
                'batch_number' => $batchNumber,
                'expiry_date' => $item['expiry_date'],
                'unit_price' => $item['unit_price'],
                'discount_pct' => $discPct,
                'created_by' => $userId,
                '_net' => $net,
                '_taxable' => (bool) $unit->product->is_taxable,
            ];
        }

        if (bccomp($headerDiscount, $netTotal, 2) === 1) {
            throw ValidationException::withMessages([
                'discount_amount' => 'Diskon faktur tidak boleh melebihi total DPP setelah diskon baris.',
            ]);
        }

        $remaining = $headerDiscount;
        $taxTotal = '0.00';
        $lastIndex = count($lines) - 1;

        foreach ($lines as $index => &$line) {
            $allocated = $index === $lastIndex
                ? $remaining
                : (bccomp($netTotal, '0', 2) === 1
                    ? bcmul($headerDiscount, bcdiv($line['_net'], $netTotal, 10), 2)
                    : '0.00');

            if (bccomp($allocated, $remaining, 2) === 1) {
                $allocated = $remaining;
            }

            $remaining = bcsub($remaining, $allocated, 2);
            $dpp = bcsub($line['_net'], $allocated, 2);
            $lineTax = ($tenant->is_pkp && $line['_taxable'])
                ? bcmul($dpp, bcdiv((string) $tenant->vat_rate_pct, '100', 6), 2)
                : '0.00';

            $taxTotal = bcadd($taxTotal, $lineTax, 2);
            $line['tax_amount'] = $lineTax;
            $line['line_total_amount'] = bcadd($dpp, $lineTax, 2);
            unset($line['_net'], $line['_taxable']);
        }
        unset($line);

        $discountTotal = bcadd($lineDiscountTotal, $headerDiscount, 2);
        $total = bcsub(bcadd($subtotal, $taxTotal, 2), $discountTotal, 2);

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'line_discount_total' => $lineDiscountTotal,
            'discount_total' => $discountTotal,
            'tax_total' => $taxTotal,
            'total' => $total,
        ];
    }
}
