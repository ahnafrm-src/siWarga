<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'harus login terlebih dahulu'
            ], 401);
        } else {
            $userRole = $request->user()->role;

            if (!in_array($userRole, $roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'maaf anda tidak memiliki akses'
                ], 403);
            }
        }


        return $next($request);
    }
}
