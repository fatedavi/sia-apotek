<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use App\Support\ApiResponse;
use App\Support\AuthBranchContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureBranchAccess
{
    /**
     * Validasi header X-Branch-Id dan batasi akses cabang.
     *
     * Mode "required" dipakai endpoint yang memang terikat cabang. Mode
     * "optional" (default) hanya memvalidasi header bila dikirim klien.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $mode = 'optional'): Response
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::error('unauthenticated', 'Unauthenticated.', 401);
        }

        $header = $request->header('X-Branch-Id');

        if ($header === null || $header === '') {
            if ($mode === 'required') {
                return ApiResponse::error('validation_failed', 'X-Branch-Id wajib diisi.', 422, [
                    'errors' => ['X-Branch-Id' => ['Header X-Branch-Id wajib diisi.']],
                ]);
            }

            return $next($request);
        }

        if (! ctype_digit((string) $header) || (int) $header < 1) {
            return ApiResponse::error('not_found', 'Cabang tidak ditemukan di tenant ini.', 404);
        }

        $branchId = (int) $header;

        $branch = Branch::query()
            ->where('tenant_id', $user->tenant_id)
            ->find($branchId);

        // Cabang di tenant lain dan cabang yang tidak boleh diakses user
        // sengaja diberi respons yang sama agar tidak membocorkan keberadaan.
        if ($branch === null || ! AuthBranchContext::canAccess($user, $branchId)) {
            return ApiResponse::error('not_found', 'Cabang tidak ditemukan di tenant ini.', 404);
        }

        $request->attributes->set('branch_id', $branchId);

        return $next($request);
    }
}
