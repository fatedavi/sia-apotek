<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public $timestamps = false;

    protected $table = 'stock_movements';

    protected $fillable = ['tenant_id', 'branch_id', 'warehouse_id', 'product_id', 'stock_batch_id', 'movement_type', 'qty_change', 'unit_cost', 'ref_type', 'ref_id', 'movement_at', 'created_at', 'created_by'];

    protected function casts(): array
    {
        return [
            'qty_change' => 'decimal:4',
            'unit_cost' => 'decimal:2',
            'movement_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class);
    }
}
