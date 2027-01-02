<?php

namespace App\Http\Resources;

use App\Models\PurchaseItem;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PurchaseItem */
final class PurchaseItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_unit_id' => $this->product_unit_id,
            'qty' => $this->qty,
            'qty_base' => $this->qty_base,
            'batch_number' => $this->batch_number,
            'expiry_date' => $this->expiry_date?->toDateString(),
            'unit_price' => $this->unit_price,
            'discount_pct' => $this->discount_pct,
            'tax_amount' => $this->tax_amount,
            'line_total_amount' => $this->line_total_amount,
            'stock_batch_id' => $this->stock_batch_id,
            'cost_per_base' => $this->whenLoaded('stockBatch', fn () => $this->stockBatch?->cost_per_base, null),
        ];
    }
}
