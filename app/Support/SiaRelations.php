<?php

namespace App\Support;

/**
 * Foreign-key relations from the SIA Apotek schema PDF, grouped by PDF module.
 *
 * This is the single source of truth for FK migrations and index migrations.
 * Values are child table => [column => referenced table]; the referenced
 * primary key is always `id`. Standard `tenant_id` / `branch_id` relations are
 * included because they are real constraints in the database.
 */
final class SiaRelations
{
    /** @var array<string, array<string, array<string, string>>> */
    private const MODULES = [
        'A. Platform dan keamanan' => [
            'subscriptions' => [
                'branch_id' => 'branches',
                'plan_id' => 'plans',
                'tenant_id' => 'tenants',
            ],
            'subscription_invoices' => [
                'branch_id' => 'branches',
                'subscription_id' => 'subscriptions',
                'tenant_id' => 'tenants',
            ],
            'branches' => [
                'pharmacist_in_charge_id' => 'pharmacists',
                'tenant_id' => 'tenants',
            ],
            'users' => [
                'branch_id' => 'branches',
                'pharmacist_id' => 'pharmacists',
                'tenant_id' => 'tenants',
            ],
            'user_branches' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'roles' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'role_has_permissions' => [
                'branch_id' => 'branches',
                'permission_id' => 'permissions',
                'role_id' => 'roles',
                'tenant_id' => 'tenants',
            ],
            'model_has_roles' => [
                'branch_id' => 'branches',
                'role_id' => 'roles',
                'tenant_id' => 'tenants',
            ],
            'activity_logs' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'settings' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'document_sequences' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'import_batches' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'file_attachments' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
        ],
        'B. Master data' => [
            'product_categories' => [
                'branch_id' => 'branches',
                'parent_id' => 'product_categories',
                'tenant_id' => 'tenants',
            ],
            'product_groups' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'manufacturers' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'units' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'products' => [
                'base_unit_id' => 'units',
                'branch_id' => 'branches',
                'manufacturer_id' => 'manufacturers',
                'product_category_id' => 'product_categories',
                'product_group_id' => 'product_groups',
                'tenant_id' => 'tenants',
            ],
            'product_units' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
                'unit_id' => 'units',
            ],
            'price_levels' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'product_prices' => [
                'branch_id' => 'branches',
                'price_level_id' => 'price_levels',
                'product_unit_id' => 'product_units',
                'tenant_id' => 'tenants',
            ],
            'price_histories' => [
                'branch_id' => 'branches',
                'changed_by' => 'users',
                'price_level_id' => 'price_levels',
                'product_unit_id' => 'product_units',
                'tenant_id' => 'tenants',
            ],
            'suppliers' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'supplier_products' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'customers' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'doctors' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'pharmacists' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'warehouses' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'storage_locations' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'services' => [
                'branch_id' => 'branches',
                'income_account_id' => 'accounts',
                'tenant_id' => 'tenants',
            ],
            'compound_formulas' => [
                'branch_id' => 'branches',
                'service_id' => 'services',
                'tenant_id' => 'tenants',
            ],
            'compound_formula_items' => [
                'branch_id' => 'branches',
                'compound_formula_id' => 'compound_formulas',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
            ],
            'label_templates' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'diseases' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'sales_channels' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'payment_methods' => [
                'account_id' => 'accounts',
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
        ],
        'C. Stok' => [
            'stock_batches' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'storage_location_id' => 'storage_locations',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'stock_movements' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'stock_batch_id' => 'stock_batches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
                'warehouse_id' => 'warehouses',
            ],
            'product_costs' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
            ],
            'stock_opnames' => [
                'approved_by' => 'users',
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'stock_opname_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'stock_batch_id' => 'stock_batches',
                'stock_opname_id' => 'stock_opnames',
                'tenant_id' => 'tenants',
            ],
            'stock_transfers' => [
                'branch_id' => 'branches',
                'from_warehouse_id' => 'warehouses',
                'tenant_id' => 'tenants',
                'to_warehouse_id' => 'warehouses',
            ],
            'stock_transfer_items' => [
                'branch_id' => 'branches',
                'from_stock_batch_id' => 'stock_batches',
                'product_id' => 'products',
                'stock_transfer_id' => 'stock_transfers',
                'tenant_id' => 'tenants',
                'to_stock_batch_id' => 'stock_batches',
            ],
            'stock_disposals' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'pharmacist_id' => 'pharmacists',
                'tenant_id' => 'tenants',
            ],
            'stock_disposal_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'stock_batch_id' => 'stock_batches',
                'stock_disposal_id' => 'stock_disposals',
                'tenant_id' => 'tenants',
            ],
        ],
        'D. Pembelian dan konsinyasi' => [
            'defectas' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'purchase_order_id' => 'purchase_orders',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'purchase_orders' => [
                'branch_id' => 'branches',
                'pharmacist_id' => 'pharmacists',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'purchase_order_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'purchase_order_id' => 'purchase_orders',
                'tenant_id' => 'tenants',
                'unit_id' => 'units',
            ],
            'purchases' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'purchase_order_id' => 'purchase_orders',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'purchase_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'purchase_id' => 'purchases',
                'purchase_order_item_id' => 'purchase_order_items',
                'stock_batch_id' => 'stock_batches',
                'tenant_id' => 'tenants',
                'unit_id' => 'units',
            ],
            'purchase_returns' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'purchase_id' => 'purchases',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'purchase_return_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'purchase_item_id' => 'purchase_items',
                'purchase_return_id' => 'purchase_returns',
                'stock_batch_id' => 'stock_batches',
                'tenant_id' => 'tenants',
            ],
            'supplier_payments' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'payment_method_id' => 'payment_methods',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'supplier_payment_items' => [
                'branch_id' => 'branches',
                'purchase_id' => 'purchases',
                'supplier_payment_id' => 'supplier_payments',
                'tenant_id' => 'tenants',
            ],
            'consignment_receipts' => [
                'branch_id' => 'branches',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'consignment_items' => [
                'branch_id' => 'branches',
                'consignment_receipt_id' => 'consignment_receipts',
                'product_id' => 'products',
                'stock_batch_id' => 'stock_batches',
                'tenant_id' => 'tenants',
            ],
            'consignment_payments' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'payment_method_id' => 'payment_methods',
                'supplier_id' => 'suppliers',
                'tenant_id' => 'tenants',
            ],
            'consignment_payment_items' => [
                'branch_id' => 'branches',
                'consignment_item_id' => 'consignment_items',
                'consignment_payment_id' => 'consignment_payments',
                'tenant_id' => 'tenants',
            ],
        ],
        'E. Penjualan, shift, dan resep' => [
            'shifts' => [
                'branch_id' => 'branches',
                'cashier_id' => 'users',
                'tenant_id' => 'tenants',
            ],
            'shift_schedules' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'cash_movements' => [
                'account_id' => 'accounts',
                'branch_id' => 'branches',
                'shift_id' => 'shifts',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'sales' => [
                'branch_id' => 'branches',
                'cashier_id' => 'users',
                'customer_id' => 'customers',
                'journal_id' => 'journals',
                'prescription_id' => 'prescriptions',
                'price_level_id' => 'price_levels',
                'sales_channel_id' => 'sales_channels',
                'shift_id' => 'shifts',
                'tenant_id' => 'tenants',
                'warehouse_id' => 'warehouses',
            ],
            'sale_items' => [
                'branch_id' => 'branches',
                'compound_sale_id' => 'compound_sales',
                'product_id' => 'products',
                'promotion_id' => 'promotions',
                'sale_id' => 'sales',
                'service_id' => 'services',
                'tenant_id' => 'tenants',
                'unit_id' => 'units',
            ],
            'sale_item_batches' => [
                'branch_id' => 'branches',
                'sale_item_id' => 'sale_items',
                'stock_batch_id' => 'stock_batches',
                'stock_movement_id' => 'stock_movements',
                'tenant_id' => 'tenants',
            ],
            'sale_payments' => [
                'branch_id' => 'branches',
                'payment_method_id' => 'payment_methods',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'prescriptions' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'disease_id' => 'diseases',
                'doctor_id' => 'doctors',
                'pharmacist_id' => 'pharmacists',
                'tenant_id' => 'tenants',
            ],
            'prescription_items' => [
                'branch_id' => 'branches',
                'compound_formula_id' => 'compound_formulas',
                'prescription_id' => 'prescriptions',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
            ],
            'compound_sales' => [
                'branch_id' => 'branches',
                'compound_formula_id' => 'compound_formulas',
                'prescription_item_id' => 'prescription_items',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'compound_sale_items' => [
                'branch_id' => 'branches',
                'compound_sale_id' => 'compound_sales',
                'product_id' => 'products',
                'stock_batch_id' => 'stock_batches',
                'stock_movement_id' => 'stock_movements',
                'tenant_id' => 'tenants',
            ],
            'sale_returns' => [
                'authorized_by' => 'users',
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'journal_id' => 'journals',
                'refund_method_id' => 'payment_methods',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'sale_return_items' => [
                'branch_id' => 'branches',
                'product_id' => 'products',
                'sale_item_id' => 'sale_items',
                'sale_return_id' => 'sale_returns',
                'stock_batch_id' => 'stock_batches',
                'tenant_id' => 'tenants',
            ],
            'promotions' => [
                'branch_id' => 'branches',
                'price_level_id' => 'price_levels',
                'tenant_id' => 'tenants',
            ],
            'promotion_rules' => [
                'branch_id' => 'branches',
                'free_product_id' => 'products',
                'product_category_id' => 'product_categories',
                'product_id' => 'products',
                'promotion_id' => 'promotions',
                'tenant_id' => 'tenants',
            ],
            'rejected_requests' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'patient_medication_notes' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'pharmacist_id' => 'pharmacists',
                'prescription_id' => 'prescriptions',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
        ],
        'F. Keuangan dan akuntansi' => [
            'accounts' => [
                'branch_id' => 'branches',
                'parent_id' => 'accounts',
                'tenant_id' => 'tenants',
            ],
            'fiscal_periods' => [
                'branch_id' => 'branches',
                'closed_by' => 'users',
                'tenant_id' => 'tenants',
            ],
            'journals' => [
                'branch_id' => 'branches',
                'fiscal_period_id' => 'fiscal_periods',
                'reversed_journal_id' => 'journals',
                'tenant_id' => 'tenants',
            ],
            'journal_lines' => [
                'account_id' => 'accounts',
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'tenant_id' => 'tenants',
            ],
            'accounting_mappings' => [
                'account_id' => 'accounts',
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'receivables' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'tenant_id' => 'tenants',
            ],
            'receivable_payments' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'journal_id' => 'journals',
                'payment_method_id' => 'payment_methods',
                'tenant_id' => 'tenants',
            ],
            'receivable_payment_items' => [
                'branch_id' => 'branches',
                'receivable_id' => 'receivables',
                'receivable_payment_id' => 'receivable_payments',
                'tenant_id' => 'tenants',
            ],
            'expenses' => [
                'branch_id' => 'branches',
                'expense_account_id' => 'accounts',
                'journal_id' => 'journals',
                'payment_method_id' => 'payment_methods',
                'tenant_id' => 'tenants',
            ],
            'capital_entries' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'payment_method_id' => 'payment_methods',
                'tenant_id' => 'tenants',
            ],
            'tax_records' => [
                'branch_id' => 'branches',
                'fiscal_period_id' => 'fiscal_periods',
                'tenant_id' => 'tenants',
            ],
        ],
        'G. Modul lanjutan (fase 3 dan 4)' => [
            'member_levels' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'members' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'member_level_id' => 'member_levels',
                'tenant_id' => 'tenants',
            ],
            'point_transactions' => [
                'branch_id' => 'branches',
                'member_id' => 'members',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'payment_transactions' => [
                'branch_id' => 'branches',
                'online_order_id' => 'online_orders',
                'payment_method_id' => 'payment_methods',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'payment_settlements' => [
                'bank_account_id' => 'accounts',
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'tenant_id' => 'tenants',
            ],
            'payment_settlement_items' => [
                'branch_id' => 'branches',
                'payment_settlement_id' => 'payment_settlements',
                'payment_transaction_id' => 'payment_transactions',
                'tenant_id' => 'tenants',
            ],
            'online_orders' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'sale_id' => 'sales',
                'sales_channel_id' => 'sales_channels',
                'tenant_id' => 'tenants',
            ],
            'online_order_items' => [
                'branch_id' => 'branches',
                'online_order_id' => 'online_orders',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
                'unit_id' => 'units',
            ],
            'shipments' => [
                'branch_id' => 'branches',
                'online_order_id' => 'online_orders',
                'tenant_id' => 'tenants',
            ],
            'notification_templates' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'notification_logs' => [
                'branch_id' => 'branches',
                'customer_id' => 'customers',
                'notification_template_id' => 'notification_templates',
                'tenant_id' => 'tenants',
            ],
            'partner_doctors' => [
                'branch_id' => 'branches',
                'doctor_id' => 'doctors',
                'tenant_id' => 'tenants',
            ],
            'doctor_incentives' => [
                'branch_id' => 'branches',
                'doctor_incentive_payment_id' => 'doctor_incentive_payments',
                'partner_doctor_id' => 'partner_doctors',
                'sale_id' => 'sales',
                'tenant_id' => 'tenants',
            ],
            'doctor_incentive_payments' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'partner_doctor_id' => 'partner_doctors',
                'payment_method_id' => 'payment_methods',
                'tenant_id' => 'tenants',
            ],
            'branch_requests' => [
                'branch_id' => 'branches',
                'requesting_branch_id' => 'branches',
                'supplying_branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'branch_request_items' => [
                'branch_id' => 'branches',
                'branch_request_id' => 'branch_requests',
                'product_id' => 'products',
                'tenant_id' => 'tenants',
            ],
            'branch_distributions' => [
                'branch_id' => 'branches',
                'branch_request_id' => 'branch_requests',
                'from_branch_id' => 'branches',
                'receivable_id' => 'receivables',
                'stock_transfer_id' => 'stock_transfers',
                'tenant_id' => 'tenants',
                'to_branch_id' => 'branches',
            ],
            'employees' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
            'attendance_schedules' => [
                'branch_id' => 'branches',
                'employee_id' => 'employees',
                'tenant_id' => 'tenants',
            ],
            'attendances' => [
                'branch_id' => 'branches',
                'employee_id' => 'employees',
                'tenant_id' => 'tenants',
                'verified_by' => 'users',
            ],
            'salary_components' => [
                'account_id' => 'accounts',
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'salary_masters' => [
                'branch_id' => 'branches',
                'employee_id' => 'employees',
                'salary_component_id' => 'salary_components',
                'tenant_id' => 'tenants',
            ],
            'payroll_runs' => [
                'branch_id' => 'branches',
                'journal_id' => 'journals',
                'tenant_id' => 'tenants',
            ],
            'payslips' => [
                'branch_id' => 'branches',
                'employee_id' => 'employees',
                'payroll_run_id' => 'payroll_runs',
                'tenant_id' => 'tenants',
            ],
            'payslip_items' => [
                'branch_id' => 'branches',
                'payslip_id' => 'payslips',
                'salary_component_id' => 'salary_components',
                'tenant_id' => 'tenants',
            ],
            'kpi_divisions' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'kpi_units' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
            ],
            'kpi_indicators' => [
                'branch_id' => 'branches',
                'kpi_division_id' => 'kpi_divisions',
                'kpi_unit_id' => 'kpi_units',
                'tenant_id' => 'tenants',
            ],
            'kpi_assessments' => [
                'branch_id' => 'branches',
                'employee_id' => 'employees',
                'kpi_indicator_id' => 'kpi_indicators',
                'tenant_id' => 'tenants',
                'verified_by' => 'users',
            ],
            'kpi_feedbacks' => [
                'branch_id' => 'branches',
                'tenant_id' => 'tenants',
                'user_id' => 'users',
            ],
        ],
    ];

    /** @var array<string> */
    private const INDEX_EXEMPT_COLUMNS = ['tenant_id'];

    /** @var array<string> */
    private const INDEX_EXEMPT_KEYS = [
        'model_has_roles.role_id',
        'role_has_permissions.role_id',
    ];

    /** @return array<string, array<string, array<string, string>>> */
    public static function byModule(): array
    {
        return self::MODULES;
    }

    /**
     * Flattened relations with deterministic constraint/index names.
     *
     * @return list<array{table: string, column: string, parent: string, name: string}>
     */
    public static function all(): array
    {
        $relations = [];

        foreach (self::MODULES as $tables) {
            foreach ($tables as $table => $columns) {
                foreach ($columns as $column => $parent) {
                    $relations[] = [
                        'table' => $table,
                        'column' => $column,
                        'parent' => $parent,
                        'name' => "{$table}_{$column}_foreign",
                    ];
                }
            }
        }

        return $relations;
    }

    /**
     * True when the column already has a usable leading index.
     */
    public static function needsIndex(array $relation): bool
    {
        $key = $relation['table'].'.'.$relation['column'];

        return ! in_array($relation['column'], self::INDEX_EXEMPT_COLUMNS, true)
            && ! in_array($key, self::INDEX_EXEMPT_KEYS, true);
    }
}
