<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        $allowedRoles = [];
        $route = $request->route();

        if ($route) {
            foreach ($route->middleware() as $middleware) {
                if (str_starts_with($middleware, 'role:')) {
                    $allowedRoles = array_map('trim', explode(',', substr($middleware, 5)));
                    break;
                }
            }
        }

        if (empty($allowedRoles) || ! in_array($user->role, $allowedRoles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
