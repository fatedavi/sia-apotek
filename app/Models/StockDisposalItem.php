<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * StockDisposalItem model for the `stock_disposal_items` table.
 */
class StockDisposalItem extends Model
{
    use BelongsToTenant;

    protected $table = 'stock_disposal_items';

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
            'stock_disposal_id' => 'integer',
            'stock_batch_id' => 'integer',
            'product_id' => 'integer',
            'qty_base' => 'decimal:4',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class, 'stock_batch_id');
    }

    public function stockDisposal(): BelongsTo
    {
        return $this->belongsTo(StockDisposal::class, 'stock_disposal_id');
    }
}
