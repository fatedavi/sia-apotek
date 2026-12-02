<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Branch model for the `branches` table.
 */
class Branch extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'branches';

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
            'tenant_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'pharmacist_in_charge_id' => 'integer',
            'is_main' => 'boolean',
        ];
    }

    public function pharmacistInCharge(): BelongsTo
    {
        return $this->belongsTo(Pharmacist::class, 'pharmacist_in_charge_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'branch_id');
    }

    public function subscriptionInvoices(): HasMany
    {
        return $this->hasMany(SubscriptionInvoice::class, 'branch_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'branch_id');
    }

    public function userBranches(): HasMany
    {
        return $this->hasMany(UserBranch::class, 'branch_id');
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class, 'branch_id');
    }

    public function roleHasPermissions(): HasMany
    {
        return $this->hasMany(RoleHasPermission::class, 'branch_id');
    }

    public function modelHasRoles(): HasMany
    {
        return $this->hasMany(ModelHasRole::class, 'branch_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'branch_id');
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class, 'branch_id');
    }

    public function documentSequences(): HasMany
    {
        return $this->hasMany(DocumentSequence::class, 'branch_id');
    }

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class, 'branch_id');
    }

    public function fileAttachments(): HasMany
    {
        return $this->hasMany(FileAttachment::class, 'branch_id');
    }

    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'branch_id');
    }

    public function productGroups(): HasMany
    {
        return $this->hasMany(ProductGroup::class, 'branch_id');
    }

    public function manufacturers(): HasMany
    {
        return $this->hasMany(Manufacturer::class, 'branch_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class, 'branch_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'branch_id');
    }

    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'branch_id');
    }

    public function priceLevels(): HasMany
    {
        return $this->hasMany(PriceLevel::class, 'branch_id');
    }

    public function productPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class, 'branch_id');
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class, 'branch_id');
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class, 'branch_id');
    }

    public function supplierProducts(): HasMany
    {
        return $this->hasMany(SupplierProduct::class, 'branch_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'branch_id');
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class, 'branch_id');
    }

    public function pharmacists(): HasMany
    {
        return $this->hasMany(Pharmacist::class, 'branch_id');
    }

    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class, 'branch_id');
    }

    public function storageLocations(): HasMany
    {
        return $this->hasMany(StorageLocation::class, 'branch_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'branch_id');
    }

    public function compoundFormulas(): HasMany
    {
        return $this->hasMany(CompoundFormula::class, 'branch_id');
    }

    public function compoundFormulaItems(): HasMany
    {
        return $this->hasMany(CompoundFormulaItem::class, 'branch_id');
    }

    public function labelTemplates(): HasMany
    {
        return $this->hasMany(LabelTemplate::class, 'branch_id');
    }

    public function diseases(): HasMany
    {
        return $this->hasMany(Disease::class, 'branch_id');
    }

    public function salesChannels(): HasMany
    {
        return $this->hasMany(SalesChannel::class, 'branch_id');
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class, 'branch_id');
    }

    public function stockBatches(): HasMany
    {
        return $this->hasMany(StockBatch::class, 'branch_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'branch_id');
    }

    public function productCosts(): HasMany
    {
        return $this->hasMany(ProductCost::class, 'branch_id');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'branch_id');
    }

    public function stockOpnameItems(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class, 'branch_id');
    }

    public function stockTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'branch_id');
    }

    public function stockTransferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'branch_id');
    }

    public function stockDisposals(): HasMany
    {
        return $this->hasMany(StockDisposal::class, 'branch_id');
    }

    public function stockDisposalItems(): HasMany
    {
        return $this->hasMany(StockDisposalItem::class, 'branch_id');
    }

    public function defectas(): HasMany
    {
        return $this->hasMany(Defecta::class, 'branch_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'branch_id');
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class, 'branch_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'branch_id');
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'branch_id');
    }

    public function purchaseReturns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class, 'branch_id');
    }

    public function purchaseReturnItems(): HasMany
    {
        return $this->hasMany(PurchaseReturnItem::class, 'branch_id');
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'branch_id');
    }

    public function supplierPaymentItems(): HasMany
    {
        return $this->hasMany(SupplierPaymentItem::class, 'branch_id');
    }

    public function consignmentReceipts(): HasMany
    {
        return $this->hasMany(ConsignmentReceipt::class, 'branch_id');
    }

    public function consignmentItems(): HasMany
    {
        return $this->hasMany(ConsignmentItem::class, 'branch_id');
    }

    public function consignmentPayments(): HasMany
    {
        return $this->hasMany(ConsignmentPayment::class, 'branch_id');
    }

    public function consignmentPaymentItems(): HasMany
    {
        return $this->hasMany(ConsignmentPaymentItem::class, 'branch_id');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'branch_id');
    }

    public function shiftSchedules(): HasMany
    {
        return $this->hasMany(ShiftSchedule::class, 'branch_id');
    }

    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'branch_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'branch_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'branch_id');
    }

    public function saleItemBatches(): HasMany
    {
        return $this->hasMany(SaleItemBatch::class, 'branch_id');
    }

    public function salePayments(): HasMany
    {
        return $this->hasMany(SalePayment::class, 'branch_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'branch_id');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'branch_id');
    }

    public function compoundSales(): HasMany
    {
        return $this->hasMany(CompoundSale::class, 'branch_id');
    }

    public function compoundSaleItems(): HasMany
    {
        return $this->hasMany(CompoundSaleItem::class, 'branch_id');
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class, 'branch_id');
    }

    public function saleReturnItems(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class, 'branch_id');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'branch_id');
    }

    public function promotionRules(): HasMany
    {
        return $this->hasMany(PromotionRule::class, 'branch_id');
    }

    public function rejectedRequests(): HasMany
    {
        return $this->hasMany(RejectedRequest::class, 'branch_id');
    }

    public function patientMedicationNotes(): HasMany
    {
        return $this->hasMany(PatientMedicationNote::class, 'branch_id');
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class, 'branch_id');
    }

    public function fiscalPeriods(): HasMany
    {
        return $this->hasMany(FiscalPeriod::class, 'branch_id');
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class, 'branch_id');
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalLine::class, 'branch_id');
    }

    public function accountingMappings(): HasMany
    {
        return $this->hasMany(AccountingMapping::class, 'branch_id');
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class, 'branch_id');
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'branch_id');
    }

    public function receivablePaymentItems(): HasMany
    {
        return $this->hasMany(ReceivablePaymentItem::class, 'branch_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'branch_id');
    }

    public function capitalEntries(): HasMany
    {
        return $this->hasMany(CapitalEntry::class, 'branch_id');
    }

    public function taxRecords(): HasMany
    {
        return $this->hasMany(TaxRecord::class, 'branch_id');
    }

    public function memberLevels(): HasMany
    {
        return $this->hasMany(MemberLevel::class, 'branch_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'branch_id');
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'branch_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'branch_id');
    }

    public function paymentSettlements(): HasMany
    {
        return $this->hasMany(PaymentSettlement::class, 'branch_id');
    }

    public function paymentSettlementItems(): HasMany
    {
        return $this->hasMany(PaymentSettlementItem::class, 'branch_id');
    }

    public function onlineOrders(): HasMany
    {
        return $this->hasMany(OnlineOrder::class, 'branch_id');
    }

    public function onlineOrderItems(): HasMany
    {
        return $this->hasMany(OnlineOrderItem::class, 'branch_id');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'branch_id');
    }

    public function notificationTemplates(): HasMany
    {
        return $this->hasMany(NotificationTemplate::class, 'branch_id');
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class, 'branch_id');
    }

    public function partnerDoctors(): HasMany
    {
        return $this->hasMany(PartnerDoctor::class, 'branch_id');
    }

    public function doctorIncentives(): HasMany
    {
        return $this->hasMany(DoctorIncentive::class, 'branch_id');
    }

    public function doctorIncentivePayments(): HasMany
    {
        return $this->hasMany(DoctorIncentivePayment::class, 'branch_id');
    }

    public function branchRequestsAsBranch(): HasMany
    {
        return $this->hasMany(BranchRequest::class, 'branch_id');
    }

    public function branchRequestsAsRequestingBranch(): HasMany
    {
        return $this->hasMany(BranchRequest::class, 'requesting_branch_id');
    }

    public function branchRequestsAsSupplyingBranch(): HasMany
    {
        return $this->hasMany(BranchRequest::class, 'supplying_branch_id');
    }

    public function branchRequestItems(): HasMany
    {
        return $this->hasMany(BranchRequestItem::class, 'branch_id');
    }

    public function branchDistributionsAsBranch(): HasMany
    {
        return $this->hasMany(BranchDistribution::class, 'branch_id');
    }

    public function branchDistributionsAsFromBranch(): HasMany
    {
        return $this->hasMany(BranchDistribution::class, 'from_branch_id');
    }

    public function branchDistributionsAsToBranch(): HasMany
    {
        return $this->hasMany(BranchDistribution::class, 'to_branch_id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'branch_id');
    }

    public function attendanceSchedules(): HasMany
    {
        return $this->hasMany(AttendanceSchedule::class, 'branch_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'branch_id');
    }

    public function salaryComponents(): HasMany
    {
        return $this->hasMany(SalaryComponent::class, 'branch_id');
    }

    public function salaryMasters(): HasMany
    {
        return $this->hasMany(SalaryMaster::class, 'branch_id');
    }

    public function payrollRuns(): HasMany
    {
        return $this->hasMany(PayrollRun::class, 'branch_id');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'branch_id');
    }

    public function payslipItems(): HasMany
    {
        return $this->hasMany(PayslipItem::class, 'branch_id');
    }

    public function kpiDivisions(): HasMany
    {
        return $this->hasMany(KpiDivision::class, 'branch_id');
    }

    public function kpiUnits(): HasMany
    {
        return $this->hasMany(KpiUnit::class, 'branch_id');
    }

    public function kpiIndicators(): HasMany
    {
        return $this->hasMany(KpiIndicator::class, 'branch_id');
    }

    public function kpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'branch_id');
    }

    public function kpiFeedbacks(): HasMany
    {
        return $this->hasMany(KpiFeedback::class, 'branch_id');
    }
}
