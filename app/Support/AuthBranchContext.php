<?php

namespace App\Support;

use App\Models\Branch;
use App\Models\User;

final class AuthBranchContext
{
    /**
     * Cabang default untuk ditampilkan di /auth/me.
     *
     * User yang terikat cabang memakai cabangnya sendiri. User tanpa cabang
     * (owner/admin tenant) memakai cabang utama, lalu cabang pertama jika
     * cabang utama belum ditentukan.
     */
    public static function defaultBranch(User $user): ?Branch
    {
        if ($user->branch_id !== null) {
            return $user->relationLoaded('branch')
                ? $user->branch
                : Branch::query()->find($user->branch_id);
        }

        if ($user->tenant_id === null) {
            return null;
        }

        return Branch::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('is_main', true)
            ->first()
            ?? Branch::query()
                ->where('tenant_id', $user->tenant_id)
                ->orderBy('id')
                ->first();
    }

    /** Apakah user boleh memakai cabang tertentu? */
    public static function canAccess(User $user, int $branchId): bool
    {
        if ($user->tenant_id === null) {
            return false;
        }

        if ($user->branch_id !== null) {
            return (int) $user->branch_id === $branchId;
        }

        return Branch::query()
            ->where('tenant_id', $user->tenant_id)
            ->whereKey($branchId)
            ->exists();
    }
}
