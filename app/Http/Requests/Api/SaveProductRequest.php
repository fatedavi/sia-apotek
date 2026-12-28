<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SaveProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $routeProduct = $this->route('product');
        $id = is_numeric($routeProduct) ? (int) $routeProduct : null;

        return [
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->where(fn ($q) => $q->where('tenant_id', $tenantId))->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'product_category_id' => ['nullable', 'integer', Rule::exists('product_categories', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'product_group_id' => ['required', 'integer', Rule::exists('product_groups', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'base_unit_id' => ['required', 'integer', Rule::exists('units', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'product_type' => ['required', 'string', Rule::in(['drug', 'medical_device', 'supplement', 'cosmetic', 'other'])],
            'rack_location' => ['nullable', 'string', 'max:255'],
            'min_stock_base' => ['nullable', 'numeric', 'min:0'],
            'is_taxable' => ['boolean'],
            'is_active' => ['boolean'],
            'units' => ['required', 'array', 'min:1'],
            'units.*.id' => ['sometimes', 'integer', 'min:1'],
            'units.*.unit_id' => ['required', 'integer', Rule::exists('units', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'units.*.conversion_to_base' => ['required', 'numeric', 'min:0.0001'],
            'units.*.barcode' => ['nullable', 'string', 'max:255'],
            'units.*.is_default_sale' => ['boolean'],
            'units.*.is_default_purchase' => ['boolean'],
            'units.*.prices' => ['sometimes', 'array'],
            'units.*.prices.*.price_level_id' => ['required', 'integer', Rule::exists('price_levels', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'units.*.prices.*.price' => ['required', 'numeric', 'min:0'],
        ];
    }

    /** @return list<\Closure(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['base_unit_id', 'units'])) {
                    return;
                }

                $baseUnitId = (int) $this->input('base_unit_id');
                $units = $this->input('units', []);

                $baseRows = array_values(array_filter($units, fn ($unit): bool =>
                    (int) ($unit['unit_id'] ?? 0) === $baseUnitId
                    && (float) ($unit['conversion_to_base'] ?? 0) === 1.0));

                if (count($baseRows) !== 1) {
                    $validator->errors()->add('units', 'units wajib memuat tepat satu satuan dasar dengan conversion_to_base = 1.');
                }

                $baseConversions = array_values(array_filter($units, fn ($unit): bool =>
                    (float) ($unit['conversion_to_base'] ?? 0) === 1.0));

                if (count($baseConversions) > 1) {
                    $validator->errors()->add('units', 'Hanya satu satuan yang boleh memiliki conversion_to_base = 1.');
                }

                $unitIds = array_map(fn ($unit): int => (int) ($unit['unit_id'] ?? 0), $units);
                if (count($unitIds) !== count(array_unique($unitIds))) {
                    $validator->errors()->add('units', 'Satuan tidak boleh duplikat dalam satu produk.');
                }

                foreach ($units as $index => $unit) {
                    $prices = $unit['prices'] ?? [];
                    $levelIds = array_map(fn ($price): int => (int) ($price['price_level_id'] ?? 0), $prices);
                    if (count($levelIds) !== count(array_unique($levelIds))) {
                        $validator->errors()->add("units.{$index}.prices", 'Tingkat harga tidak boleh duplikat pada satuan yang sama.');
                    }
                }
            },
        ];
    }
}
