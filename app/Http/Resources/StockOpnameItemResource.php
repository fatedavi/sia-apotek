<?php

namespace App\Http\Resources;

use App\Models\StockOpnameItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StockOpnameItem */
class StockOpnameItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $batch = $this->whenLoaded('stockBatch');
        $product = $batch?->relationLoaded('product') ? $batch->product : null;

        $qtyPhysical = $this->qty_physical;
        $qtyDiff = $qtyPhysical === null
            ? null
            : bcsub((string) $qtyPhysical, (string) $this->qty_system, 4);

        $expiry = $batch?->expiry_date;

        return [
            'id' => $this->id,
            'stock_batch_id' => $this->stock_batch_id,
            'product_id' => $batch?->product_id,
            'product_name' => $product?->name,
            'batch_number' => $batch?->batch_number,
            'expiry_date' => $expiry?->toDateString(),
            'qty_system' => $this->qty_system,
            'qty_physical' => $qtyPhysical,
            'qty_diff' => $qtyDiff,
        ];
    }
}
