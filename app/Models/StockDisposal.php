<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * StockDisposal model for the `stock_disposals` table.
 */
class StockDisposal extends Model
{
    use BelongsToTenant;

    protected $table = 'stock_disposals';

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
            'disposal_date' => 'date',
            'pharmacist_id' => 'integer',
            'journal_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class, 'journal_id');
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(Pharmacist::class, 'pharmacist_id');
    }

    public function stockDisposalItems(): HasMany
    {
        return $this->hasMany(StockDisposalItem::class, 'stock_disposal_id');
    }
}
