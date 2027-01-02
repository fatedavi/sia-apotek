<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\ActivityLog;
use App\Models\PriceLevel;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductUnit;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\ApiResponse;
use App\Support\AuthBranchContext;
use App\Support\InUseChecker;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
            'product_category_id' => ['sometimes', 'integer'],
            'product_group_id' => ['sometimes', 'integer'],
            'is_active' => ['sometimes', 'boolean'],
            'below_min' => ['sometimes', 'boolean'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $query = Product::query()->where('products.tenant_id', $user->tenant_id);

        if (isset($filters['product_category_id'])) {
            $query->where('products.product_category_id', $filters['product_category_id']);
        }

        if (isset($filters['product_group_id'])) {
            $query->where('products.product_group_id', $filters['product_group_id']);
        }

        if (isset($filters['is_active'])) {
            $query->where('products.is_active', $filters['is_active']);
        }

        if (isset($filters['q']) && $filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function ($builder) use ($q): void {
                $builder->where('products.code', 'ilike', "%{$q}%")
                    ->orWhere('products.name', 'ilike', "%{$q}%")
                    ->orWhere('products.generic_name', 'ilike', "%{$q}%")
                    ->orWhereExists(function ($sub) use ($q): void {
                        $sub->selectRaw(1)
                            ->from('product_units')
                            ->whereColumn('product_units.product_id', 'products.id')
                            ->where('product_units.barcode', 'ilike', "%{$q}%");
                    });
            });
        }

        $belowMin = ($filters['below_min'] ?? false) === true || ($filters['below_min'] ?? null) === '1' || ($filters['below_min'] ?? null) === 1;
        if ($belowMin) {
            // Kontrak mensyaratkan X-Branch-Id eksplisit untuk filter defecta.
            $headerBranchId = $request->attributes->get('branch_id');
            $branchId = $headerBranchId !== null ? (int) $headerBranchId : null;
            if ($branchId === null) {
                return ApiResponse::error('validation_failed', 'X-Branch-Id wajib diisi untuk filter below_min.', 422, [
                    'errors' => ['X-Branch-Id' => ['Header X-Branch-Id wajib diisi.']],
                ]);
            }

            $stockSub = DB::table('stock_batches')
                ->select('product_id')
                ->selectRaw('SUM(qty_on_hand) as total')
                ->where('tenant_id', $user->tenant_id)
                ->where('branch_id', $branchId)
                ->where('status', 'available')
                ->where(fn ($q) => $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()->toDateString()))
                ->groupBy('product_id');

            $query->joinSub($stockSub, 'stock_totals', fn ($join) => $join->on('stock_totals.product_id', '=', 'products.id'))
                ->whereColumn('stock_totals.total', '<', 'products.min_stock_base');
        }

        $paginator = $query->with(['productUnits.unit', 'productUnits.prices'])
            ->orderBy('products.name')
            ->paginate((int) ($filters['per_page'] ?? 20));

        $this->attachSummaries($paginator, $request);

        return ApiResponse::paginated($paginator, ProductResource::class);
    }

    public function show(Request $request, int $product): JsonResponse
    {
        $model = $this->findProduct($request, $product);
        $this->attachSummaries(new EloquentCollection([$model]), $request);

        return ApiResponse::data((new ProductResource($model))->resolve());
    }

    public function store(SaveProductRequest $request): JsonResponse
    {
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        /** @var User $user */
        $user = $request->user();

        $model = DB::transaction(function () use ($data, $user): Product {
            $attributes = Arr::except($data, ['units']);
            $attributes['tenant_id'] = $user->tenant_id;
            $attributes['created_by'] = $user->id;
            $attributes['updated_by'] = $user->id;

            $product = Product::query()->create($attributes);
            $this->syncUnits($product, $data['units'], $user, true);

            return $product;
        });

        $model->load(['productUnits.unit', 'productUnits.prices']);
        $this->attachSummaries(new EloquentCollection([$model]), $request);

        return ApiResponse::created((new ProductResource($model))->resolve());
    }

    public function update(SaveProductRequest $request, int $product): JsonResponse
    {
        $model = $this->findProduct($request, $product);
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        /** @var User $user */
        $user = $request->user();

        $omittedIds = $this->omittedUnitIds($model, $data['units']);
        if ($omittedIds !== [] && InUseChecker::isUsedAny($omittedIds, [
            ['table' => 'purchase_items', 'column' => 'product_unit_id'],
            ['table' => 'sale_items', 'column' => 'product_unit_id'],
            ['table' => 'sale_return_items', 'column' => 'product_unit_id'],
            ['table' => 'purchase_return_items', 'column' => 'product_unit_id'],
        ])) {
            return ApiResponse::error('in_use', 'Satuan yang dihapus masih dipakai transaksi.', 409);
        }

        DB::transaction(function () use ($model, $data, $user, $omittedIds): void {
            $attributes = Arr::except($data, ['units']);
            $attributes['updated_by'] = $user->id;
            $model->fill($attributes)->save();

            if ($omittedIds !== []) {
                $model->productUnits()->whereIn('id', $omittedIds)->get()->each(function (ProductUnit $unit) use ($user): void {
                    $unit->updated_by = $user->id;
                    $unit->save();
                    $unit->delete();
                });
            }

            $this->syncUnits($model, $data['units'], $user, false);
        });

        $model->load(['productUnits.unit', 'productUnits.prices']);
        $this->attachSummaries(new EloquentCollection([$model]), $request);

        return ApiResponse::data((new ProductResource($model))->resolve());
    }

    public function destroy(Request $request, int $product): JsonResponse|Response
    {
        $model = $this->findProduct($request, $product);

        if (InUseChecker::isUsed($model->id, [
            ['table' => 'stock_batches', 'column' => 'product_id'],
            ['table' => 'stock_movements', 'column' => 'product_id'],
            ['table' => 'stock_opname_items', 'column' => 'product_id'],
            ['table' => 'purchase_items', 'column' => 'product_id'],
            ['table' => 'sale_items', 'column' => 'product_id'],
        ])) {
            return ApiResponse::error('in_use', 'Obat masih dipakai data stok atau transaksi.', 409);
        }

        /** @var User $user */
        $user = $request->user();
        $model->updated_by = $user->id;
        $model->save();
        $model->delete();

        return ApiResponse::noContent();
    }

    public function lookup(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['sometimes', 'string', 'max:255'],
            'barcode' => ['sometimes', 'string', 'max:255'],
            'price_level_id' => ['sometimes', 'integer'],
            'warehouse_id' => ['sometimes', 'integer'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $branchId = (int) $request->attributes->get('branch_id');
        $tenantId = $user->tenant_id;

        $warehouseId = $filters['warehouse_id'] ?? null;
        if ($warehouseId !== null) {
            $allowed = Warehouse::query()
                ->where('tenant_id', $tenantId)
                ->where('branch_id', $branchId)
                ->whereKey($warehouseId)
                ->exists();

            if (! $allowed) {
                return ApiResponse::error('forbidden', 'Gudang tidak dapat diakses pada cabang ini.', 403);
            }
        } else {
            $warehouseId = Warehouse::query()
                ->where('tenant_id', $tenantId)
                ->where('branch_id', $branchId)
                ->where('is_default_sales', true)
                ->value('id')
                ?? Warehouse::query()->where('tenant_id', $tenantId)->where('branch_id', $branchId)->value('id');
        }

        $priceLevelId = $filters['price_level_id'] ?? PriceLevel::query()
            ->where('tenant_id', $tenantId)
            ->where('is_default', true)
            ->value('id')
            ?? PriceLevel::query()->where('tenant_id', $tenantId)->value('id');

        $query = Product::query()
            ->where('products.tenant_id', $tenantId)
            ->where('products.is_active', true)
            ->with(['group', 'productUnits.unit', 'productUnits.prices']);

        if (isset($filters['barcode']) && $filters['barcode'] !== '') {
            $barcode = $filters['barcode'];
            $query->whereExists(function ($sub) use ($barcode, $tenantId): void {
                $sub->selectRaw(1)
                    ->from('product_units')
                    ->whereColumn('product_units.product_id', 'products.id')
                    ->where('product_units.tenant_id', $tenantId)
                    ->where('product_units.barcode', $barcode);
            });
        }

        if (isset($filters['q']) && $filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function ($builder) use ($q, $tenantId): void {
                $builder->where('products.code', 'ilike', "%{$q}%")
                    ->orWhere('products.name', 'ilike', "%{$q}%")
                    ->orWhere('products.generic_name', 'ilike', "%{$q}%")
                    ->orWhereExists(function ($sub) use ($q, $tenantId): void {
                        $sub->selectRaw(1)
                            ->from('product_units')
                            ->whereColumn('product_units.product_id', 'products.id')
                            ->where('product_units.tenant_id', $tenantId)
                            ->where('product_units.barcode', 'ilike', "%{$q}%");
                    });
            });
        }

        $products = $query->orderBy('products.name')->limit((int) ($filters['limit'] ?? 20))->get();
        $stock = $this->stockAvailability($tenantId, $warehouseId, $products->pluck('id')->all());
        $matchedUnitId = null;

        if (isset($filters['barcode']) && $filters['barcode'] !== '') {
            $matchedUnitId = ProductUnit::query()
                ->where('tenant_id', $tenantId)
                ->where('barcode', $filters['barcode'])
                ->value('id');
        }

        $results = $products->map(function (Product $product) use ($priceLevelId, $stock, $matchedUnitId): array {
            $info = $stock[$product->id] ?? ['qty' => '0.0000', 'expiry' => null];

            return [
                'product_id' => $product->id,
                'code' => $product->code,
                'name' => $product->name,
                'base_unit_id' => $product->base_unit_id,
                'requires_prescription' => (bool) $product->group?->requires_prescription,
                'matched_product_unit_id' => $matchedUnitId,
                'units' => $product->productUnits->map(fn (ProductUnit $unit): array => [
                    'product_unit_id' => $unit->id,
                    'unit_id' => $unit->unit_id,
                    'unit_name' => $unit->unit?->name,
                    'conversion_to_base' => $unit->conversion_to_base,
                    'barcode' => $unit->barcode,
                    'price' => $unit->prices->firstWhere('price_level_id', $priceLevelId)?->price ?? '0.00',
                    'is_default_sale' => $unit->is_default_sale,
                ])->values()->all(),
                'stock_available_base' => $info['qty'],
                'nearest_expiry_date' => $info['expiry'],
            ];
        })->values()->all();

        return ApiResponse::data($results);
    }

    public function setPrices(Request $request, int $productUnit): JsonResponse
    {
        $data = $request->validate([
            'prices' => ['required', 'array', 'min:1'],
            'prices.*.price_level_id' => ['required', 'integer', Rule::exists('price_levels', 'id')->where(fn ($q) => $q->where('tenant_id', $request->user()->tenant_id))],
            'prices.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        $levelIds = array_map(fn (array $row): int => (int) $row['price_level_id'], $data['prices']);
        if (count($levelIds) !== count(array_unique($levelIds))) {
            return ApiResponse::error('validation_failed', 'Tingkat harga tidak boleh duplikat.', 422, [
                'errors' => ['prices' => ['Tingkat harga tidak boleh duplikat pada satu satuan.']],
            ]);
        }

        /** @var User $user */
        $user = $request->user();
        $unit = ProductUnit::query()
            ->where('tenant_id', $user->tenant_id)
            ->with('product')
            ->findOrFail($productUnit);

        /** @var list<array{price_level_id: int, price: string|numeric}> $prices */
        $prices = $data['prices'];
        $updated = DB::transaction(function () use ($unit, $prices, $user): array {
            $existing = $unit->prices()->get()->keyBy('price_level_id');
            $result = [];

            foreach ($prices as $row) {
                $levelId = (int) $row['price_level_id'];
                $price = (string) $row['price'];
                /** @var ?ProductPrice $old */
                $old = $existing->get($levelId);

                if ($old === null) {
                    ProductPrice::query()->create([
                        'tenant_id' => $unit->tenant_id,
                        'product_unit_id' => $unit->id,
                        'price_level_id' => $levelId,
                        'price' => $price,
                        'created_by' => $user->id,
                        'updated_by' => $user->id,
                    ]);
                    $this->logPriceChange($unit, $user, $levelId, null, $price);
                } elseif (bccomp((string) $old->price, $price, 2) !== 0) {
                    $previous = (string) $old->price;
                    $old->fill(['price' => $price, 'updated_by' => $user->id])->save();
                    $this->logPriceChange($unit, $user, $levelId, $previous, $price);
                }

                $result[] = ['price_level_id' => $levelId, 'price' => $price];
            }

            return $result;
        });

        return ApiResponse::data([
            'prices' => $updated,
            'warnings' => $this->belowCostWarnings($unit, $updated, $request),
        ]);
    }

    private function findProduct(Request $request, int $id): Product
    {
        return Product::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->findOrFail($id);
    }

    /** @param array<int, array<string, mixed>> $units */
    private function omittedUnitIds(Product $product, array $units): array
    {
        $kept = array_values(array_filter(array_map(
            fn (array $unit): ?int => isset($unit['id']) ? (int) $unit['id'] : null,
            $units,
        )));

        return $product->productUnits()->whereNotIn('id', $kept)->pluck('id')->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $units
     */
    private function syncUnits(Product $product, array $units, User $user, bool $isCreate): void
    {
        $existing = $isCreate ? collect() : $product->productUnits()->get()->keyBy('id');

        foreach ($units as $row) {
            $id = isset($row['id']) ? (int) $row['id'] : null;
            /** @var ?ProductUnit $unit */
            $unit = $id !== null ? $existing->get($id) : null;

            $attributes = [
                'tenant_id' => $product->tenant_id,
                'product_id' => $product->id,
                'unit_id' => (int) $row['unit_id'],
                'conversion_to_base' => $row['conversion_to_base'],
                'barcode' => $row['barcode'] ?? null,
                'is_default_sale' => $row['is_default_sale'] ?? false,
                'is_default_purchase' => $row['is_default_purchase'] ?? false,
                'updated_by' => $user->id,
            ];

            if ($unit === null) {
                $attributes['created_by'] = $user->id;
                $unit = ProductUnit::query()->create($attributes);
            } else {
                $unit->fill($attributes)->save();
            }

            $prices = $row['prices'] ?? [];
            $this->syncUnitPrices($unit, $prices, $user);
        }
    }

    /** @param array<int, array<string, mixed>> $prices */
    private function syncUnitPrices(ProductUnit $unit, array $prices, User $user): void
    {
        $existing = $unit->prices()->get()->keyBy('price_level_id');
        $sentLevelIds = [];

        foreach ($prices as $row) {
            $levelId = (int) $row['price_level_id'];
            $price = (string) $row['price'];
            $sentLevelIds[] = $levelId;
            /** @var ?ProductPrice $model */
            $model = $existing->get($levelId);

            if ($model === null) {
                ProductPrice::query()->create([
                    'tenant_id' => $unit->tenant_id,
                    'product_unit_id' => $unit->id,
                    'price_level_id' => $levelId,
                    'price' => $price,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);
                $this->logPriceChange($unit, $user, $levelId, null, $price);
            } elseif (bccomp((string) $model->price, $price, 2) !== 0) {
                $previous = (string) $model->price;
                $model->fill(['price' => $price, 'updated_by' => $user->id])->save();
                $this->logPriceChange($unit, $user, $levelId, $previous, $price);
            }
        }

        foreach ($existing as $levelId => $model) {
            if (! in_array($levelId, $sentLevelIds, true)) {
                $this->logPriceChange($unit, $user, $levelId, (string) $model->price, null);
                $model->delete();
            }
        }
    }

    private function logPriceChange(ProductUnit $unit, User $user, int $priceLevelId, ?string $oldPrice, ?string $newPrice): void
    {
        ActivityLog::query()->create([
            'tenant_id' => $unit->tenant_id,
            'user_id' => $user->id,
            'event' => 'price_changed',
            'subject_type' => ProductUnit::class,
            'subject_id' => $unit->id,
            'old_values' => ['price_level_id' => $priceLevelId, 'price' => $oldPrice],
            'new_values' => ['price_level_id' => $priceLevelId, 'price' => $newPrice],
            'created_by' => $user->id,
        ]);
    }

    /** @param EloquentCollection<int, Product>|LengthAwarePaginator $products */
    private function attachSummaries(EloquentCollection|LengthAwarePaginator $products, Request $request): void
    {
        $collection = $products instanceof LengthAwarePaginator ? $products->getCollection() : $products;
        if ($collection->isEmpty()) {
            return;
        }

        /** @var User $user */
        $user = $request->user();
        $tenantId = $user->tenant_id;
        $branchId = $this->resolveBranchId($request);

        $stockQuery = DB::table('stock_batches')
            ->select('product_id')
            ->selectRaw('SUM(qty_on_hand) as total')
            ->where('tenant_id', $tenantId)
            ->where('status', 'available')
            ->where(fn ($query) => $query->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()->toDateString()))
            ->whereIn('product_id', $collection->pluck('id')->all())
            ->groupBy('product_id');

        if ($branchId !== null) {
            $stockQuery->where('branch_id', $branchId);
        }

        $stocks = $stockQuery->pluck('total', 'product_id');

        $priceLevelId = PriceLevel::query()->where('tenant_id', $tenantId)->where('is_default', true)->value('id')
            ?? PriceLevel::query()->where('tenant_id', $tenantId)->orderBy('id')->value('id');

        $prices = collect();
        if ($priceLevelId !== null) {
            $prices = DB::table('product_prices')
                ->join('product_units', 'product_units.id', '=', 'product_prices.product_unit_id')
                ->join('products', 'products.id', '=', 'product_units.product_id')
                ->where('product_prices.tenant_id', $tenantId)
                ->where('product_prices.price_level_id', $priceLevelId)
                ->whereColumn('product_units.unit_id', 'products.base_unit_id')
                ->whereIn('product_units.product_id', $collection->pluck('id')->all())
                ->select(['product_units.product_id', 'product_prices.price'])
                ->get()
                ->pluck('price', 'product_id');
        }

        foreach ($collection as $product) {
            $product->stock_total_base = (string) ($stocks[$product->id] ?? '0.0000');
            $product->default_selling_price = $prices[$product->id] ?? null;
        }
    }

    private function resolveBranchId(Request $request): ?int
    {
        $fromHeader = $request->attributes->get('branch_id');
        if ($fromHeader !== null) {
            return (int) $fromHeader;
        }

        /** @var User $user */
        $user = $request->user();
        if ($user->branch_id !== null) {
            return (int) $user->branch_id;
        }

        return AuthBranchContext::defaultBranch($user)?->id;
    }

    /**
     * @param  list<int>  $productIds
     * @return array<int, array{qty: string, expiry: ?string}>
     */
    private function stockAvailability(int $tenantId, ?int $warehouseId, array $productIds): array
    {
        if ($productIds === [] || $warehouseId === null) {
            return [];
        }

        $rows = DB::table('stock_batches')
            ->select('product_id')
            ->selectRaw('SUM(qty_on_hand) as qty')
            ->selectRaw('MIN(expiry_date) as expiry')
            ->where('tenant_id', $tenantId)
            ->where('warehouse_id', $warehouseId)
            ->where('status', 'available')
            ->where(fn ($query) => $query->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()->toDateString()))
            ->whereIn('product_id', $productIds)
            ->groupBy('product_id')
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row->product_id] = [
                'qty' => (string) $row->qty,
                'expiry' => $row->expiry,
            ];
        }

        return $result;
    }

    /**
     * @param  list<array{price_level_id: int, price: string}>  $prices
     * @return list<array<string, mixed>>
     */
    private function belowCostWarnings(ProductUnit $unit, array $prices, Request $request): array
    {
        /** @var User $user */
        $user = $request->user();
        $branchId = $this->resolveBranchId($request);

        $avgCost = $branchId === null ? null : DB::table('product_costs')
            ->where('tenant_id', $unit->tenant_id)
            ->where('branch_id', $branchId)
            ->where('product_id', $unit->product_id)
            ->value('avg_cost_per_base');

        if ($avgCost === null || (float) $avgCost <= 0) {
            return [];
        }

        $costPerUnit = bcmul((string) $avgCost, (string) $unit->conversion_to_base, 2);
        $canViewCost = $user->hasPermission('products.view_cost');
        $warnings = [];

        foreach ($prices as $price) {
            if (bccomp($price['price'], $costPerUnit, 2) < 0) {
                $warnings[] = [
                    'price_level_id' => $price['price_level_id'],
                    'code' => 'below_cost',
                    'price' => $price['price'],
                    'cost_per_unit' => $canViewCost ? $costPerUnit : null,
                ];
            }
        }

        return $warnings;
    }
}
