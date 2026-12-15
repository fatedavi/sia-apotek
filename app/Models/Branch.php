<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes;

    protected $table = 'branches';

    protected $fillable = ['tenant_id', 'code', 'name', 'address', 'license_number', 'pharmacist_in_charge_id', 'is_main', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'is_main' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function pharmacistInCharge(): BelongsTo
    {
        return $this->belongsTo(Pharmacist::class, 'pharmacist_in_charge_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }
}
