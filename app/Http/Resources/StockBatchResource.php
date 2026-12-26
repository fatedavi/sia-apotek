<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockBatchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $expiry = $this->expiry_date;
        $today = now()->startOfDay();
        $daysToExpiry = $expiry ? (int) $today->diffInDays($expiry->startOfDay(), false) : null;
        $isExpired = $expiry ? $expiry->startOfDay()->lt($today) : false;
        $canViewCost = $request->user()?->hasPermission('products.view_cost') ?? false;

        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'product_id' => $this->product_id,
            'product_code' => $this->product?->code,
            'product_name' => $this->product?->name,
            'batch_number' => $this->batch_number,
            'expiry_date' => $expiry?->toDateString(),
            'qty_on_hand' => $this->qty_on_hand,
            'cost_per_base' => $canViewCost ? $this->cost_per_base : null,
            'status' => $this->status,
            'is_expired' => $isExpired,
            'days_to_expiry' => $daysToExpiry,
        ];

    }
}
