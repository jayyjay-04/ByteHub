<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Block Applicants
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'applicant') {

            auth()->logout();

            return redirect('/')
                ->with(
                    'error',
                    'Your account is still pending approval.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Block Suspended Accounts
        |--------------------------------------------------------------------------
        */

        if ($user->status === 'suspended') {

            auth()->logout();

            return redirect('/')
                ->with(
                    'error',
                    'Your account has been suspended.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Block Expired Accounts
        |--------------------------------------------------------------------------
        */

        if ($user->status === 'expired') {

            auth()->logout();

            return redirect('/')
                ->with(
                    'error',
                    'Your membership has expired.'
                );
        }

        return $next($request);
    }
}
