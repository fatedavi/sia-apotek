<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductLookupResource;
use App\Http\Resources\ProductUnitLookupResource;
use App\Http\Resources\SupplierResource;
use App\Http\Resources\WarehouseResource;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Lookup read-only untuk mengisi dropdown form faktur pembelian.
 * Semua data di-scope ke tenant user dan cabang dari header X-Branch-Id.
 */
final class PurchasingLookupController extends Controller
{
    /** Daftar supplier aktif (kontrak: GET /suppliers). */
    public function suppliers(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;

        $suppliers = Supplier::query()
            ->where('tenant_id', $tenantId)
            ->when($request->boolean('is_active', true), fn ($q) => $q->where('is_active', true))
            ->when($request->query('supplier_type'), fn ($q, $v) => $q->where('supplier_type', $v))
            ->when($request->query('q'), fn ($q, $v) => $q->where(function ($inner) use ($v) {
                $inner->where('code', 'ilike', "%{$v}%")
                    ->orWhere('name', 'ilike', "%{$v}%");
            }))
            ->latest('id')
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($suppliers, SupplierResource::class);
    }

    /** Daftar gudang cabang aktif (kontrak: GET /warehouses). */
    public function warehouses(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;
        $branchId = (int) $request->attributes->get('branch_id');

        $warehouses = Warehouse::query()
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->when($request->query('q'), fn ($q, $v) => $q->where(function ($inner) use ($v) {
                $inner->where('code', 'ilike', "%{$v}%")
                    ->orWhere('name', 'ilike', "%{$v}%");
            }))
            ->latest('id')
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($warehouses, WarehouseResource::class);
    }

    /**
     * Daftar produk aktif untuk dropdown form stok/opname (kontrak: GET /products).
     * Read-only; CRUD master produk belum diimplementasikan.
     */
    public function products(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;

        $products = Product::query()
            ->where('tenant_id', $tenantId)
            ->when($request->boolean('is_active', true), fn ($q) => $q->where('is_active', true))
            ->when($request->query('q'), fn ($q, $v) => $q->where(function ($inner) use ($v) {
                $inner->where('code', 'ilike', "%{$v}%")
                    ->orWhere('name', 'ilike', "%{$v}%")
                    ->orWhere('generic_name', 'ilike', "%{$v}%");
            }))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($this->perPage($request, 100));

        return ApiResponse::paginated($products, ProductLookupResource::class);
    }

    /**
     * Satuan produk untuk baris faktur (additive, di luar kontrak v1).
     * Menyertakan produk dan pabriknya agar FE bisa menampilkan pabrik
     * tanpa mengirimkannya pada payload purchases.
     */
    public function productUnits(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;

        $units = ProductUnit::query()
            ->with(['product.manufacturer', 'unit'])
            ->where('tenant_id', $tenantId)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->when($request->query('q'), fn ($q, $v) => $q->where(function ($inner) use ($v) {
                $inner->where('barcode', 'ilike', "%{$v}%")
                    ->orWhereHas('product', fn ($p) => $p
                        ->where('code', 'ilike', "%{$v}%")
                        ->orWhere('name', 'ilike', "%{$v}%")
                        ->orWhereHas('manufacturer', fn ($m) => $m->where('name', 'ilike', "%{$v}%")))
                    ->orWhereHas('unit', fn ($u) => $u->where('name', 'ilike', "%{$v}%"));
            }))
            ->orderBy('product_id')
            ->orderBy('id')
            ->paginate($this->perPage($request, 100));

        return ApiResponse::paginated($units, ProductUnitLookupResource::class);
    }

    private function perPage(Request $request, int $default = 15): int
    {
        return min(max($request->integer('per_page', $default), 1), 500);
    }
}
