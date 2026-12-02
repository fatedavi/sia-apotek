<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * BranchRequest model for the `branch_requests` table.
 */
class BranchRequest extends Model
{
    use BelongsToTenant;

    protected $table = 'branch_requests';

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
            'request_date' => 'date',
            'requesting_branch_id' => 'integer',
            'supplying_branch_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function requestingBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'requesting_branch_id');
    }

    public function supplyingBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'supplying_branch_id');
    }

    public function branchRequestItems(): HasMany
    {
        return $this->hasMany(BranchRequestItem::class, 'branch_request_id');
    }

    public function branchDistributions(): HasMany
    {
        return $this->hasMany(BranchDistribution::class, 'branch_request_id');
    }
}
