<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Publik. Rate limit login dihitung per IP + email di AuthController supaya
// respons 429 memakai kode error kontrak (too_many_requests).
Route::post('/auth/login', [AuthController::class, 'login'])->name('api.auth.login');

Route::middleware(['auth:sanctum', 'active', 'branch'])->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/auth/me', [AuthController::class, 'me'])->name('api.auth.me');

    Route::get('/tenant', [TenantController::class, 'show'])
        ->middleware('permission:tenant.view')->name('api.tenant.show');
    Route::put('/tenant', [TenantController::class, 'update'])
        ->middleware('permission:tenant.update')->name('api.tenant.update');

    Route::get('/branches', [BranchController::class, 'index'])
        ->middleware('permission:branches.view')->name('api.branches.index');
    Route::post('/branches', [BranchController::class, 'store'])
        ->middleware('permission:branches.create')->name('api.branches.store');
    Route::get('/branches/{branch}', [BranchController::class, 'show'])
        ->middleware('permission:branches.view')->name('api.branches.show');
    Route::put('/branches/{branch}', [BranchController::class, 'update'])
        ->middleware('permission:branches.update')->name('api.branches.update');
    Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])
        ->middleware('permission:branches.delete')->name('api.branches.destroy');

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:users.view')->name('api.users.index');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:users.create')->name('api.users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])
        ->middleware('permission:users.view')->name('api.users.show');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('permission:users.update')->name('api.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:users.delete')->name('api.users.destroy');

    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:roles.view')->name('api.roles.index');
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:roles.create')->name('api.roles.store');
    Route::get('/roles/{role}', [RoleController::class, 'show'])
        ->middleware('permission:roles.view')->name('api.roles.show');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:roles.update')->name('api.roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:roles.delete')->name('api.roles.destroy');

    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('permission:roles.view')->name('api.permissions.index');

    Route::get('/settings', [SettingController::class, 'index'])
        ->middleware('permission:settings.view')->name('api.settings.index');
    Route::put('/settings', [SettingController::class, 'save'])
        ->middleware('permission:settings.update')->name('api.settings.save');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('permission:activity_logs.view')->name('api.activity-logs.index');

    // Master Data: 10 entitas dengan pola CRUD yang sama (kontrak api_contract_v1.md).
    $masterEntities = [
        'product-categories' => 'product_categories',
        'product-groups' => 'product_groups',
        'units' => 'units',
        'price-levels' => 'price_levels',
        'payment-methods' => 'payment_methods',
        'suppliers' => 'suppliers',
        'customers' => 'customers',
        'doctors' => 'doctors',
        'pharmacists' => 'pharmacists',
        'warehouses' => 'warehouses',
    ];

    foreach ($masterEntities as $slug => $permission) {
        Route::get('/'.$slug, ['uses' => MasterDataController::class.'@index', 'master_entity' => $slug])
            ->middleware('permission:'.$permission.'.view')->name('api.'.$slug.'.index');
        Route::post('/'.$slug, ['uses' => MasterDataController::class.'@store', 'master_entity' => $slug])
            ->middleware('permission:'.$permission.'.create')->name('api.'.$slug.'.store');
        Route::get('/'.$slug.'/{id}', ['uses' => MasterDataController::class.'@show', 'master_entity' => $slug])
            ->whereNumber('id')->middleware('permission:'.$permission.'.view')->name('api.'.$slug.'.show');
        Route::put('/'.$slug.'/{id}', ['uses' => MasterDataController::class.'@update', 'master_entity' => $slug])
            ->whereNumber('id')->middleware('permission:'.$permission.'.update')->name('api.'.$slug.'.update');
        Route::delete('/'.$slug.'/{id}', ['uses' => MasterDataController::class.'@destroy', 'master_entity' => $slug])
            ->whereNumber('id')->middleware('permission:'.$permission.'.delete')->name('api.'.$slug.'.destroy');
    }

    // Produk dan Harga: /products/lookup wajib sebelum /products/{product}.
    Route::get('/products/lookup', [ProductController::class, 'lookup'])
        ->middleware(['branch:required', 'permission:sales.create'])->name('api.products.lookup');
    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('permission:products.view')->name('api.products.index');
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('permission:products.create')->name('api.products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->whereNumber('product')->middleware('permission:products.view')->name('api.products.show');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->whereNumber('product')->middleware('permission:products.update')->name('api.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->whereNumber('product')->middleware('permission:products.delete')->name('api.products.destroy');
    Route::put('/product-units/{productUnit}/prices', [ProductController::class, 'setPrices'])
        ->whereNumber('productUnit')->middleware('permission:product_prices.update')->name('api.product-units.prices');
});
