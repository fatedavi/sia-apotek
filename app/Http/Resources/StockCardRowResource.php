<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockCardRowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $expiry = $this->expiry_date;

        return [
            'movement_id' => $this->id,
            'movement_at' => $this->movement_at?->toIso8601String(),
            'movement_type' => $this->movement_type,
            'stock_batch_id' => $this->stock_batch_id,
            'batch_number' => $this->batch_number,
            'expiry_date' => is_string($expiry) ? substr($expiry, 0, 10) : $expiry?->toDateString(),
            'qty_change' => bcadd('0', (string) $this->qty_change, 4),
            'unit_cost' => $this->can_view_cost ? bcadd('0', (string) $this->unit_cost, 2) : null,
            'balance_after' => bcadd('0', (string) $this->balance_after, 4),
            'ref' => $this->ref_type === null ? null : [
                'type' => $this->ref_type,
                'id' => $this->ref_id,
                'document_number' => $this->ref_document_number,
            ],
            'user_id' => $this->created_by,
        ];
    }
}
