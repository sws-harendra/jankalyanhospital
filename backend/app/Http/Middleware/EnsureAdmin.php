<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            if ($request->expectsJson()) {
                abort(403, 'Unauthorized administrator access.');
            }

            auth()->logout();
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Please sign in with an active administrator account.']);
        }

        return $next($request);
    }
}
