<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Prescription model for the `prescriptions` table.
 */
class Prescription extends Model
{
    use BelongsToTenant;

    protected $table = 'prescriptions';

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
            'prescription_date' => 'date',
            'doctor_id' => 'integer',
            'customer_id' => 'integer',
            'pharmacist_id' => 'integer',
            'disease_id' => 'integer',
            'iter_total' => 'integer',
            'iter_used' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class, 'disease_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(Pharmacist::class, 'pharmacist_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'prescription_id');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'prescription_id');
    }

    public function patientMedicationNotes(): HasMany
    {
        return $this->hasMany(PatientMedicationNote::class, 'prescription_id');
    }
}
