<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OfficerPositionMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$positions
    ): Response {
        /*
        |--------------------------------------------------------------------------
        | Check Authentication
        |--------------------------------------------------------------------------
        */

        if (! auth()->check()) {

            return redirect()->route('login');

        }

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Administrator Bypass
        |--------------------------------------------------------------------------
        |
        | Administrators have access to all officer-position protected routes.
        |
        */

        if ($user->role === 'admin') {

            return $next($request);

        }

        /*
        |--------------------------------------------------------------------------
        | Officer Check
        |--------------------------------------------------------------------------
        */

        if ($user->role !== 'officer') {

            abort(403);

        }

        /*
        |--------------------------------------------------------------------------
        | Officer Position Check
        |--------------------------------------------------------------------------
        */

        if (! in_array(
            $user->officer_position,
            $positions,
            true
        )) {

            abort(403);

        }

        /*
        |--------------------------------------------------------------------------
        | Continue Request
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }
}
