<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ConsignmentPaymentItem model for the `consignment_payment_items` table.
 */
class ConsignmentPaymentItem extends Model
{
    use BelongsToTenant;

    protected $table = 'consignment_payment_items';

    /** @var list<string> */
    protected $guarded = [
        'id',
        'tenant_id',
        'branch_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tenant_id' => 'integer',
            'branch_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'consignment_payment_id' => 'integer',
            'consignment_item_id' => 'integer',
            'qty_settled_base' => 'decimal:4',
            'amount' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function consignmentItem(): BelongsTo
    {
        return $this->belongsTo(ConsignmentItem::class, 'consignment_item_id');
    }

    public function consignmentPayment(): BelongsTo
    {
        return $this->belongsTo(ConsignmentPayment::class, 'consignment_payment_id');
    }
}
