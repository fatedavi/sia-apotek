<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lookup produk read-only untuk dropdown form stok/opname (kontrak: GET /products).
 * CRUD master produk belum diimplementasikan; resource ini hanya untuk daftar.
 *
 * @mixin Product
 */
final class ProductLookupResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'generic_name' => $this->generic_name,
            'base_unit_id' => $this->base_unit_id,
            'rack_location' => $this->rack_location,
            'min_stock_base' => $this->min_stock_base === null ? null : bcadd('0', (string) $this->min_stock_base, 4),
            'is_active' => (bool) $this->is_active,
        ];
    }
}
