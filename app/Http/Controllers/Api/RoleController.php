<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRoleRequest;
use App\Http\Requests\Api\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class RoleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
        ]);

        $query = Role::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->with('permissions')
            ->when($filters['q'] ?? null, fn ($builder, string $q) => $builder->where('name', 'ilike', "%{$q}%"))
            ->orderBy('id');

        return ApiResponse::paginated($query->paginate((int) ($filters['per_page'] ?? 20)), RoleResource::class);
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $permissionIds = $data['permission_ids'] ?? [];
        unset($data['permission_ids']);

        $data['tenant_id'] = $request->user()->tenant_id;
        $data['created_by'] = $request->user()->id;

        $role = Role::query()->create($data);
        $role->permissions()->sync($permissionIds);

        return ApiResponse::created((new RoleResource($role->load('permissions')))->resolve());
    }

    public function show(Request $request, int $role): JsonResponse
    {
        $model = $this->findRole($request, $role)->load('permissions');

        return ApiResponse::data((new RoleResource($model))->resolve());
    }

    public function update(UpdateRoleRequest $request, int $role): JsonResponse
    {
        /** @var Role $model */
        $model = $this->findRole($request, $role);

        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $permissionIds = $data['permission_ids'] ?? [];
        unset($data['permission_ids']);

        $data['updated_by'] = $request->user()->id;

        $model->fill($data)->save();
        $model->permissions()->sync($permissionIds);

        return ApiResponse::data((new RoleResource($model->load('permissions')))->resolve());
    }

    public function destroy(Request $request, int $role)
    {
        /** @var Role $model */
        $model = $this->findRole($request, $role);

        $inUse = $model->is_system || User::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->where('role_id', $model->id)
            ->exists();

        if ($inUse) {
            return ApiResponse::error('in_use', 'Role masih dipakai user atau merupakan role sistem.', 409);
        }

        $model->updated_by = $request->user()->id;
        $model->save();
        $model->delete();

        return ApiResponse::noContent();
    }

    private function findRole(Request $request, int $roleId): Role
    {
        return Role::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->findOrFail($roleId);
    }
}
