<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * CompoundSale model for the `compound_sales` table.
 */
class CompoundSale extends Model
{
    use BelongsToTenant;

    protected $table = 'compound_sales';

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
            'sale_id' => 'integer',
            'prescription_item_id' => 'integer',
            'compound_formula_id' => 'integer',
            'qty_made' => 'decimal:4',
            'compounding_fee_amount' => 'decimal:2',
            'packaging_fee_amount' => 'decimal:2',
            'material_cost_amount' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function compoundFormula(): BelongsTo
    {
        return $this->belongsTo(CompoundFormula::class, 'compound_formula_id');
    }

    public function prescriptionItem(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class, 'prescription_item_id');
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'compound_sale_id');
    }

    public function compoundSaleItems(): HasMany
    {
        return $this->hasMany(CompoundSaleItem::class, 'compound_sale_id');
    }
}
