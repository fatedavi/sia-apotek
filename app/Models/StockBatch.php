<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * StockBatch model for the `stock_batches` table.
 */
class StockBatch extends Model
{
    use BelongsToTenant;

    protected $table = 'stock_batches';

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
            'warehouse_id' => 'integer',
            'storage_location_id' => 'integer',
            'product_id' => 'integer',
            'expiry_date' => 'date',
            'qty_on_hand' => 'decimal:4',
            'cost_per_base' => 'decimal:4',
            'supplier_id' => 'integer',
            'source_id' => 'integer',
            'is_consignment' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function storageLocation(): BelongsTo
    {
        return $this->belongsTo(StorageLocation::class, 'storage_location_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'stock_batch_id');
    }

    public function stockOpnameItems(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class, 'stock_batch_id');
    }

    public function stockTransferItemsAsFromStockBatch(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'from_stock_batch_id');
    }

    public function stockTransferItemsAsToStockBatch(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'to_stock_batch_id');
    }

    public function stockDisposalItems(): HasMany
    {
        return $this->hasMany(StockDisposalItem::class, 'stock_batch_id');
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'stock_batch_id');
    }

    public function purchaseReturnItems(): HasMany
    {
        return $this->hasMany(PurchaseReturnItem::class, 'stock_batch_id');
    }

    public function consignmentItems(): HasMany
    {
        return $this->hasMany(ConsignmentItem::class, 'stock_batch_id');
    }

    public function saleItemBatches(): HasMany
    {
        return $this->hasMany(SaleItemBatch::class, 'stock_batch_id');
    }

    public function compoundSaleItems(): HasMany
    {
        return $this->hasMany(CompoundSaleItem::class, 'stock_batch_id');
    }

    public function saleReturnItems(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class, 'stock_batch_id');
    }
}
