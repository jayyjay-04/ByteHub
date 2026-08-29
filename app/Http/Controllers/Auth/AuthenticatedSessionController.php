<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\MembershipPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

        $request->authenticate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Account Restrictions
        |--------------------------------------------------------------------------
        */

        // Suspended users cannot enter system

        if ($user->status === 'suspended') {

            Auth::logout();

            return back()->withErrors([

                'login' => 'Your account has been suspended.',

            ]);

        }

        $request->session()->regenerate();

        if ($user->status === 'inactive') {

            return redirect()->route('member.renew.index');

        }

        /*
        |--------------------------------------------------------------------------
        | Role Based Redirect
        |--------------------------------------------------------------------------
        */

        // Regular members go directly to forums

        if ($user->role === 'member') {

            return redirect()->route('forums.index');

        }

        // Admin and officers go to management side

        if (
            $user->role === 'admin' ||
            $user->role === 'officer'
        ) {

            return redirect()->route('admin.members.index');

        }

        // Applicants cannot access the system yet
        //
        // Rejected applicants are allowed to return to Step 4
        // and submit a new payment.

        if ($user->role === 'applicant') {

            $hasRejectedMembershipPayment = MembershipPayment::where(
                'user_id',
                $user->id
            )
                ->where('fee_type', 'membership')
                ->where('payment_status', 'rejected')
                ->latest()
                ->exists();

            if ($hasRejectedMembershipPayment) {

                return redirect()->route('register.step4');

            }

            Auth::logout();

            return back()->withErrors([

                'login' => 'Your membership application is still pending approval.',

            ]);

        }

        // Default fallback

        return redirect()->route('forums.index');

    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');

    }
}
