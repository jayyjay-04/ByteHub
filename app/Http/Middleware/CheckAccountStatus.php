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
| Redirect Inactive Members to Renewal
|--------------------------------------------------------------------------
*/

        if ($user->status === 'inactive') {

            $hasPendingRenewal = MembershipPayment::where('user_id', $user->id)
                ->where('fee_type', 'membership')
                ->where('payment_status', 'pending')
                ->exists();

            $allowedRoutes = [

                'member.renew.index',

                'member.renew.store',

                'member.renew.pending',

                'logout',

            ];

            if (! $request->routeIs(...$allowedRoutes)) {

                if ($hasPendingRenewal) {

                    return redirect()
                        ->route('member.renew.pending');

                }

                return redirect()
                    ->route('member.renew.index')
                    ->with(
                        'error',
                        'Your membership is inactive. Please renew your membership to continue.'
                    );

            }

        }

        return $next($request);
    }
}
