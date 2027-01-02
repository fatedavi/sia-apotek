<?php

namespace App\Http\Resources;

use App\Models\ProductUnit;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lookup satuan produk untuk form pembelian (additive di luar skema kontrak v1).
 * Menyertakan pabrik dari produk agar FE dapat menampilkan pabrik tanpa
 * mengirimnya di payload purchases (pabrik melekat pada produk/SKU).
 *
 * @mixin ProductUnit
 */
final class ProductUnitLookupResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'unit_id' => $this->unit_id,
            'conversion_to_base' => $this->conversion_to_base,
            'barcode' => $this->barcode,
            'is_default_purchase' => $this->is_default_purchase,
            'product' => [
                'id' => $this->product?->id,
                'code' => $this->product?->code,
                'name' => $this->product?->name,
                'is_taxable' => $this->product?->is_taxable,
                'manufacturer' => $this->product?->manufacturer === null ? null : [
                    'id' => $this->product->manufacturer->id,
                    'code' => $this->product->manufacturer->code,
                    'name' => $this->product->manufacturer->name,
                ],
            ],
            'unit' => [
                'id' => $this->unit?->id,
                'code' => $this->unit?->code,
                'name' => $this->unit?->name,
            ],
        ];
    }
}
