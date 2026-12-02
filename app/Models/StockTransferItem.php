<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * StockTransferItem model for the `stock_transfer_items` table.
 */
class StockTransferItem extends Model
{
    use BelongsToTenant;

    protected $table = 'stock_transfer_items';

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
            'stock_transfer_id' => 'integer',
            'product_id' => 'integer',
            'from_stock_batch_id' => 'integer',
            'to_stock_batch_id' => 'integer',
            'qty_base' => 'decimal:4',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function fromStockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class, 'from_stock_batch_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function stockTransfer(): BelongsTo
    {
        return $this->belongsTo(StockTransfer::class, 'stock_transfer_id');
    }

    public function toStockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class, 'to_stock_batch_id');
    }
}
