<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $table = 'purchase_items';

    protected $fillable = ['tenant_id', 'purchase_id', 'product_id', 'product_unit_id', 'qty', 'qty_base', 'batch_number', 'expiry_date', 'unit_price', 'discount_pct', 'tax_amount', 'line_total_amount', 'stock_batch_id', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'qty' => 'decimal:4',
            'qty_base' => 'decimal:4',
            'expiry_date' => 'date',
            'unit_price' => 'decimal:2',
            'discount_pct' => 'decimal:4',
            'tax_amount' => 'decimal:2',
            'line_total_amount' => 'decimal:2',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productUnit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class);
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class);
    }
}
