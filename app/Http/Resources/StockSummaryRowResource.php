<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockSummaryRowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $qtyReady = bcadd('0', (string) $this->qty_ready_sale_base, 4);
        $minStock = bcadd('0', (string) $this->min_stock_base, 4);
        $nearest = $this->nearest_expiry_date;

        return [
            'product_id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'base_unit_id' => $this->base_unit_id,
            'qty_total_base' => bcadd('0', (string) $this->qty_total_base, 4),
            'min_stock_base' => $minStock,
            'is_below_min' => bccomp($qtyReady, $minStock, 4) < 0,
            'nearest_expiry_date' => is_string($nearest) ? substr($nearest, 0, 10) : $nearest?->toDateString(),
            'avg_cost_per_base' => $this->avg_cost_per_base === null
                ? null
                : bcadd('0', (string) $this->avg_cost_per_base, 2),
            // additive — penjelasan "siap jual berapa"
            'qty_ready_sale_base' => $qtyReady,
            'qty_quarantine_base' => bcadd('0', (string) $this->qty_quarantine_base, 4),
            'qty_expired_base' => bcadd('0', (string) $this->qty_expired_base, 4),
        ];
    }
}
