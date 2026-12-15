<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveSettingsRequest;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class SettingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tenantId = $request->user()->tenant_id;
        $filters = $request->validate([
            'branch_id' => ['sometimes', 'integer', Rule::exists('branches', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
        ]);

        $branchId = isset($filters['branch_id']) ? (int) $filters['branch_id'] : null;

        $settings = Setting::query()
            ->where('tenant_id', $tenantId)
            ->when($branchId !== null, fn ($query) => $query->where('branch_id', $branchId), fn ($query) => $query->whereNull('branch_id'))
            ->orderBy('key')
            ->get();

        return ApiResponse::data(SettingResource::collection($settings)->resolve());
    }

    public function save(SaveSettingsRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $saved = DB::transaction(function () use ($validated, $user) {
            $result = [];

            foreach ($validated['settings'] as $item) {
                $branchId = isset($item['branch_id']) ? (int) $item['branch_id'] : null;

                $setting = Setting::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('key', $item['key'])
                    ->when($branchId !== null, fn ($query) => $query->where('branch_id', $branchId), fn ($query) => $query->whereNull('branch_id'))
                    ->firstOrNew();

                $isNew = $setting->exists === false;
                $setting->fill([
                    'tenant_id' => $user->tenant_id,
                    'branch_id' => $branchId,
                    'key' => $item['key'],
                    'value' => array_key_exists('value', $item) ? $item['value'] : null,
                    'created_by' => $isNew ? $user->id : $setting->created_by,
                    'updated_by' => $user->id,
                ]);
                $setting->save();

                $result[] = $setting;
            }

            return $result;
        });

        return ApiResponse::data(SettingResource::collection(collect($saved))->resolve());
    }
}
