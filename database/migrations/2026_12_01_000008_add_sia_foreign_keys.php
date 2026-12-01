<?php

use App\Support\SiaRelations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relations live in SiaRelations (grouped by the PDF modules), not here.
     * Names are explicit so rollback does not depend on Laravel's naming guess.
     */
    public function up(): void
    {
        foreach (SiaRelations::all() as $relation) {
            Schema::table($relation['table'], function (Blueprint $table) use ($relation) {
                $table->foreign($relation['column'], $relation['name'])
                    ->references('id')
                    ->on($relation['parent']);
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(SiaRelations::all()) as $relation) {
            Schema::table($relation['table'], function (Blueprint $table) use ($relation) {
                $table->dropForeign($relation['name']);
            });
        }
    }
};
