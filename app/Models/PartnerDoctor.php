<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * PartnerDoctor model for the `partner_doctors` table.
 */
class PartnerDoctor extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'partner_doctors';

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
            'doctor_id' => 'integer',
            'partner_since' => 'date',
            'incentive_value' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function doctorIncentives(): HasMany
    {
        return $this->hasMany(DoctorIncentive::class, 'partner_doctor_id');
    }

    public function doctorIncentivePayments(): HasMany
    {
        return $this->hasMany(DoctorIncentivePayment::class, 'partner_doctor_id');
    }
}
