<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tenant model for the `tenants` table.
 */
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'tenants';

    /** @var list<string> */
    protected $guarded = [
        'id',
        'tenant_id',
        'branch_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'is_pkp' => 'boolean',
            'vat_rate_pct' => 'decimal:4',
            'settings' => 'array',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'tenant_id');
    }

    public function subscriptionInvoices(): HasMany
    {
        return $this->hasMany(SubscriptionInvoice::class, 'tenant_id');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class, 'tenant_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function userBranches(): HasMany
    {
        return $this->hasMany(UserBranch::class, 'tenant_id');
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class, 'tenant_id');
    }

    public function roleHasPermissions(): HasMany
    {
        return $this->hasMany(RoleHasPermission::class, 'tenant_id');
    }

    public function modelHasRoles(): HasMany
    {
        return $this->hasMany(ModelHasRole::class, 'tenant_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'tenant_id');
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class, 'tenant_id');
    }

    public function documentSequences(): HasMany
    {
        return $this->hasMany(DocumentSequence::class, 'tenant_id');
    }

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class, 'tenant_id');
    }

    public function fileAttachments(): HasMany
    {
        return $this->hasMany(FileAttachment::class, 'tenant_id');
    }

    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'tenant_id');
    }

    public function productGroups(): HasMany
    {
        return $this->hasMany(ProductGroup::class, 'tenant_id');
    }

    public function manufacturers(): HasMany
    {
        return $this->hasMany(Manufacturer::class, 'tenant_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class, 'tenant_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'tenant_id');
    }

    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'tenant_id');
    }

    public function priceLevels(): HasMany
    {
        return $this->hasMany(PriceLevel::class, 'tenant_id');
    }

    public function productPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class, 'tenant_id');
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class, 'tenant_id');
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class, 'tenant_id');
    }

    public function supplierProducts(): HasMany
    {
        return $this->hasMany(SupplierProduct::class, 'tenant_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'tenant_id');
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class, 'tenant_id');
    }

    public function pharmacists(): HasMany
    {
        return $this->hasMany(Pharmacist::class, 'tenant_id');
    }

    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class, 'tenant_id');
    }

    public function storageLocations(): HasMany
    {
        return $this->hasMany(StorageLocation::class, 'tenant_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'tenant_id');
    }

    public function compoundFormulas(): HasMany
    {
        return $this->hasMany(CompoundFormula::class, 'tenant_id');
    }

    public function compoundFormulaItems(): HasMany
    {
        return $this->hasMany(CompoundFormulaItem::class, 'tenant_id');
    }

    public function labelTemplates(): HasMany
    {
        return $this->hasMany(LabelTemplate::class, 'tenant_id');
    }

    public function diseases(): HasMany
    {
        return $this->hasMany(Disease::class, 'tenant_id');
    }

    public function salesChannels(): HasMany
    {
        return $this->hasMany(SalesChannel::class, 'tenant_id');
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class, 'tenant_id');
    }

    public function stockBatches(): HasMany
    {
        return $this->hasMany(StockBatch::class, 'tenant_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'tenant_id');
    }

    public function productCosts(): HasMany
    {
        return $this->hasMany(ProductCost::class, 'tenant_id');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'tenant_id');
    }

    public function stockOpnameItems(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class, 'tenant_id');
    }

    public function stockTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'tenant_id');
    }

    public function stockTransferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'tenant_id');
    }

    public function stockDisposals(): HasMany
    {
        return $this->hasMany(StockDisposal::class, 'tenant_id');
    }

    public function stockDisposalItems(): HasMany
    {
        return $this->hasMany(StockDisposalItem::class, 'tenant_id');
    }

    public function defectas(): HasMany
    {
        return $this->hasMany(Defecta::class, 'tenant_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'tenant_id');
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class, 'tenant_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'tenant_id');
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'tenant_id');
    }

    public function purchaseReturns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class, 'tenant_id');
    }

    public function purchaseReturnItems(): HasMany
    {
        return $this->hasMany(PurchaseReturnItem::class, 'tenant_id');
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'tenant_id');
    }

    public function supplierPaymentItems(): HasMany
    {
        return $this->hasMany(SupplierPaymentItem::class, 'tenant_id');
    }

    public function consignmentReceipts(): HasMany
    {
        return $this->hasMany(ConsignmentReceipt::class, 'tenant_id');
    }

    public function consignmentItems(): HasMany
    {
        return $this->hasMany(ConsignmentItem::class, 'tenant_id');
    }

    public function consignmentPayments(): HasMany
    {
        return $this->hasMany(ConsignmentPayment::class, 'tenant_id');
    }

    public function consignmentPaymentItems(): HasMany
    {
        return $this->hasMany(ConsignmentPaymentItem::class, 'tenant_id');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'tenant_id');
    }

    public function shiftSchedules(): HasMany
    {
        return $this->hasMany(ShiftSchedule::class, 'tenant_id');
    }

    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'tenant_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'tenant_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'tenant_id');
    }

    public function saleItemBatches(): HasMany
    {
        return $this->hasMany(SaleItemBatch::class, 'tenant_id');
    }

    public function salePayments(): HasMany
    {
        return $this->hasMany(SalePayment::class, 'tenant_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'tenant_id');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'tenant_id');
    }

    public function compoundSales(): HasMany
    {
        return $this->hasMany(CompoundSale::class, 'tenant_id');
    }

    public function compoundSaleItems(): HasMany
    {
        return $this->hasMany(CompoundSaleItem::class, 'tenant_id');
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class, 'tenant_id');
    }

    public function saleReturnItems(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class, 'tenant_id');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'tenant_id');
    }

    public function promotionRules(): HasMany
    {
        return $this->hasMany(PromotionRule::class, 'tenant_id');
    }

    public function rejectedRequests(): HasMany
    {
        return $this->hasMany(RejectedRequest::class, 'tenant_id');
    }

    public function patientMedicationNotes(): HasMany
    {
        return $this->hasMany(PatientMedicationNote::class, 'tenant_id');
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class, 'tenant_id');
    }

    public function fiscalPeriods(): HasMany
    {
        return $this->hasMany(FiscalPeriod::class, 'tenant_id');
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class, 'tenant_id');
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalLine::class, 'tenant_id');
    }

    public function accountingMappings(): HasMany
    {
        return $this->hasMany(AccountingMapping::class, 'tenant_id');
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class, 'tenant_id');
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'tenant_id');
    }

    public function receivablePaymentItems(): HasMany
    {
        return $this->hasMany(ReceivablePaymentItem::class, 'tenant_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'tenant_id');
    }

    public function capitalEntries(): HasMany
    {
        return $this->hasMany(CapitalEntry::class, 'tenant_id');
    }

    public function taxRecords(): HasMany
    {
        return $this->hasMany(TaxRecord::class, 'tenant_id');
    }

    public function memberLevels(): HasMany
    {
        return $this->hasMany(MemberLevel::class, 'tenant_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'tenant_id');
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'tenant_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'tenant_id');
    }

    public function paymentSettlements(): HasMany
    {
        return $this->hasMany(PaymentSettlement::class, 'tenant_id');
    }

    public function paymentSettlementItems(): HasMany
    {
        return $this->hasMany(PaymentSettlementItem::class, 'tenant_id');
    }

    public function onlineOrders(): HasMany
    {
        return $this->hasMany(OnlineOrder::class, 'tenant_id');
    }

    public function onlineOrderItems(): HasMany
    {
        return $this->hasMany(OnlineOrderItem::class, 'tenant_id');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'tenant_id');
    }

    public function notificationTemplates(): HasMany
    {
        return $this->hasMany(NotificationTemplate::class, 'tenant_id');
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class, 'tenant_id');
    }

    public function partnerDoctors(): HasMany
    {
        return $this->hasMany(PartnerDoctor::class, 'tenant_id');
    }

    public function doctorIncentives(): HasMany
    {
        return $this->hasMany(DoctorIncentive::class, 'tenant_id');
    }

    public function doctorIncentivePayments(): HasMany
    {
        return $this->hasMany(DoctorIncentivePayment::class, 'tenant_id');
    }

    public function branchRequests(): HasMany
    {
        return $this->hasMany(BranchRequest::class, 'tenant_id');
    }

    public function branchRequestItems(): HasMany
    {
        return $this->hasMany(BranchRequestItem::class, 'tenant_id');
    }

    public function branchDistributions(): HasMany
    {
        return $this->hasMany(BranchDistribution::class, 'tenant_id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'tenant_id');
    }

    public function attendanceSchedules(): HasMany
    {
        return $this->hasMany(AttendanceSchedule::class, 'tenant_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'tenant_id');
    }

    public function salaryComponents(): HasMany
    {
        return $this->hasMany(SalaryComponent::class, 'tenant_id');
    }

    public function salaryMasters(): HasMany
    {
        return $this->hasMany(SalaryMaster::class, 'tenant_id');
    }

    public function payrollRuns(): HasMany
    {
        return $this->hasMany(PayrollRun::class, 'tenant_id');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'tenant_id');
    }

    public function payslipItems(): HasMany
    {
        return $this->hasMany(PayslipItem::class, 'tenant_id');
    }

    public function kpiDivisions(): HasMany
    {
        return $this->hasMany(KpiDivision::class, 'tenant_id');
    }

    public function kpiUnits(): HasMany
    {
        return $this->hasMany(KpiUnit::class, 'tenant_id');
    }

    public function kpiIndicators(): HasMany
    {
        return $this->hasMany(KpiIndicator::class, 'tenant_id');
    }

    public function kpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'tenant_id');
    }

    public function kpiFeedbacks(): HasMany
    {
        return $this->hasMany(KpiFeedback::class, 'tenant_id');
    }
}
