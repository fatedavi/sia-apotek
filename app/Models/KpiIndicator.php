<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * KpiIndicator model for the `kpi_indicators` table.
 */
class KpiIndicator extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'kpi_indicators';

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
            'kpi_division_id' => 'integer',
            'kpi_unit_id' => 'integer',
            'target_value' => 'decimal:2',
            'weight_pct' => 'decimal:4',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function kpiDivision(): BelongsTo
    {
        return $this->belongsTo(KpiDivision::class, 'kpi_division_id');
    }

    public function kpiUnit(): BelongsTo
    {
        return $this->belongsTo(KpiUnit::class, 'kpi_unit_id');
    }

    public function kpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'kpi_indicator_id');
    }
}
