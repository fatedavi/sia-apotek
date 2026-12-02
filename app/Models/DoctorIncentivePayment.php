<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * DoctorIncentivePayment model for the `doctor_incentive_payments` table.
 */
class DoctorIncentivePayment extends Model
{
    use BelongsToTenant;

    protected $table = 'doctor_incentive_payments';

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
            'payment_date' => 'date',
            'partner_doctor_id' => 'integer',
            'total_amount' => 'decimal:2',
            'payment_method_id' => 'integer',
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

    public function partnerDoctor(): BelongsTo
    {
        return $this->belongsTo(PartnerDoctor::class, 'partner_doctor_id');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function doctorIncentives(): HasMany
    {
        return $this->hasMany(DoctorIncentive::class, 'doctor_incentive_payment_id');
    }
}
