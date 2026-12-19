<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBranchRequest;
use App\Http\Requests\Api\UpdateBranchRequest;
use App\Http\Resources\BranchResource;
use App\Models\Branch;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class BranchController extends Controller
{
    private const USAGE_TABLES = [
        'users',
        'warehouses',
        'stock_batches',
        'stock_opnames',
        'stock_movements',
        'purchases',
        'sales',
        'prescriptions',
    ];

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'q' => ['sometimes', 'string', 'max:255'],
        ]);

        $query = Branch::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->when($this->isBranchScoped($request), fn ($builder) => $builder->where('id', $request->user()->branch_id))
            ->when($filters['q'] ?? null, function ($builder, string $q): void {
                $builder->where(function ($inner) use ($q): void {
                    $inner->where('code', 'ilike', "%{$q}%")
                        ->orWhere('name', 'ilike', "%{$q}%")
                        ->orWhere('license_number', 'ilike', "%{$q}%");
                });
            })
            ->orderBy('id');

        return ApiResponse::paginated($query->paginate((int) ($filters['per_page'] ?? 20)), BranchResource::class);
    }

    public function store(StoreBranchRequest $request): JsonResponse
    {
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $data['tenant_id'] = $request->user()->tenant_id;
        $data['created_by'] = $request->user()->id;
        $data['is_main'] ??= false;

        $branch = Branch::query()->create($data);

        return ApiResponse::created((new BranchResource($branch))->resolve());
    }

    public function show(Request $request, int $branch): JsonResponse
    {
        $model = $this->findBranch($request, $branch);

        return ApiResponse::data((new BranchResource($model))->resolve());
    }

    public function update(UpdateBranchRequest $request, int $branch): JsonResponse
    {
        /** @var Branch $model */
        $model = $this->findBranch($request, $branch);

        /** @var array<string, mixed> $data */
        $data = $request->validated();
        $data['updated_by'] = $request->user()->id;
        $data['is_main'] ??= false;

        $model->fill($data)->save();

        return ApiResponse::data((new BranchResource($model->refresh()))->resolve());
    }

    public function destroy(Request $request, int $branch)
    {
        /** @var Branch $model */
        $model = $this->findBranch($request, $branch);

        if ($this->isInUse($model->id)) {
            return ApiResponse::error('in_use', 'Cabang masih dipakai data lain.', 409);
        }

        $model->updated_by = $request->user()->id;
        $model->save();
        $model->delete();

        return ApiResponse::noContent();
    }

    private function findBranch(Request $request, int $branchId): Branch
    {
        $query = Branch::query()
            ->where('tenant_id', $request->user()->tenant_id);

        if ($this->isBranchScoped($request)) {
            $query->where('id', $request->user()->branch_id);
        }

        return $query->findOrFail($branchId);
    }

    private function isBranchScoped(Request $request): bool
    {
        return $request->user()->branch_id !== null;
    }

    private function isInUse(int $branchId): bool
    {
        foreach (self::USAGE_TABLES as $table) {
            if (Schema::hasColumn($table, 'branch_id') && DB::table($table)->where('branch_id', $branchId)->exists()) {
                return true;
            }
        }

        return false;
    }
}
