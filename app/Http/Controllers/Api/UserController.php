<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

final class UserController extends Controller
{
    private const USER_COLUMNS = [
        'user_id',
        'created_by',
        'updated_by',
        'voided_by',
        'approved_by',
    ];

    private const USAGE_TABLES = [
        'activity_logs',
        'sales',
        'purchases',
        'stock_opnames',
        'prescriptions',
        'supplier_payments',
    ];

    public function index(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;
        $rules = [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
            'branch_id' => ['sometimes', 'integer', Rule::exists('branches', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'role_id' => ['sometimes', 'integer', Rule::exists('roles', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'is_active' => ['sometimes', 'boolean'],
        ];

        if ($this->isBranchScoped($request)) {
            // Manager tidak boleh memakai filter branch_id untuk mengintip
            // user di cabang lain.
            unset($rules['branch_id']);
        }

        $filters = $request->validate($rules);

        if ($this->isBranchScoped($request)) {
            $filters['branch_id'] = $request->user()->branch_id;
        }

        $query = User::query()
            ->where('tenant_id', $tenantId)
            ->when($filters['q'] ?? null, function ($builder, string $q): void {
                $builder->where(function ($inner) use ($q): void {
                    $inner->where('name', 'ilike', "%{$q}%")
                        ->orWhere('email', 'ilike', "%{$q}%");
                });
            })
            ->when(isset($filters['branch_id']), fn ($builder) => $builder->where('branch_id', $filters['branch_id']))
            ->when(isset($filters['role_id']), fn ($builder) => $builder->where('role_id', $filters['role_id']))
            ->when(array_key_exists('is_active', $filters), function ($builder) use ($filters): void {
                $builder->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
            })
            ->orderBy('id');

        return ApiResponse::paginated($query->paginate((int) ($filters['per_page'] ?? 20)), UserResource::class);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $data['tenant_id'] = $request->user()->tenant_id;
        $data['created_by'] = $request->user()->id;
        $data['is_active'] ??= true;

        $user = User::query()->create($data);

        return ApiResponse::created((new UserResource($user))->resolve());
    }

    public function show(Request $request, int $user): JsonResponse
    {
        $model = $this->findUser($request, $user);

        return ApiResponse::data((new UserResource($model))->resolve());
    }

    public function update(UpdateUserRequest $request, int $user): JsonResponse
    {
        /** @var User $model */
        $model = $this->findUser($request, $user);

        /** @var array<string, mixed> $data */
        $data = $request->validated();
        if (($data['password'] ?? null) === '') {
            unset($data['password']);
        }
        $data['updated_by'] = $request->user()->id;
        $data['is_active'] ??= true;

        $model->fill($data)->save();

        return ApiResponse::data((new UserResource($model->refresh()))->resolve());
    }

    public function destroy(Request $request, int $user)
    {
        /** @var User $model */
        $model = $this->findUser($request, $user);

        if ($this->isInUse($model->id)) {
            return ApiResponse::error('in_use', 'User masih dipakai data lain.', 409);
        }

        $model->updated_by = $request->user()->id;
        $model->save();
        $model->delete();

        return ApiResponse::noContent();
    }

    private function findUser(Request $request, int $userId): User
    {
        $query = User::query()
            ->where('tenant_id', $request->user()->tenant_id);

        if ($this->isBranchScoped($request)) {
            $query->where('branch_id', $request->user()->branch_id);
        }

        return $query->findOrFail($userId);
    }

    private function isBranchScoped(Request $request): bool
    {
        return $request->user()->branch_id !== null;
    }

    private function isInUse(int $userId): bool
    {
        foreach (self::USAGE_TABLES as $table) {
            foreach (self::USER_COLUMNS as $column) {
                if (Schema::hasColumn($table, $column) && DB::table($table)->where($column, $userId)->exists()) {
                    return true;
                }
            }
        }

        return false;
    }
}
