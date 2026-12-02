<?php

namespace App\Support;

/**
 * CHECK constraints from the SIA Apotek schema PDF.
 *
 * The PDF documents the valid values for enum-like varchar columns as
 * comments (for example `status "draft|posted|void"`). Keeping them here
 * makes the migration declarative and gives tests a single source of truth.
 */
final class SiaChecks
{
    /**
     * Enum-like columns and the values documented in the schema PDF.
     *
     * @var array<string, array<string, list<string>>>
     */
    private const ENUMS = [
        'tenants' => [
            'status' => ['trial', 'active', 'suspended', 'closed'],
        ],
        'plans' => [
            'billing_cycle' => ['monthly', 'yearly'],
        ],
        'subscriptions' => [
            'status' => ['active', 'expired', 'suspended', 'canceled'],
        ],
        'subscription_invoices' => [
            'status' => ['unpaid', 'paid', 'void'],
        ],
        'products' => [
            'product_type' => ['drug', 'medical_device', 'supplement', 'cosmetic', 'other'],
        ],
        'product_groups' => [
            'regulation_class' => ['free', 'limited_free', 'hard', 'narcotic', 'psychotropic', 'precursor', 'oot'],
        ],
        'price_levels' => [
            'code' => ['general', 'member', 'prescription', 'institution'],
        ],
        'suppliers' => [
            'supplier_type' => ['pbf', 'distributor', 'other'],
        ],
        'customers' => [
            'customer_type' => ['general', 'member', 'institution'],
        ],
        'warehouses' => [
            'warehouse_type' => ['sales', 'storage', 'quarantine', 'expired', 'consignment'],
        ],
        'compound_formulas' => [
            'dosage_form' => ['powder', 'capsule', 'ointment', 'syrup', 'other'],
        ],
        'services' => [
            'service_type' => ['compounding_fee', 'packaging_fee', 'consultation', 'delivery', 'other'],
        ],
        'sales_channels' => [
            'channel_type' => ['offline', 'online'],
        ],
        'payment_methods' => [
            'code' => ['cash', 'debit', 'qris', 'transfer', 'credit'],
            'method_type' => ['cash', 'bank', 'digital', 'credit'],
        ],
        'stock_batches' => [
            'source_type' => ['purchase', 'opening', 'transfer', 'consignment', 'sale_return'],
            'status' => ['available', 'quarantine', 'expired', 'disposed'],
        ],
        'stock_movements' => [
            'movement_type' => [
                'opening',
                'purchase_in',
                'sale_out',
                'sale_return_in',
                'purchase_return_out',
                'transfer_out',
                'transfer_in',
                'opname_adjust',
                'disposal_out',
                'compounding_out',
                'consignment_in',
                'consignment_return_out',
                'correction',
            ],
        ],
        'stock_opnames' => [
            'opname_type' => ['full', 'partial', 'cycle'],
            'status' => ['draft', 'counting', 'review', 'approved', 'canceled'],
        ],
        'stock_transfers' => [
            'status' => ['draft', 'sent', 'received', 'canceled'],
        ],
        'stock_disposals' => [
            'reason' => ['expired', 'damaged', 'recall', 'other'],
            'status' => ['draft', 'approved', 'executed'],
        ],
        'defectas' => [
            'source' => ['auto_min_stock', 'manual', 'rejected_request'],
            'status' => ['open', 'ordered', 'canceled'],
        ],
        'purchase_orders' => [
            'order_type' => ['regular', 'narcotic', 'psychotropic', 'precursor', 'oot'],
            'status' => ['draft', 'sent', 'partial', 'received', 'canceled'],
        ],
        'purchases' => [
            'status' => ['pending', 'verified', 'posted', 'void'],
            'payment_status' => ['unpaid', 'partial', 'paid'],
        ],
        'purchase_returns' => [
            'status' => ['draft', 'posted', 'void'],
            'settlement_type' => ['offset_payable', 'refund_cash', 'credit_note'],
        ],
        'supplier_payments' => [
            'status' => ['posted', 'void'],
        ],
        'consignment_receipts' => [
            'status' => ['open', 'partial_settled', 'settled', 'returned'],
        ],
        'shifts' => [
            'status' => ['open', 'closed'],
        ],
        'cash_movements' => [
            'movement_type' => ['cash_in', 'cash_out'],
        ],
        'sales' => [
            'sale_type' => ['retail', 'prescription', 'online', 'institution'],
            'status' => ['draft', 'posted', 'void'],
            'payment_status' => ['paid', 'partial', 'unpaid'],
        ],
        'sale_items' => [
            'item_type' => ['product', 'compound', 'service'],
        ],
        'sale_payments' => [
            'status' => ['paid', 'pending', 'failed', 'refunded'],
        ],
        'prescriptions' => [
            'source' => ['paper', 'electronic', 'online_doctor'],
            'status' => ['open', 'dispensed', 'partial', 'closed', 'canceled'],
        ],
        'sale_returns' => [
            'status' => ['draft', 'posted', 'void'],
        ],
        'sale_return_items' => [
            'restock_action' => ['restock', 'quarantine', 'dispose'],
        ],
        'promotions' => [
            'promo_type' => ['percent_discount', 'amount_discount', 'special_price', 'bundle', 'buy_x_get_y', 'pwp'],
        ],
        'promotion_rules' => [
            'benefit_type' => ['percent', 'amount', 'special_price', 'free_item'],
        ],
        'rejected_requests' => [
            'reason' => ['out_of_stock', 'not_carried', 'price', 'other'],
        ],
        'accounts' => [
            'account_type' => ['asset', 'liability', 'equity', 'revenue', 'cogs', 'expense'],
            'normal_balance' => ['debit', 'credit'],
        ],
        'accounting_mappings' => [
            'event_code' => [
                'sale_cash',
                'sale_credit',
                'sale_cogs',
                'sale_return',
                'purchase_credit',
                'purchase_cash',
                'purchase_return',
                'supplier_payment',
                'receivable_payment',
                'opname_loss',
                'opname_gain',
                'disposal',
                'cash_difference',
                'payroll',
            ],
            'role_code' => ['cash', 'receivable', 'revenue', 'vat_out', 'vat_in', 'inventory', 'cogs', 'payable', 'expense'],
        ],
        'fiscal_periods' => [
            'status' => ['open', 'closed'],
        ],
        'journals' => [
            'source_type' => [
                'sale',
                'sale_return',
                'purchase',
                'purchase_return',
                'supplier_payment',
                'receivable_payment',
                'stock_opname',
                'disposal',
                'cash_movement',
                'expense',
                'capital',
                'payroll',
                'manual',
                'opening',
            ],
            'status' => ['posted', 'reversed'],
        ],
        'receivables' => [
            'source_type' => ['sale', 'institution_billing', 'branch_distribution'],
            'status' => ['open', 'partial', 'paid', 'void'],
        ],
        'receivable_payments' => [
            'status' => ['posted', 'void'],
        ],
        'capital_entries' => [
            'entry_type' => ['capital_in', 'owner_withdrawal'],
        ],
        'tax_records' => [
            'tax_type' => ['vat_in', 'vat_out'],
        ],
        'members' => [
            'status' => ['active', 'expired', 'blocked'],
        ],
        'point_transactions' => [
            'transaction_type' => ['earn', 'redeem', 'adjust', 'expire'],
        ],
        'payment_transactions' => [
            'status' => ['pending', 'paid', 'failed', 'expired', 'refunded'],
        ],
        'payment_settlements' => [
            'status' => ['pending', 'matched', 'mismatch'],
        ],
        'online_orders' => [
            'status' => ['new', 'accepted', 'processing', 'ready', 'shipped', 'completed', 'canceled'],
            'payment_status' => ['unpaid', 'paid', 'refunded'],
        ],
        'shipments' => [
            'status' => ['pending', 'shipped', 'delivered', 'failed'],
        ],
        'notification_templates' => [
            'code' => ['refill_reminder', 'birthday', 'promo', 'order_status'],
        ],
        'notification_logs' => [
            'status' => ['queued', 'sent', 'delivered', 'failed'],
        ],
        'partner_doctors' => [
            'incentive_type' => ['percent', 'fixed'],
            'status' => ['active', 'inactive'],
        ],
        'doctor_incentives' => [
            'status' => ['accrued', 'paid', 'void'],
        ],
        'branch_requests' => [
            'status' => ['draft', 'submitted', 'approved', 'shipped', 'received', 'canceled'],
        ],
        'branch_distributions' => [
            'status' => ['draft', 'posted', 'void'],
        ],
        'employees' => [
            'status' => ['active', 'resigned'],
        ],
        'attendances' => [
            'attendance_status' => ['present', 'late', 'absent', 'leave', 'sick'],
            'verification_status' => ['pending', 'verified', 'rejected'],
        ],
        'salary_components' => [
            'component_type' => ['earning', 'deduction'],
        ],
        'payroll_runs' => [
            'status' => ['draft', 'approved', 'paid'],
        ],
        'kpi_indicators' => [
            'period_type' => ['monthly', 'quarterly', 'yearly'],
        ],
        'kpi_assessments' => [
            'status' => ['draft', 'submitted', 'verified'],
        ],
        'kpi_feedbacks' => [
            'category' => ['story', 'suggestion', 'complaint'],
            'status' => ['new', 'read', 'resolved'],
        ],
    ];

    /**
     * Numeric columns that must never go below zero.
     *
     * @var list<array{table: string, column: string}>
     */
    private const NON_NEGATIVE = [
        ['table' => 'stock_batches', 'column' => 'qty_on_hand'],
        ['table' => 'stock_movements', 'column' => 'balance_after'],
    ];

    /**
     * Flattened constraint definitions ready for a migration.
     *
     * @return list<array{table: string, column: string, name: string, expression: string}>
     */
    public static function all(): array
    {
        $constraints = [];

        foreach (self::ENUMS as $table => $columns) {
            foreach ($columns as $column => $values) {
                $quoted = array_map(
                    static fn (string $value): string => "'".str_replace("'", "''", $value)."'",
                    $values,
                );

                $constraints[] = [
                    'table' => $table,
                    'column' => $column,
                    'name' => "{$table}_{$column}_check",
                    'expression' => '"'.$column.'" IN ('.implode(', ', $quoted).')',
                ];
            }
        }

        foreach (self::NON_NEGATIVE as $item) {
            $constraints[] = [
                'table' => $item['table'],
                'column' => $item['column'],
                'name' => "{$item['table']}_{$item['column']}_check",
                'expression' => '"'.$item['column'].'" >= 0',
            ];
        }

        return $constraints;
    }
}
