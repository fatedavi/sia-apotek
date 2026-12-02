<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DoctorIncentive model for the `doctor_incentives` table.
 */
class DoctorIncentive extends Model
{
    use BelongsToTenant;

    protected $table = 'doctor_incentives';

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
            'partner_doctor_id' => 'integer',
            'sale_id' => 'integer',
            'base_amount' => 'decimal:2',
            'incentive_amount' => 'decimal:2',
            'doctor_incentive_payment_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function doctorIncentivePayment(): BelongsTo
    {
        return $this->belongsTo(DoctorIncentivePayment::class, 'doctor_incentive_payment_id');
    }

    public function partnerDoctor(): BelongsTo
    {
        return $this->belongsTo(PartnerDoctor::class, 'partner_doctor_id');
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }
}
