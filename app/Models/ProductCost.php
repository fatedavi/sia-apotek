<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCost extends Model
{
    protected $table = 'product_costs';

    protected $fillable = ['tenant_id', 'branch_id', 'product_id', 'avg_cost_per_base', 'last_cost_per_base', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'avg_cost_per_base' => 'decimal:2',
            'last_cost_per_base' => 'decimal:2',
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
