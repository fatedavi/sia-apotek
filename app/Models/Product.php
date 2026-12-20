<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'tenant_id', 'code', 'name', 'generic_name', 'product_category_id', 'product_group_id', 'manufacturer_id',
        'base_unit_id', 'product_type', 'rack_location', 'indication', 'ingredient', 'dosage', 'description',
        'dosage_form', 'side_effect', 'precursor_active_ingredient', 'min_stock_base', 'is_taxable',
        'is_consignment', 'etiket_label', 'etiket_times', 'etiket_instruction', 'is_active', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'min_stock_base' => 'decimal:4',
            'is_taxable' => 'boolean',
            'is_consignment' => 'boolean',
            'etiket_label' => 'integer',
            'etiket_times' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class, 'product_group_id');
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function stockBatches(): HasMany
    {
        return $this->hasMany(StockBatch::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function productCosts(): HasMany
    {
        return $this->hasMany(ProductCost::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
