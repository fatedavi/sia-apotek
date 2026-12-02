<?php

use App\Support\SiaChecks;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align the database with the schema PDF:
     * - restore the missing schedule time columns,
     * - keep stock balances at quantity precision,
     * - enforce the documented enum values and non-negative stock.
     */
    public function up(): void
    {
        Schema::table('shift_schedules', function (Blueprint $table) {
            $table->time('start_time');
            $table->time('end_time');
        });

        Schema::table('attendance_schedules', function (Blueprint $table) {
            $table->time('start_time');
            $table->time('end_time');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->decimal('balance_after', 18, 4)->change();
        });

        foreach (SiaChecks::all() as $check) {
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
        foreach (array_reverse(SiaChecks::all()) as $check) {
            DB::statement(sprintf(
                'ALTER TABLE "%s" DROP CONSTRAINT IF EXISTS "%s"',
                $check['table'],
                $check['name'],
            ));
        }

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->decimal('balance_after', 18, 2)->change();
        });

        Schema::table('attendance_schedules', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
        });

        Schema::table('shift_schedules', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
        });
    }
};
