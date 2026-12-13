<?php

namespace App\Http\Middleware;

use App\Support\SecurityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Usage: ->middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            SecurityLog::warning('Role check failed (possible privilege escalation)', [
                'required' => $roles,
                'actual' => $user?->role,
                'path' => $request->path(),
            ]);

            abort(403);
        }

        return $next($request);
    }
}
