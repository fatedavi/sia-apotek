<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Support\TenantContext;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Database notification enriched with tenant/branch columns.
 */
class TenantDatabaseNotification extends DatabaseNotification
{
    use BelongsToTenant;

    protected $table = 'notifications';

    protected static function booted(): void
    {
        static::creating(function (self $notification): void {
            $context = app(TenantContext::class);

            if ($notification->getAttribute('branch_id') === null && $context->branchId() !== null) {
                $notification->setAttribute('branch_id', $context->branchId());
            }
        });
    }
}
