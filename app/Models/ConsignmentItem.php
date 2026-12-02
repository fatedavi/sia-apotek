<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ConsignmentItem model for the `consignment_items` table.
 */
class ConsignmentItem extends Model
{
    use BelongsToTenant;

    protected $table = 'consignment_items';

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
            'consignment_receipt_id' => 'integer',
            'product_id' => 'integer',
            'stock_batch_id' => 'integer',
            'qty_received_base' => 'decimal:4',
            'qty_sold_base' => 'decimal:4',
            'qty_settled_base' => 'decimal:4',
            'qty_returned_base' => 'decimal:4',
            'cost_per_base' => 'decimal:4',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function consignmentReceipt(): BelongsTo
    {
        return $this->belongsTo(ConsignmentReceipt::class, 'consignment_receipt_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class, 'stock_batch_id');
    }

    public function consignmentPaymentItems(): HasMany
    {
        return $this->hasMany(ConsignmentPaymentItem::class, 'consignment_item_id');
    }
}
