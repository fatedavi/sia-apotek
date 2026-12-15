<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use SoftDeletes;

    protected $table = 'tenants';

    protected $fillable = ['code', 'name', 'npwp', 'is_pkp', 'vat_rate_pct', 'status', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'is_pkp' => 'boolean',
            'vat_rate_pct' => 'decimal:4',
        ];
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }
}
