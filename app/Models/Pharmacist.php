<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pharmacist extends Model
{
    use SoftDeletes;

    protected $table = 'pharmacists';

    protected $fillable = ['tenant_id', 'name', 'sipa_number', 'str_number', 'created_by', 'updated_by'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function branchesInCharge(): HasMany
    {
        return $this->hasMany(Branch::class, 'pharmacist_in_charge_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }
}
