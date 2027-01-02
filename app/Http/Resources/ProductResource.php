<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Product */
final class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'generic_name' => $this->generic_name,
            'product_category_id' => $this->product_category_id,
            'product_group_id' => $this->product_group_id,
            'base_unit_id' => $this->base_unit_id,
            'product_type' => $this->product_type,
            'rack_location' => $this->rack_location,
            'min_stock_base' => $this->min_stock_base,
            'is_taxable' => $this->is_taxable,
            'is_active' => $this->is_active,
            'units' => $this->whenLoaded('productUnits', fn () => $this->productUnits->map(fn ($unit): array => [
                'id' => $unit->id,
                'unit_id' => $unit->unit_id,
                'unit_name' => $unit->unit?->name,
                'conversion_to_base' => $unit->conversion_to_base,
                'barcode' => $unit->barcode,
                'is_default_sale' => $unit->is_default_sale,
                'is_default_purchase' => $unit->is_default_purchase,
                'prices' => $unit->prices->map(fn ($price): array => [
                    'price_level_id' => $price->price_level_id,
                    'price' => $price->price,
                ])->values()->all(),
            ])->values()->all()),
            'stock_total_base' => $this->when(isset($this->stock_total_base), fn () => $this->stock_total_base),
            'default_selling_price' => $this->when(isset($this->default_selling_price), fn () => $this->default_selling_price),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
