<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameItem extends Model
{
    protected $table = 'stock_opname_items';

    protected $fillable = ['tenant_id', 'stock_opname_id', 'stock_batch_id', 'qty_system', 'qty_physical', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'qty_system' => 'decimal:4',
            'qty_physical' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function stockOpname(): BelongsTo
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class);
    }
}
