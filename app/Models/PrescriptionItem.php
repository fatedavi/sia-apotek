<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * PrescriptionItem model for the `prescription_items` table.
 */
class PrescriptionItem extends Model
{
    use BelongsToTenant;

    protected $table = 'prescription_items';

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
            'prescription_id' => 'integer',
            'line_no' => 'integer',
            'product_id' => 'integer',
            'compound_formula_id' => 'integer',
            'qty_prescribed_base' => 'decimal:4',
            'qty_dispensed_base' => 'decimal:4',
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

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function compoundSales(): HasMany
    {
        return $this->hasMany(CompoundSale::class, 'prescription_item_id');
    }
}
