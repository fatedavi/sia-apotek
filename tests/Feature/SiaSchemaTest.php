<?php

namespace Tests\Feature;

use App\Support\SiaChecks;
use App\Support\SiaRelations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiaSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_sia_foreign_keys_exist(): void
    {
        $existing = collect($this->constraints('f'))
            ->mapWithKeys(fn (object $row): array => [$row->table_name.'.'.$row->constraint_name => true]);

        foreach (SiaRelations::all() as $relation) {
            $this->assertTrue(
                $existing->has($relation['table'].'.'.$relation['name']),
                "Missing foreign key {$relation['name']} on {$relation['table']}.",
            );
        }
    }

    public function test_all_sia_check_constraints_exist(): void
    {
        $existing = collect($this->constraints('c'))
            ->mapWithKeys(fn (object $row): array => [$row->table_name.'.'.$row->constraint_name => true]);

        foreach (SiaChecks::all() as $check) {
            $this->assertTrue(
                $existing->has($check['table'].'.'.$check['name']),
                "Missing check constraint {$check['name']} on {$check['table']}.",
            );
        }
    }

    public function test_schedule_times_and_stock_balance_precision_match_the_pdf(): void
    {
        foreach (['shift_schedules', 'attendance_schedules'] as $table) {
            foreach (['start_time', 'end_time'] as $column) {
                $this->assertSame(
                    'time without time zone',
                    $this->column($table, $column)->data_type,
                    "{$table}.{$column} should be a time column.",
                );
            }
        }

        $this->assertSame(4, (int) $this->column('stock_movements', 'balance_after')->numeric_scale);
    }

    public function test_every_business_table_has_a_model(): void
    {
        $tables = [];

        foreach (SiaRelations::all() as $relation) {
            $tables[$relation['table']] = true;
            $tables[$relation['parent']] = true;
        }

        foreach (array_keys($tables) as $table) {
            $class = 'App\\Models\\'.Str::studly(Str::singular($table));

            $this->assertTrue(class_exists($class), "Missing model {$class} for table {$table}.");
        }
    }

    /** @return list<object> */
    private function constraints(string $type): array
    {
        return DB::select(
            <<<'SQL'
                select t.relname as table_name, c.conname as constraint_name
                from pg_constraint c
                join pg_class t on t.oid = c.conrelid
                join pg_namespace n on n.oid = t.relnamespace
                where n.nspname = 'public' and c.contype = ?
            SQL,
            [$type],
        );
    }

    private function column(string $table, string $column): object
    {
        $result = DB::selectOne(
            <<<'SQL'
                select data_type, numeric_scale
                from information_schema.columns
                where table_schema = 'public' and table_name = ? and column_name = ?
            SQL,
            [$table, $column],
        );

        $this->assertNotNull($result, "Column {$table}.{$column} does not exist.");

        return $result;
    }
}
