<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ActivityLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'user_id' => ['sometimes', 'integer'],
            'event' => ['sometimes', 'string', 'max:255'],
            'subject_type' => ['sometimes', 'string', 'max:255'],
            'subject_id' => ['sometimes', 'integer'],
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'date_format:Y-m-d'],
        ]);

        $query = ActivityLog::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->when(isset($filters['user_id']), fn ($builder) => $builder->where('user_id', $filters['user_id']))
            ->when($filters['event'] ?? null, fn ($builder, string $value) => $builder->where('event', $value))
            ->when($filters['subject_type'] ?? null, fn ($builder, string $value) => $builder->where('subject_type', $value))
            ->when(isset($filters['subject_id']), fn ($builder) => $builder->where('subject_id', $filters['subject_id']))
            ->when($filters['from'] ?? null, fn ($builder, string $value) => $builder->where('logged_at', '>=', $value.' 00:00:00'))
            ->when($filters['to'] ?? null, fn ($builder, string $value) => $builder->where('logged_at', '<=', $value.' 23:59:59'))
            ->orderByDesc('logged_at');

        return ApiResponse::paginated($query->paginate((int) ($filters['per_page'] ?? 20)), ActivityLogResource::class);
    }
}
