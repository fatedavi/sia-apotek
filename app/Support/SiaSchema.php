<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;

/**
 * Shared column conventions for the SIA Apotek schema.
 *
 * Constraints are intentionally added in the final foreign-key migration so
 * every referenced table exists before any constraint is created.
 */
final class SiaSchema
{
    /**
     * Add the standard columns shared by every table.
     */
    public static function columns(
        Blueprint $table,
        bool $scoped = true,
        bool $branch = true,
        bool $master = false,
        bool $pivot = false,
    ): void {
        if (! $pivot) {
            $table->id();
        }

        if ($scoped) {
            $table->foreignId('tenant_id');

            if ($branch) {
                $table->foreignId('branch_id')->nullable();
                $table->index(['tenant_id', 'branch_id']);
            } else {
                $table->index('tenant_id');
            }
        }

        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();
        $table->timestamps();

        if ($master) {
            $table->softDeletes();
        }
    }

    /**
     * Uniqueness is tenant-scoped, except for truly global tables.
     */
    public static function unique(Blueprint $table, string $column): void
    {
        $table->unique(['tenant_id', $column]);
    }
}
