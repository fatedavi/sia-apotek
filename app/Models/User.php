<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use BelongsToTenant, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tenant_id' => 'integer',
            'branch_id' => 'integer',
            'pharmacist_id' => 'integer',
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(Pharmacist::class, 'pharmacist_id');
    }

    public function userBranches(): HasMany
    {
        return $this->hasMany(UserBranch::class, 'user_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class, 'user_id');
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class, 'changed_by');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'user_id');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'approved_by');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'cashier_id');
    }

    public function shiftSchedules(): HasMany
    {
        return $this->hasMany(ShiftSchedule::class, 'user_id');
    }

    public function cashMovements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'user_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'cashier_id');
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class, 'authorized_by');
    }

    public function rejectedRequests(): HasMany
    {
        return $this->hasMany(RejectedRequest::class, 'user_id');
    }

    public function fiscalPeriods(): HasMany
    {
        return $this->hasMany(FiscalPeriod::class, 'closed_by');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'user_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'verified_by');
    }

    public function kpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'verified_by');
    }

    public function kpiFeedbacks(): HasMany
    {
        return $this->hasMany(KpiFeedback::class, 'user_id');
    }

    /**
     * Use the tenant-aware database notification model for this notifiable.
     */
    public function notifications(): MorphMany
    {
        return $this->morphMany(TenantDatabaseNotification::class, 'notifiable')->latest();
    }

    public function routeNotificationForDatabase($notification = null): MorphMany
    {
        return $this->notifications();
    }
}
