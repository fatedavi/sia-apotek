<?php

use App\Support\SiaChecks;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The first pass only saw single-line enum comments. These columns have
     * multi-line comments in the PDF, so add their checks in a follow-up.
     *
     * @var list<string>
     */
    private const NEW_CHECKS = [
        'product_groups.regulation_class',
        'services.service_type',
        'stock_movements.movement_type',
        'promotions.promo_type',
        'journals.source_type',
        'accounting_mappings.event_code',
        'accounting_mappings.role_code',
    ];

    public function up(): void
    {
        $existing = collect($this->existingChecks())
            ->mapWithKeys(fn (object $row): array => [$row->table_name.'.'.$row->constraint_name => true]);

        foreach (SiaChecks::all() as $check) {
            $identity = $check['table'].'.'.$check['column'];

            if (! in_array($identity, self::NEW_CHECKS, true) || $existing->has($check['table'].'.'.$check['name'])) {
                continue;
            }

            DB::statement(sprintf(
                'ALTER TABLE "%s" ADD CONSTRAINT "%s" CHECK (%s)',
                $check['table'],
                $check['name'],
                $check['expression'],
            ));
        }
    }

    public function down(): void
    {
        foreach (SiaChecks::all() as $check) {
            if (! in_array($check['table'].'.'.$check['column'], self::NEW_CHECKS, true)) {
                continue;
            }

            DB::statement(sprintf(
                'ALTER TABLE "%s" DROP CONSTRAINT IF EXISTS "%s"',
                $check['table'],
                $check['name'],
            ));
        }
    }

    /** @return list<object> */
    private function existingChecks(): array
    {
        return DB::select(
            <<<'SQL'
                select t.relname as table_name, c.conname as constraint_name
                from pg_constraint c
                join pg_class t on t.oid = c.conrelid
                join pg_namespace n on n.oid = t.relnamespace
                where n.nspname = 'public' and c.contype = 'c'
            SQL,
        );
    }
};
