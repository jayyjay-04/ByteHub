<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Check Authentication
        |--------------------------------------------------------------------------
        */

        if (!auth()->check()) {

            return redirect()->route('login');

        }

        /*
        |--------------------------------------------------------------------------
        | Administrator Bypass
        |--------------------------------------------------------------------------
        */

        if (auth()->user()->role === 'admin') {

            return $next($request);

        }

        /*
        |--------------------------------------------------------------------------
        | Check Allowed Roles
        |--------------------------------------------------------------------------
        */

        if (!in_array(

            auth()->user()->role,

            $roles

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