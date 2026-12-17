<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth()->user();

        if (!$user || !$user->role) {
            abort(403, __('Unauthorized access.'));
        }

        if (!in_array($user->role->code, $roles)) {
            abort(403, __('You do not have permission to access this page.'));
        }

        return $next($request);
    }
}
