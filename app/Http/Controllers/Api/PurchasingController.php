<?php

namespace App\Http\Controllers\Api;
use App\Models\ActivityLog;
use App\Models\ProductCost;
use App\Models\StockBatch;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\DocumentSequence;
use App\Models\ProductUnit;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Warehouse;
use App\Support\ApiResponse;


class PurchasingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');

        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }

        $purchases = Purchase::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', (int) $branchId)
            ->when($request->query('supplier_id'), fn($q, $v) => $q->where('supplier_id', $v))
            ->when($request->query('status'), fn($q, $v) => $q->where('status', $v))
            ->when($request->query('payment_status') === 'unpaid', fn($q) => $q->where('paid_amount', 0))
            ->when($request->query('payment_status') === 'paid', fn($q) => $q->whereColumn('paid_amount', '>=', 'total_amount'))
            ->when($request->query('payment_status') === 'partial', fn($q) => $q
                ->where('paid_amount', '>', 0)
                ->whereColumn('paid_amount', '<', 'total_amount'))
            ->when($request->query('q'), function ($q, $v) {
                $q->where(function ($inner) use ($v) {
                    $inner->where('number', 'ilike', "%{$v}%")
                        ->orWhere('supplier_invoice_number', 'ilike', "%{$v}%");
                });
            })
            ->when($request->query('from'), fn($q, $v) => $q->whereDate('invoice_date', '>=', $v))
            ->when($request->query('to'), fn($q, $v) => $q->whereDate('invoice_date', '<=', $v))
            ->with(['supplier'])
            ->latest('id')
            ->paginate($request->integer('per_page', 15));

        $purchases->getCollection()->transform(function (Purchase $purchase) {
            $purchase->setAttribute('payment_status', $this->paymentStatus($purchase));

            return $purchase;
        });

        return response()->json([
            'data' => $purchases->items(),
            'meta' => [
                'current_page' => $purchases->currentPage(),
                'from' => $purchases->firstItem(),
                'last_page' => $purchases->lastPage(),
                'per_page' => $purchases->perPage(),
                'to' => $purchases->lastItem(),
                'total' => $purchases->total(),
            ],
        ]);
    }

    private function paymentStatus(Purchase $purchase): string
    {
        $paid = (string) $purchase->paid_amount;
        $total = (string) $purchase->total_amount;

        if (bccomp($paid, '0', 2) <= 0) {
            return 'unpaid';
        }

        if (bccomp($paid, $total, 2) >= 0) {
            return 'paid';
        }

        return 'partial';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');
        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }
        $branchId = (int) $branchId;
        $request->merge(['branch_id' => $branchId]);

        // header tidak bisa divalidasi langsung, jadi digabung ke input

        $data = $request->validate(
            $this->purchaseRules($tenantId, $branchId)
        );

        $tenant = Tenant::query()->findOrFail($tenantId);
        $userId = $user->id;

        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($data, $tenant, $tenantId, $userId) {

                #calculate lines
                $calculated = $this->calculateLines
                (
                    $data['items'],
                    $tenant,
                    $tenantId,
                    $userId
                );

                # Extract calculation results
                $subtotal = $calculated['subtotal'];
                $taxTotal = $calculated['tax_total'];
                $lineDiscountTotal = $calculated['line_discount_total'];
                $lines = $calculated['lines'];

                # Calculate total discount and total amount
                $discountTotal = bcadd(
                    $lineDiscountTotal,
                    (string) ($data['discount_amount'] ?? 0),
                    2
                );

                $total = bcsub(
                    bcadd($subtotal, $taxTotal, 2),
                    $discountTotal,
                    2
                );

                $header = Purchase::query()->create([
                    'tenant_id' => $tenantId,
                    'branch_id' => $data['branch_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'number' => $this->nextNumber($tenantId, (int) $data['branch_id'], $userId),
                    'supplier_id' => $data['supplier_id'],
                    'supplier_invoice_number' => $data['supplier_invoice_number'],
                    'invoice_date' => $data['invoice_date'],
                    'received_date' => $data['received_date'],
                    'due_date' => $data['due_date'],
                    'status' => 'pending',
                    'subtotal_amount' => $subtotal,
                    'discount_amount' => $discountTotal,
                    'tax_amount' => $taxTotal,
                    'total_amount' => $total,
                    'paid_amount' => '0.00',
                    'created_by' => $userId,
                ]);

                $header->items()->createMany($lines);

                return $header;
            });

        // nanti bisa diganti PurchaseResource
        return ApiResponse::created($purchase->load(['supplier', 'warehouse', 'items.product', 'items.productUnit']));
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');
        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }

        $purchase = Purchase::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', (int) $branchId)
            ->with(['supplier', 'warehouse', 'items.product', 'items.productUnit'])
            ->findOrFail($id);

        return ApiResponse::data($purchase->loadMissing(['supplier', 'warehouse', 'items.product', 'items.productUnit']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');
        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }
        $branchId = (int) $branchId;
        $request->merge(['branch_id' => $branchId]);

        $data = $request->validate(
            $this->purchaseRules($tenantId, $branchId)
        );

        $tenant = Tenant::query()->findOrFail($tenantId);

        $purchase = Purchase::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->findOrFail($id);

        if ($purchase->status !== 'pending')
            return ApiResponse::error('conflict', 'Only pending purchases can be updated.', 409);

        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(function () use ($purchase, $data, $tenant, $tenantId, $user) {
                $calculated = $this->calculateLines($data['items'], $tenant, $tenantId, $user->id);

                $discountTotal = bcadd(
                    $calculated['line_discount_total'],
                    (string) ($data['discount_amount'] ?? 0),
                    2
                );
                $total = bcsub(
                    bcadd($calculated['subtotal'], $calculated['tax_total'], 2),
                    $discountTotal,
                    2
                );

                $purchase->update([
                    'warehouse_id' => $data['warehouse_id'],
                    'supplier_id' => $data['supplier_id'],
                    'supplier_invoice_number' => $data['supplier_invoice_number'],
                    'invoice_date' => $data['invoice_date'],
                    'received_date' => $data['received_date'],
                    'due_date' => $data['due_date'],
                    'subtotal_amount' => $calculated['subtotal'],
                    'discount_amount' => $discountTotal,
                    'tax_amount' => $calculated['tax_total'],
                    'total_amount' => $total,
                    'updated_by' => $user->id,
                ]);

                $purchase->items()->delete();
                $purchase->items()->createMany($calculated['lines']);

                return $purchase;
            });
        // nanti bisa diganti PurchaseResource
        return ApiResponse::data($purchase->load(['supplier', 'warehouse', 'items.product', 'items.productUnit']));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function post(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');

        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }

        $branchId = (int) $branchId;
        $purchase = Purchase::query()
            ->getConnection()
            ->transaction(
                function () use ($tenantId, $branchId, $id, $user) {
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
                        # Cost per base = (line_total_amount - tax_amount) / qty_base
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

                        # Moving average per (tenant, branch, product)
                        $oldOnHand = (string) StockBatch::query()
                            ->where('tenant_id', $tenantId)
                            ->where('branch_id', $purchase->branch_id)
                            ->where('product_id', $item->product_id)
                            ->whereKeyNot($batch->id) #exclude batch baru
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
                }
            );
        if ($purchase instanceof JsonResponse) {
            return $purchase; #conflict 409
        }
        return ApiResponse::data($purchase->load(['supplier', 'warehouse', 'items.product', 'items.productUnit']));
    }

    public function void(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $request->header('X-Branch-Id');

        if (blank($branchId)) {
            return ApiResponse::error('validation_failed', 'X-Branch-Id header is required.', 422);
        }

        $branchId = (int) $branchId;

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
                            # 'status' => 'voided',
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
                    'subject_type' => $purchase->getMorphClass(), // atau 'purchases'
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
            return $result; #conflict 409
        }

        return ApiResponse::data($result->load(['supplier', 'warehouse', 'items.product', 'items.productUnit']));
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

    private function purchaseRules(int $tenantId, int|string|null $branchId): array
    {
        return [
            'branch_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    if (!Branch::query()->where('tenant_id', $tenantId)->whereKey($value)->exists()) {
                        $fail('The selected branch is invalid.');
                    }
                }
            ],
            'supplier_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    if (!Supplier::query()->where('tenant_id', $tenantId)->whereKey($value)->exists()) {
                        $fail('The selected supplier is invalid.');
                    }
                }
            ],
            'warehouse_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId, $branchId) {
                    if (
                        !Warehouse::query()->where('tenant_id', $tenantId)
                            ->where('branch_id', (int) $branchId)->whereKey($value)->exists()
                    ) {
                        $fail('The selected warehouse is invalid.');
                    }
                }
            ],
            'supplier_invoice_number' => 'required|string|max:255',
            'invoice_date' => 'required|date',
            'received_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'discount_amount' => 'sometimes|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_unit_id' => [
                'required',
                'integer',
                function ($attr, $value, $fail) use ($tenantId) {
                    if (!ProductUnit::query()->where('tenant_id', $tenantId)->whereKey($value)->exists()) {
                        $fail('The selected product unit is invalid.');
                    }
                }
            ],
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.batch_number' => 'required|string|max:255',
            'items.*.expiry_date' => 'required|date',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_pct' => 'sometimes|numeric|min:0|max:100',
        ];
    }

    private function calculateLines(array $items, Tenant $tenant, int $tenantId, int $userId): array
    {
        $subtotal = '0.00';
        $lineDiscountTotal = '0.00';
        $taxTotal = '0.00';
        $lines = [];

        foreach ($items as $item) {
            $unit = ProductUnit::query()
                ->with('product')
                ->where('tenant_id', $tenantId)
                ->findOrFail($item['product_unit_id']);

            $gross = bcmul((string) $item['qty'], (string) $item['unit_price'], 2);
            $discPct = (string) ($item['discount_pct'] ?? 0);
            $lineDisc = bcmul($gross, bcdiv($discPct, '100', 6), 2);
            $net = bcsub($gross, $lineDisc, 2);

            $lineTax = ($tenant->is_pkp && $unit->product->is_taxable)
                ? bcmul($net, bcdiv((string) $tenant->vat_rate_pct, '100', 6), 2)
                : '0.00';

            $subtotal = bcadd($subtotal, $gross, 2);
            $lineDiscountTotal = bcadd($lineDiscountTotal, $lineDisc, 2);
            $taxTotal = bcadd($taxTotal, $lineTax, 2);

            $lines[] = [
                'tenant_id' => $tenantId,
                'product_id' => $unit->product_id,
                'product_unit_id' => $unit->id,
                'qty' => $item['qty'],
                'qty_base' => bcmul((string) $item['qty'], (string) $unit->conversion_to_base, 4),
                'batch_number' => $item['batch_number'],
                'expiry_date' => $item['expiry_date'],
                'unit_price' => $item['unit_price'],
                'discount_pct' => $discPct,
                'tax_amount' => $lineTax,
                'line_total_amount' => bcadd($net, $lineTax, 2),
                'created_by' => $userId, // atau sesuaikan kalau mau bedakan updated_by
            ];
        }

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'line_discount_total' => $lineDiscountTotal,
            'tax_total' => $taxTotal,
        ];
    }

}
