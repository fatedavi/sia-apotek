<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * OnlineOrder model for the `online_orders` table.
 */
class OnlineOrder extends Model
{
    use BelongsToTenant;

    protected $table = 'online_orders';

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
            'ordered_at' => 'datetime',
            'customer_id' => 'integer',
            'sales_channel_id' => 'integer',
            'shipping_fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'sale_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function salesChannel(): BelongsTo
    {
        return $this->belongsTo(SalesChannel::class, 'sales_channel_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'online_order_id');
    }

    public function onlineOrderItems(): HasMany
    {
        return $this->hasMany(OnlineOrderItem::class, 'online_order_id');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'online_order_id');
    }
}
