<?php

namespace App\Http\Middleware;

use App\Models\MembershipPayment;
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
| Redirect Expired Members to Renewal
|--------------------------------------------------------------------------
*/

        if ($user->status === 'expired') {

            $hasPendingRenewal = MembershipPayment::where('user_id', $user->id)
                ->where('fee_type', 'membership')
                ->where('payment_status', 'pending')
                ->exists();

            if ($hasPendingRenewal) {

                if (
                    ! $request->routeIs('member.renew.pending') &&
                    ! $request->routeIs('logout')
                ) {

                    return redirect()
                        ->route('member.renew.pending');

                }

            } else {

                if (
                    ! $request->routeIs('member.renew.*') &&
                    ! $request->routeIs('logout')
                ) {

                    return redirect()
                        ->route('member.renew.index')
                        ->with(
                            'error',
                            'Your membership has expired. Please renew your membership to continue.'
                        );

                }

            }

        }

        return $next($request);
    }
}
