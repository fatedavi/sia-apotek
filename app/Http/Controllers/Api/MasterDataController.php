<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use App\Support\AuthBranchContext;
use App\Support\InUseChecker;
use App\Support\MasterEntity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class MasterDataController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $entity = $this->entity($request);
        $filters = $request->validate(MasterEntity::indexFilters($entity));

        /** @var class-string<Model> $modelClass */
        $modelClass = MasterEntity::modelClass($entity);
        $query = $modelClass::query()->where('tenant_id', $request->user()->tenant_id);

        if ($entity === 'warehouses') {
            $this->scopeWarehouses($request, $query, $filters['branch_id'] ?? null);
        }

        if (isset($filters['regulation_class'])) {
            $query->where('regulation_class', $filters['regulation_class']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['supplier_type'])) {
            $query->where('supplier_type', $filters['supplier_type']);
        }

        if (isset($filters['q']) && $filters['q'] !== '') {
            $q = $filters['q'];
            $search = MasterEntity::searchColumns($entity);
            $query->where(function ($builder) use ($q, $search): void {
                foreach ($search as $column) {
                    $builder->orWhere($column, 'ilike', "%{$q}%");
                }
            });
        }

        $query->orderBy(MasterEntity::orderColumn($entity));

        return ApiResponse::paginated(
            $query->paginate((int) ($filters['per_page'] ?? 20)),
            MasterEntity::resourceClass($entity),
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $entity = $this->entity($request);
        $model = $this->find($request, $entity, $id);
        $resource = MasterEntity::resourceClass($entity);

        return ApiResponse::data((new $resource($model))->resolve());
    }

    public function store(Request $request): JsonResponse
    {
        $entity = $this->entity($request);
        /** @var User $user */
        $user = $request->user();

        $branchId = $request->integer('branch_id') ?: null;
        $data = $request->validate(MasterEntity::rules($entity, false, $user->tenant_id, null, $branchId));

        if ($entity === 'warehouses' && ! AuthBranchContext::canAccess($user, (int) $data['branch_id'])) {
            return ApiResponse::error('forbidden', 'Cabang tidak dapat diakses.', 403);
        }

        $data = array_merge(MasterEntity::defaults($entity), $data, [
            'tenant_id' => $user->tenant_id,
            'created_by' => $user->id,
        ]);

        /** @var class-string<Model> $modelClass */
        $modelClass = MasterEntity::modelClass($entity);
        $model = $modelClass::query()->create($data);
        $resource = MasterEntity::resourceClass($entity);

        return ApiResponse::created((new $resource($model))->resolve());
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $entity = $this->entity($request);
        $model = $this->find($request, $entity, $id);
        /** @var User $user */
        $user = $request->user();

        $branchId = $request->integer('branch_id') ?: ($entity === 'warehouses' ? (int) $model->branch_id : null);
        $data = $request->validate(MasterEntity::rules($entity, true, $user->tenant_id, $id, $branchId));

        if ($entity === 'warehouses' && ! AuthBranchContext::canAccess($user, (int) $data['branch_id'])) {
            return ApiResponse::error('forbidden', 'Cabang tidak dapat diakses.', 403);
        }

        $data['updated_by'] = $user->id;
        $model->fill($data)->save();
        $resource = MasterEntity::resourceClass($entity);

        return ApiResponse::data((new $resource($model->refresh()))->resolve());
    }

    public function destroy(Request $request, int $id): JsonResponse|Response
    {
        $entity = $this->entity($request);
        $model = $this->find($request, $entity, $id);

        if (InUseChecker::isUsed($model->getKey(), MasterEntity::usageReferences($entity))) {
            return ApiResponse::error('in_use', 'Data masih dipakai transaksi lain.', 409);
        }

        /** @var User $user */
        $user = $request->user();
        $model->updated_by = $user->id;
        $model->save();
        $model->delete();

        return ApiResponse::noContent();
    }

    private function entity(Request $request): string
    {
        $entity = $request->route()?->getAction('master_entity');

        if (! is_string($entity)) {
            abort(404);
        }

        return $entity;
    }

    private function find(Request $request, string $entity, int $id): Model
    {
        /** @var class-string<Model> $modelClass */
        $modelClass = MasterEntity::modelClass($entity);
        $query = $modelClass::query()->where('tenant_id', $request->user()->tenant_id);

        if ($entity === 'warehouses') {
            $this->scopeWarehouses($request, $query);
        }

        return $query->findOrFail($id);
    }

    /** @param \Illuminate\Database\Eloquent\Builder<Model> $query */
    private function scopeWarehouses(Request $request, $query, ?int $branchId = null): void
    {
        /** @var User $user */
        $user = $request->user();

        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        if ($user->branch_id !== null) {
            $query->where('branch_id', $user->branch_id);
        }
    }
}
