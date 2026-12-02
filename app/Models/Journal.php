<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Journal model for the `journals` table.
 */
class Journal extends Model
{
    use BelongsToTenant;

    protected $table = 'journals';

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
            'branch_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'journal_date' => 'date',
            'fiscal_period_id' => 'integer',
            'ref_id' => 'integer',
            'total_debit_amount' => 'decimal:2',
            'total_credit_amount' => 'decimal:2',
            'reversed_journal_id' => 'integer',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function fiscalPeriod(): BelongsTo
    {
        return $this->belongsTo(FiscalPeriod::class, 'fiscal_period_id');
    }

    public function reversedJournal(): BelongsTo
    {
        return $this->belongsTo(Journal::class, 'reversed_journal_id');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'journal_id');
    }

    public function stockDisposals(): HasMany
    {
        return $this->hasMany(StockDisposal::class, 'journal_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'journal_id');
    }

    public function purchaseReturns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class, 'journal_id');
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'journal_id');
    }

    public function consignmentPayments(): HasMany
    {
        return $this->hasMany(ConsignmentPayment::class, 'journal_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'journal_id');
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class, 'journal_id');
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class, 'reversed_journal_id');
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalLine::class, 'journal_id');
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'journal_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'journal_id');
    }

    public function capitalEntries(): HasMany
    {
        return $this->hasMany(CapitalEntry::class, 'journal_id');
    }

    public function paymentSettlements(): HasMany
    {
        return $this->hasMany(PaymentSettlement::class, 'journal_id');
    }

    public function doctorIncentivePayments(): HasMany
    {
        return $this->hasMany(DoctorIncentivePayment::class, 'journal_id');
    }

    public function payrollRuns(): HasMany
    {
        return $this->hasMany(PayrollRun::class, 'journal_id');
    }
}
