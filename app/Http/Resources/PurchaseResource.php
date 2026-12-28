<?php

namespace App\Http\Resources;

use App\Models\Purchase;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Purchase */
final class PurchaseResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'supplier_id' => $this->supplier_id,
            'warehouse_id' => $this->warehouse_id,
            'supplier_invoice_number' => $this->supplier_invoice_number,
            'invoice_date' => $this->invoice_date?->toDateString(),
            'received_date' => $this->received_date?->toDateString(),
            'due_date' => $this->due_date?->toDateString(),
            'status' => $this->status,
            'payment_status' => $this->paymentStatus(),
            'subtotal_amount' => $this->subtotal_amount,
            'discount_amount' => $this->discount_amount,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'items' => $this->whenLoaded('items', fn () => PurchaseItemResource::collection($this->items), []),
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }

    /**
     * Dihitung dari paid_amount dan total_amount (bukan kolom tersimpan).
     */
    private function paymentStatus(): string
    {
        $paid = (string) ($this->paid_amount ?? '0');
        $total = (string) ($this->total_amount ?? '0');

        if (bccomp($paid, '0', 2) <= 0) {
            return 'unpaid';
        }

        return bccomp($paid, $total, 2) >= 0 ? 'paid' : 'partial';
    }
}
