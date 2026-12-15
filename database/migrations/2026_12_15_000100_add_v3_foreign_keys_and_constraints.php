<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Foreign keys (tables-only were created first; ORM models intentionally not created).
        Schema::table('branches', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('pharmacist_in_charge_id')->references('id')->on('pharmacists')->nullOnDelete();
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('role_permissions', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            $table->foreign('permission_id')->references('id')->on('permissions')->restrictOnDelete();
        });

        Schema::table('pharmacists', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->foreign('role_id')->references('id')->on('roles')->nullOnDelete();
            $table->foreign('pharmacist_id')->references('id')->on('pharmacists')->nullOnDelete();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
        });

        Schema::table('document_sequences', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('product_groups', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('units', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('product_category_id')->references('id')->on('product_categories')->nullOnDelete();
            $table->foreign('product_group_id')->references('id')->on('product_groups')->nullOnDelete();
            $table->foreign('base_unit_id')->references('id')->on('units')->restrictOnDelete();
        });

        Schema::table('product_units', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->foreign('unit_id')->references('id')->on('units')->restrictOnDelete();
        });

        Schema::table('price_levels', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('product_prices', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('product_unit_id')->references('id')->on('product_units')->cascadeOnDelete();
            $table->foreign('price_level_id')->references('id')->on('price_levels')->restrictOnDelete();
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('price_level_id')->references('id')->on('price_levels')->nullOnDelete();
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
        });

        Schema::table('payment_methods', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });

        Schema::table('stock_batches', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
            $table->foreign('stock_batch_id')->references('id')->on('stock_batches')->restrictOnDelete();
        });

        Schema::table('product_costs', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
        });

        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('stock_opname_items', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('stock_opname_id')->references('id')->on('stock_opnames')->cascadeOnDelete();
            $table->foreign('stock_batch_id')->references('id')->on('stock_batches')->restrictOnDelete();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('purchase_id')->references('id')->on('purchases')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
            $table->foreign('product_unit_id')->references('id')->on('product_units')->restrictOnDelete();
            $table->foreign('stock_batch_id')->references('id')->on('stock_batches')->nullOnDelete();
        });

        Schema::table('supplier_payments', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
            $table->foreign('purchase_id')->references('id')->on('purchases')->nullOnDelete();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->nullOnDelete();
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('doctor_id')->references('id')->on('doctors')->nullOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
            $table->foreign('pharmacist_id')->references('id')->on('pharmacists')->nullOnDelete();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
            $table->foreign('prescription_id')->references('id')->on('prescriptions')->nullOnDelete();
            $table->foreign('price_level_id')->references('id')->on('price_levels')->nullOnDelete();
            $table->foreign('voided_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
            $table->foreign('product_unit_id')->references('id')->on('product_units')->restrictOnDelete();
        });

        Schema::table('sale_payments', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnDelete();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->nullOnDelete();
        });

        // CHECK constraints (Postgres).
        DB::statement("ALTER TABLE tenants ADD CONSTRAINT tenants_status_check CHECK (status IN ('trial','active','suspended','closed'))");
        DB::statement("ALTER TABLE tenants ADD CONSTRAINT tenants_vat_rate_pct_check CHECK (vat_rate_pct >= 0)");
        DB::statement("ALTER TABLE product_groups ADD CONSTRAINT product_groups_regulation_class_check CHECK (regulation_class IS NULL OR regulation_class IN ('free','limited_free','hard','narcotic','psychotropic','precursor','oot'))");
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_product_type_check CHECK (product_type IN ('drug','medical_device','supplement','cosmetic','other'))");
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_min_stock_base_check CHECK (min_stock_base >= 0)");
        DB::statement("ALTER TABLE product_units ADD CONSTRAINT product_units_conversion_to_base_check CHECK (conversion_to_base > 0)");
        DB::statement("ALTER TABLE product_prices ADD CONSTRAINT product_prices_price_check CHECK (price >= 0)");
        DB::statement("ALTER TABLE warehouses ADD CONSTRAINT warehouses_warehouse_type_check CHECK (warehouse_type IN ('sales','storage'))");
        DB::statement("ALTER TABLE suppliers ADD CONSTRAINT suppliers_supplier_type_check CHECK (supplier_type IS NULL OR supplier_type IN ('pbf','distributor','other'))");
        DB::statement("ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_method_type_check CHECK (method_type IS NULL OR method_type IN ('cash','bank','digital','credit'))");
        DB::statement("ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_fee_pct_check CHECK (fee_pct >= 0)");
        DB::statement("ALTER TABLE stock_batches ADD CONSTRAINT stock_batches_status_check CHECK (status IN ('available','quarantine','disposed'))");
        DB::statement("ALTER TABLE stock_batches ADD CONSTRAINT stock_batches_qty_on_hand_check CHECK (qty_on_hand >= 0)");
        DB::statement("ALTER TABLE stock_batches ADD CONSTRAINT stock_batches_cost_per_base_check CHECK (cost_per_base >= 0)");
        DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT stock_movements_movement_type_check CHECK (movement_type IN ('opening','purchase_in','sale_out','sale_return_in','purchase_return_out','transfer_out','transfer_in','opname_adjust','disposal_out','compounding_out','correction'))");
        DB::statement("ALTER TABLE product_costs ADD CONSTRAINT product_costs_avg_cost_per_base_check CHECK (avg_cost_per_base >= 0)");
        DB::statement("ALTER TABLE product_costs ADD CONSTRAINT product_costs_last_cost_per_base_check CHECK (last_cost_per_base >= 0)");
        DB::statement("ALTER TABLE stock_opnames ADD CONSTRAINT stock_opnames_status_check CHECK (status IN ('draft','counting','approved','canceled'))");
        DB::statement("ALTER TABLE stock_opname_items ADD CONSTRAINT stock_opname_items_qty_system_check CHECK (qty_system >= 0)");
        DB::statement("ALTER TABLE stock_opname_items ADD CONSTRAINT stock_opname_items_qty_physical_check CHECK (qty_physical >= 0)");
        DB::statement("ALTER TABLE purchases ADD CONSTRAINT purchases_status_check CHECK (status IN ('pending','posted','void'))");
        DB::statement("ALTER TABLE purchases ADD CONSTRAINT purchases_amounts_check CHECK (subtotal_amount >= 0 AND discount_amount >= 0 AND tax_amount >= 0 AND total_amount >= 0 AND paid_amount >= 0)");
        DB::statement("ALTER TABLE purchase_items ADD CONSTRAINT purchase_items_qty_check CHECK (qty > 0 AND qty_base > 0)");
        DB::statement("ALTER TABLE purchase_items ADD CONSTRAINT purchase_items_amounts_check CHECK (unit_price >= 0 AND discount_pct >= 0 AND tax_amount >= 0 AND line_total_amount >= 0)");
        DB::statement("ALTER TABLE supplier_payments ADD CONSTRAINT supplier_payments_status_check CHECK (status IN ('posted','void'))");
        DB::statement("ALTER TABLE supplier_payments ADD CONSTRAINT supplier_payments_amount_check CHECK (amount > 0)");
        DB::statement("ALTER TABLE prescriptions ADD CONSTRAINT prescriptions_status_check CHECK (status IN ('open','dispensed','canceled'))");
        DB::statement("ALTER TABLE prescriptions ADD CONSTRAINT prescriptions_source_check CHECK (source IS NULL OR source IN ('paper','electronic'))");
        DB::statement("ALTER TABLE sales ADD CONSTRAINT sales_sale_type_check CHECK (sale_type IN ('retail','prescription'))");
        DB::statement("ALTER TABLE sales ADD CONSTRAINT sales_status_check CHECK (status IN ('pending','posted','void'))");
        DB::statement("ALTER TABLE sales ADD CONSTRAINT sales_amounts_check CHECK (subtotal_amount >= 0 AND discount_amount >= 0 AND service_amount >= 0 AND tax_amount >= 0 AND total_amount >= 0 AND paid_amount >= 0)");
        DB::statement("ALTER TABLE sale_items ADD CONSTRAINT sale_items_qty_check CHECK (qty > 0 AND qty_base > 0)");
        DB::statement("ALTER TABLE sale_items ADD CONSTRAINT sale_items_amounts_check CHECK (unit_price >= 0 AND discount_amount >= 0 AND tax_amount >= 0 AND line_total_amount >= 0 AND cogs_amount >= 0)");
        DB::statement("ALTER TABLE sale_payments ADD CONSTRAINT sale_payments_status_check CHECK (status IN ('paid','pending','failed','refunded'))");
        DB::statement("ALTER TABLE sale_payments ADD CONSTRAINT sale_payments_amount_check CHECK (amount >= 0)");

        // One base unit per product (conversion_to_base = 1). ERD v3: exactly one per product.
        DB::statement("CREATE UNIQUE INDEX product_units_one_base_per_product_idx ON product_units (tenant_id, product_id) WHERE conversion_to_base = 1");

        // FEFO / expiry partial indexes (Postgres).
        DB::statement("CREATE INDEX stock_batches_fefo_idx ON stock_batches (tenant_id, warehouse_id, product_id, expiry_date, id) WHERE qty_on_hand > 0");
        DB::statement("CREATE INDEX stock_batches_branch_expiry_idx ON stock_batches (tenant_id, branch_id, expiry_date) WHERE qty_on_hand > 0");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS stock_batches_branch_expiry_idx');
        DB::statement('DROP INDEX IF EXISTS stock_batches_fefo_idx');
        DB::statement('DROP INDEX IF EXISTS product_units_one_base_per_product_idx');

        foreach ([
            'sale_payments_amount_check', 'sale_payments_status_check',
            'sale_items_amounts_check', 'sale_items_qty_check',
            'sales_amounts_check', 'sales_status_check', 'sales_sale_type_check',
            'prescriptions_source_check', 'prescriptions_status_check',
            'supplier_payments_amount_check', 'supplier_payments_status_check',
            'purchase_items_amounts_check', 'purchase_items_qty_check',
            'purchases_amounts_check', 'purchases_status_check',
            'stock_opname_items_qty_physical_check', 'stock_opname_items_qty_system_check',
            'stock_opnames_status_check',
            'product_costs_last_cost_per_base_check', 'product_costs_avg_cost_per_base_check',
            'stock_movements_movement_type_check',
            'stock_batches_cost_per_base_check', 'stock_batches_qty_on_hand_check', 'stock_batches_status_check',
            'payment_methods_fee_pct_check', 'payment_methods_method_type_check',
            'suppliers_supplier_type_check',
            'warehouses_warehouse_type_check',
            'product_prices_price_check',
            'product_units_conversion_to_base_check',
            'products_min_stock_base_check', 'products_product_type_check',
            'product_groups_regulation_class_check',
            'tenants_vat_rate_pct_check', 'tenants_status_check',
        ] as $check) {
            $table = substr($check, 0, strrpos($check, '_check'));
            // table name derived above is imperfect for multi-word; use explicit drops instead below
        }

        // Explicit drops (table => constraints)
        $checks = [
            'tenants' => ['tenants_status_check', 'tenants_vat_rate_pct_check'],
            'product_groups' => ['product_groups_regulation_class_check'],
            'products' => ['products_product_type_check', 'products_min_stock_base_check'],
            'product_units' => ['product_units_conversion_to_base_check'],
            'product_prices' => ['product_prices_price_check'],
            'warehouses' => ['warehouses_warehouse_type_check'],
            'suppliers' => ['suppliers_supplier_type_check'],
            'payment_methods' => ['payment_methods_method_type_check', 'payment_methods_fee_pct_check'],
            'stock_batches' => ['stock_batches_status_check', 'stock_batches_qty_on_hand_check', 'stock_batches_cost_per_base_check'],
            'stock_movements' => ['stock_movements_movement_type_check'],
            'product_costs' => ['product_costs_avg_cost_per_base_check', 'product_costs_last_cost_per_base_check'],
            'stock_opnames' => ['stock_opnames_status_check'],
            'stock_opname_items' => ['stock_opname_items_qty_system_check', 'stock_opname_items_qty_physical_check'],
            'purchases' => ['purchases_status_check', 'purchases_amounts_check'],
            'purchase_items' => ['purchase_items_qty_check', 'purchase_items_amounts_check'],
            'supplier_payments' => ['supplier_payments_status_check', 'supplier_payments_amount_check'],
            'prescriptions' => ['prescriptions_status_check', 'prescriptions_source_check'],
            'sales' => ['sales_sale_type_check', 'sales_status_check', 'sales_amounts_check'],
            'sale_items' => ['sale_items_qty_check', 'sale_items_amounts_check'],
            'sale_payments' => ['sale_payments_status_check', 'sale_payments_amount_check'],
        ];
        foreach ($checks as $table => $names) {
            foreach ($names as $name) {
                DB::statement("ALTER TABLE {$table} DROP CONSTRAINT IF EXISTS {$name}");
            }
        }

        // Drop FKs (reverse order of creation).
        Schema::table('sale_payments', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['sale_id']);
            $table->dropForeign(['payment_method_id']);
        });
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['sale_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['product_unit_id']);
        });
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['prescription_id']);
            $table->dropForeign(['price_level_id']);
            $table->dropForeign(['voided_by']);
        });
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['doctor_id']);
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['pharmacist_id']);
        });
        Schema::table('supplier_payments', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['purchase_id']);
            $table->dropForeign(['payment_method_id']);
        });
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['purchase_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['product_unit_id']);
            $table->dropForeign(['stock_batch_id']);
        });
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropForeign(['supplier_id']);
        });
        Schema::table('stock_opname_items', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['stock_opname_id']);
            $table->dropForeign(['stock_batch_id']);
        });
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropForeign(['approved_by']);
        });
        Schema::table('product_costs', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['product_id']);
        });
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['stock_batch_id']);
        });
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropForeign(['product_id']);
        });
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
        });
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['price_level_id']);
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('product_prices', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['product_unit_id']);
            $table->dropForeign(['price_level_id']);
        });
        Schema::table('price_levels', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('product_units', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['unit_id']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['product_category_id']);
            $table->dropForeign(['product_group_id']);
            $table->dropForeign(['base_unit_id']);
        });
        Schema::table('units', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('product_groups', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('document_sequences', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
        });
        Schema::table('settings', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
        });
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['role_id']);
            $table->dropForeign(['pharmacist_id']);
        });
        Schema::table('pharmacists', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['permission_id']);
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });
        Schema::table('branches', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['pharmacist_in_charge_id']);
        });
    }
};
