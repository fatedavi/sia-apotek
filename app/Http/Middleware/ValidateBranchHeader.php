<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ValidateBranchHeader
{
    /**
     * Validate X-Branch-Id when the client sends it. The endpoint that is
     * actually bound to a branch should require the header explicitly.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $branchId = $request->header('X-Branch-Id');

        if ($branchId !== null && $request->user() !== null) {
            $exists = Branch::query()
                ->where('tenant_id', $request->user()->tenant_id)
                ->whereKey($branchId)
                ->exists();

            if (! $exists) {
                return response()->json([
                    'message' => 'Branch not found in this tenant.',
                    'code' => 'not_found',
                ], 404);
            }
        }

        return $next($request);
    }
}
