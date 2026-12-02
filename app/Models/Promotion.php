<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Promotion model for the `promotions` table.
 */
class Promotion extends Model
{
    use BelongsToTenant;

    protected $table = 'promotions';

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
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'priority' => 'integer',
            'price_level_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function priceLevel(): BelongsTo
    {
        return $this->belongsTo(PriceLevel::class, 'price_level_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'promotion_id');
    }

    public function promotionRules(): HasMany
    {
        return $this->hasMany(PromotionRule::class, 'promotion_id');
    }
}
