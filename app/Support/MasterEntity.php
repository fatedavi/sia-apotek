<?php

namespace App\Support;

use App\Http\Resources\CustomerResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Resources\PharmacistResource;
use App\Http\Resources\PriceLevelResource;
use App\Http\Resources\ProductCategoryResource;
use App\Http\Resources\ProductGroupResource;
use App\Http\Resources\SupplierResource;
use App\Http\Resources\UnitResource;
use App\Http\Resources\WarehouseResource;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\PaymentMethod;
use App\Models\Pharmacist;
use App\Models\PriceLevel;
use App\Models\ProductCategory;
use App\Models\ProductGroup;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

final class MasterEntity
{
    private const REGULATION_CLASSES = ['free', 'limited_free', 'hard', 'narcotic', 'psychotropic', 'precursor', 'oot'];

    private const SUPPLIER_TYPES = ['pbf', 'distributor', 'other'];

    /** @return array<string, array<string, mixed>> */
    private static function definitions(): array
    {
        return [
            'product-categories' => [
                'model' => ProductCategory::class,
                'resource' => ProductCategoryResource::class,
                'search' => ['code', 'name'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                ],
                'usage' => [
                    ['table' => 'products', 'column' => 'product_category_id'],
                ],
            ],
            'product-groups' => [
                'model' => ProductGroup::class,
                'resource' => ProductGroupResource::class,
                'search' => ['code', 'name'],
                'unique' => [],
                'order' => 'name',
                'filters' => [
                    'regulation_class' => ['sometimes', 'string', Rule::in(self::REGULATION_CLASSES)],
                ],
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'regulation_class' => ['required', 'string', Rule::in(self::REGULATION_CLASSES)],
                    'requires_prescription' => ['boolean'],
                ],
                'defaults' => ['requires_prescription' => false],
                'usage' => [
                    ['table' => 'products', 'column' => 'product_group_id'],
                ],
            ],
            'units' => [
                'model' => Unit::class,
                'resource' => UnitResource::class,
                'search' => ['code', 'name'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                ],
                'usage' => [
                    ['table' => 'products', 'column' => 'base_unit_id'],
                    ['table' => 'product_units', 'column' => 'unit_id'],
                ],
            ],
            'price-levels' => [
                'model' => PriceLevel::class,
                'resource' => PriceLevelResource::class,
                'search' => ['code', 'name'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'is_default' => ['boolean'],
                ],
                'defaults' => ['is_default' => false],
                'usage' => [
                    ['table' => 'product_prices', 'column' => 'price_level_id'],
                    ['table' => 'customers', 'column' => 'price_level_id'],
                ],
            ],
            'payment-methods' => [
                'model' => PaymentMethod::class,
                'resource' => PaymentMethodResource::class,
                'search' => ['code', 'name'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'method_type' => ['required', 'string', Rule::in(['cash', 'bank', 'digital', 'credit'])],
                    'fee_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
                ],
                'defaults' => ['fee_pct' => 0],
                'usage' => [
                    ['table' => 'sale_payments', 'column' => 'payment_method_id'],
                    ['table' => 'supplier_payments', 'column' => 'payment_method_id'],
                ],
            ],
            'suppliers' => [
                'model' => Supplier::class,
                'resource' => SupplierResource::class,
                'search' => ['code', 'name', 'license_number', 'npwp'],
                'unique' => ['code'],
                'order' => 'name',
                'filters' => [
                    'is_active' => ['sometimes', 'boolean'],
                    'supplier_type' => ['sometimes', 'string', Rule::in(self::SUPPLIER_TYPES)],
                ],
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'supplier_type' => ['nullable', 'string', Rule::in(self::SUPPLIER_TYPES)],
                    'license_number' => ['nullable', 'string', 'max:255'],
                    'npwp' => ['nullable', 'string', 'max:255'],
                    'payment_term_days' => ['nullable', 'integer', 'min:0'],
                    'is_active' => ['boolean'],
                ],
                'defaults' => ['is_active' => true],
                'usage' => [
                    ['table' => 'purchases', 'column' => 'supplier_id'],
                ],
            ],
            'customers' => [
                'model' => Customer::class,
                'resource' => CustomerResource::class,
                'search' => ['code', 'name', 'phone'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'price_level_id' => ['nullable', 'integer'],
                    'phone' => ['nullable', 'string', 'max:255'],
                    'birth_date' => ['nullable', 'date'],
                    'allergy_notes' => ['nullable', 'string'],
                ],
                'usage' => [
                    ['table' => 'sales', 'column' => 'customer_id'],
                    ['table' => 'prescriptions', 'column' => 'customer_id'],
                ],
            ],
            'doctors' => [
                'model' => Doctor::class,
                'resource' => DoctorResource::class,
                'search' => ['code', 'name', 'license_number', 'specialty'],
                'unique' => ['code'],
                'order' => 'name',
                'fields' => [
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'license_number' => ['nullable', 'string', 'max:255'],
                    'specialty' => ['nullable', 'string', 'max:255'],
                ],
                'usage' => [
                    ['table' => 'prescriptions', 'column' => 'doctor_id'],
                ],
            ],
            'pharmacists' => [
                'model' => Pharmacist::class,
                'resource' => PharmacistResource::class,
                'search' => ['name', 'sipa_number', 'str_number'],
                'unique' => [],
                'order' => 'name',
                'fields' => [
                    'name' => ['required', 'string', 'max:255'],
                    'sipa_number' => ['nullable', 'string', 'max:255'],
                    'str_number' => ['nullable', 'string', 'max:255'],
                ],
                'usage' => [
                    ['table' => 'branches', 'column' => 'pharmacist_in_charge_id'],
                    ['table' => 'users', 'column' => 'pharmacist_id'],
                    ['table' => 'prescriptions', 'column' => 'pharmacist_id'],
                ],
            ],
            'warehouses' => [
                'model' => Warehouse::class,
                'resource' => WarehouseResource::class,
                'search' => ['code', 'name'],
                'unique' => [],
                'order' => 'name',
                'filters' => [
                    'branch_id' => ['sometimes', 'integer'],
                ],
                'fields' => [
                    'branch_id' => ['required', 'integer'],
                    'code' => ['required', 'string', 'max:255'],
                    'name' => ['required', 'string', 'max:255'],
                    'warehouse_type' => ['required', 'string', Rule::in(['sales', 'storage'])],
                    'is_default_sales' => ['boolean'],
                ],
                'defaults' => ['is_default_sales' => false],
                'usage' => [
                    ['table' => 'stock_batches', 'column' => 'warehouse_id'],
                    ['table' => 'stock_movements', 'column' => 'warehouse_id'],
                    ['table' => 'stock_opnames', 'column' => 'warehouse_id'],
                ],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function get(string $key): array
    {
        $definitions = self::definitions();

        if (! isset($definitions[$key])) {
            throw new InvalidArgumentException("Unknown master entity [{$key}].");
        }

        return $definitions[$key];
    }

    /** @return array<string, mixed> */
    public static function indexFilters(string $key): array
    {
        $config = self::get($key);

        return array_merge([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
        ], $config['filters'] ?? []);
    }

    /**
     * @return array<string, mixed>
     */
    public static function rules(string $key, bool $update, ?int $tenantId, ?int $id = null, ?int $branchId = null): array
    {
        $config = self::get($key);
        $rules = $config['fields'];

        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $table = (new $modelClass)->getTable();

        foreach ($config['unique'] as $column) {
            $unique = Rule::unique($table, $column)
                ->where(fn ($query) => $query->where('tenant_id', $tenantId));

            if ($update && $id !== null) {
                $unique->ignore($id);
            }

            $rules[$column][] = $unique;
        }

        if ($key === 'warehouses' && $branchId !== null) {
            $unique = Rule::unique($table, 'code')
                ->where(fn ($query) => $query->where('tenant_id', $tenantId)->where('branch_id', $branchId));

            if ($update && $id !== null) {
                $unique->ignore($id);
            }

            $rules['code'][] = $unique;
        }

        if ($key === 'customers' && $tenantId !== null) {
            $rules['price_level_id'][] = Rule::exists('price_levels', 'id')
                ->where(fn ($query) => $query->where('tenant_id', $tenantId));
        }

        if ($key === 'warehouses' && $tenantId !== null) {
            $rules['branch_id'] = [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where(fn ($query) => $query->where('tenant_id', $tenantId)),
            ];
        }

        return $rules;
    }

    /** @return list<string> */
    public static function searchColumns(string $key): array
    {
        return Arr::get(self::get($key), 'search', []);
    }

    /** @return list<array{table: string, column: string}> */
    public static function usageReferences(string $key): array
    {
        return Arr::get(self::get($key), 'usage', []);
    }

    /** @return array<string, mixed> */
    public static function defaults(string $key): array
    {
        return Arr::get(self::get($key), 'defaults', []);
    }

    /** @return class-string<JsonResource> */
    public static function resourceClass(string $key): string
    {
        return self::get($key)['resource'];
    }

    /** @return class-string<Model> */
    public static function modelClass(string $key): string
    {
        return self::get($key)['model'];
    }

    public static function orderColumn(string $key): string
    {
        return self::get($key)['order'] ?? 'id';
    }
}
