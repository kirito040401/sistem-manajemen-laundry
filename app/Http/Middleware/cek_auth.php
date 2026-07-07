<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Middleware\Authenticate as MiddlewareAuthenticate;
use Symfony\Component\HttpFoundation\Response;

class cek_auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$params): Response
    {
        // ==========================
        // AUTH CHECK
        // ==========================
        if (!Auth::check()) {

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 401);
            }

            abort(401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // ==========================
        // TANPA PARAMETER
        // ==========================
        if (empty($params)) {
            return $next($request);
        }

        $allowedLevels = [];
        $permissions = [];

        // ==========================
        // Pisahkan Level & Permission
        // ==========================
        foreach ($params as $param) {

            if (is_numeric($param)) {
                $allowedLevels[] = (int) $param;
            } else {
                $permissions[] = $param;
            }
        }

        // ==========================
        // LEVEL
        // ==========================
        if (!empty($allowedLevels)) {

            if (in_array((int) $user->level, $allowedLevels)) {
                return $next($request);
            }
        }

        // ==========================
        // PERMISSION
        // ==========================
        if (!empty($permissions)) {

            foreach ($permissions as $permission) {

                if ($user->hasPermission($permission)) {
                    return $next($request);
                }
            }
        }

        // ==========================
        // ACCESS DENIED
        // ==========================
        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Anda tidak memiliki hak akses.'
            ], 403);
        }

        abort(403, 'Anda tidak memiliki hak akses.');
    }
}
