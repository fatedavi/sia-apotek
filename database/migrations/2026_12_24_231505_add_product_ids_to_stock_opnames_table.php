<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Scope opname (StockOpnameInput.product_ids). NULL = semua produk di gudang.
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->jsonb('product_ids')->nullable()->after('warehouse_id');
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropColumn('product_ids');
        });
    }
};
