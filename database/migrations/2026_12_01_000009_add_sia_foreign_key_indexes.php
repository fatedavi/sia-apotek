<?php

use App\Support\SiaRelations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The schema PDF requires an index on foreign keys. tenant_id is already
     * covered by SiaSchema's (tenant_id, branch_id) / tenant-scoped indexes,
     * and the two RBAC role_id columns already have unique indexes.
     */
    public function up(): void
    {
        foreach (SiaRelations::all() as $relation) {
            $index = $this->indexName($relation);

            if (! SiaRelations::needsIndex($relation) || Schema::hasIndex($relation['table'], $index)) {
                continue;
            }

            Schema::table($relation['table'], function (Blueprint $table) use ($relation, $index) {
                $table->index($relation['column'], $index);
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(SiaRelations::all()) as $relation) {
            $index = $this->indexName($relation);

            if (! Schema::hasIndex($relation['table'], $index)) {
                continue;
            }

            Schema::table($relation['table'], function (Blueprint $table) use ($index) {
                $table->dropIndex($index);
            });
        }
    }

    /** @param array{table: string, column: string, parent: string, name: string} $relation */
    private function indexName(array $relation): string
    {
        return str_replace('_foreign', '_index', $relation['name']);
    }
};
