<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kontrak StockOpnameItem: qty_physical Qty? — NULL berarti belum dihitung,
        // berbeda dari hasil hitung fisik 0. Check constraint qty_physical >= 0
        // tetap berlaku untuk nilai non-NULL.
        DB::statement('ALTER TABLE stock_opname_items ALTER COLUMN qty_physical DROP NOT NULL');
        DB::statement('ALTER TABLE stock_opname_items ALTER COLUMN qty_physical DROP DEFAULT');
    }

    public function down(): void
    {
        // Kembalikan ke NOT NULL DEFAULT 0; baris yang belum dihitung menjadi 0.
        DB::statement('UPDATE stock_opname_items SET qty_physical = 0 WHERE qty_physical IS NULL');
        DB::statement('ALTER TABLE stock_opname_items ALTER COLUMN qty_physical SET DEFAULT 0');
        DB::statement('ALTER TABLE stock_opname_items ALTER COLUMN qty_physical SET NOT NULL');
    }
};
