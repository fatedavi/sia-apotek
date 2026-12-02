<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Pharmacist model for the `pharmacists` table.
 */
class Pharmacist extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'pharmacists';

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
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class, 'pharmacist_in_charge_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'pharmacist_id');
    }

    public function stockDisposals(): HasMany
    {
        return $this->hasMany(StockDisposal::class, 'pharmacist_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'pharmacist_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'pharmacist_id');
    }

    public function patientMedicationNotes(): HasMany
    {
        return $this->hasMany(PatientMedicationNote::class, 'pharmacist_id');
    }
}
