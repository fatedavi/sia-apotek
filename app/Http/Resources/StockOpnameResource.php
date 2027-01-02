<?php

namespace App\Http\Resources;

use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StockOpname */
class StockOpnameResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'warehouse_id' => $this->warehouse_id,
            'opname_date' => $this->opname_date?->toDateString(),
            'status' => $this->status,
            'approved_by' => $this->approved_by,
            'items' => $this->whenLoaded('items', fn () => StockOpnameItemResource::collection($this->items), []),
        ];
    }
}
