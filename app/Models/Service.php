<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Service model for the `services` table.
 */
class Service extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'services';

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
            'price' => 'decimal:2',
            'is_taxable' => 'boolean',
            'income_account_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function incomeAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'income_account_id');
    }

    public function compoundFormulas(): HasMany
    {
        return $this->hasMany(CompoundFormula::class, 'service_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'service_id');
    }
}
