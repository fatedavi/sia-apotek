<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateTenantRequest;
use App\Http\Resources\TenantResource;
use App\Models\Tenant;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class TenantController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = Tenant::query()->findOrFail($request->user()->tenant_id);

        return ApiResponse::data((new TenantResource($tenant))->resolve());
    }

    public function update(UpdateTenantRequest $request): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = Tenant::query()->findOrFail($request->user()->tenant_id);

        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $data['updated_by'] = $request->user()->id;

        // Jangan menimpa field yang tidak dikirim (form identitas/pajak dipisah di UI).
        $tenant->fill($data)->save();

        return ApiResponse::data((new TenantResource($tenant->refresh()))->resolve());
    }
}
