<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * PlatformAdmin model for the `platform_admins` table.
 */
class PlatformAdmin extends Model
{
    use SoftDeletes;

    protected $table = 'platform_admins';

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
        'password',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'password' => 'hashed',
        ];
    }
}
