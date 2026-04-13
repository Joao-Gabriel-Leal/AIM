<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSectorAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sector = $request->route('sector');
        $user = $request->user();

        if ($sector && $user && ! $user->can('view', $sector)) {
            abort(403);
        }

        return $next($request);
    }
}
