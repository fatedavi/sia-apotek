<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class InUseChecker
{
    /**
     * Cek apakah sebuah record dipakai oleh tabel lain (tanpa FK fisik).
     *
     * @param  list<array{table: string, column: string}>  $references
     */
    public static function isUsed(int $id, array $references): bool
    {
        foreach ($references as $reference) {
            $table = $reference['table'];
            $column = $reference['column'];

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            if (DB::table($table)->where($column, $id)->exists()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<int>  $ids
     * @param  list<array{table: string, column: string}>  $references
     */
    public static function isUsedAny(array $ids, array $references): bool
    {
        if ($ids === []) {
            return false;
        }

        foreach ($references as $reference) {
            $table = $reference['table'];
            $column = $reference['column'];

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            if (DB::table($table)->whereIn($column, $ids)->exists()) {
                return true;
            }
        }

        return false;
    }
}
