<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * PaymentMethod model for the `payment_methods` table.
 */
class PaymentMethod extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'payment_methods';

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
            'account_id' => 'integer',
            'fee_pct' => 'decimal:4',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'payment_method_id');
    }

    public function consignmentPayments(): HasMany
    {
        return $this->hasMany(ConsignmentPayment::class, 'payment_method_id');
    }

    public function salePayments(): HasMany
    {
        return $this->hasMany(SalePayment::class, 'payment_method_id');
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class, 'refund_method_id');
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'payment_method_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'payment_method_id');
    }

    public function capitalEntries(): HasMany
    {
        return $this->hasMany(CapitalEntry::class, 'payment_method_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'payment_method_id');
    }

    public function doctorIncentivePayments(): HasMany
    {
        return $this->hasMany(DoctorIncentivePayment::class, 'payment_method_id');
    }
}
