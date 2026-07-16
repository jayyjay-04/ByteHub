<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Extra Protection Layer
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

        if ($user->status === 'suspended') {

            auth()->logout();

            return redirect('/')
                ->with(
                    'error',
                    'Your account has been suspended.'
                );
        }

        if ($user->status === 'expired') {

            auth()->logout();

            return redirect('/')
                ->with(
                    'error',
                    'Your membership has expired.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Role Redirects
        |--------------------------------------------------------------------------
        */

        return match ($user->role) {

            'admin' => redirect()
                ->route('admin.members.index'),

            'officer' => redirect()
                ->route('admin.members.index'),

            'member' => redirect()
                ->route('member.dashboard'),

            default => abort(403),
        };
    }
}
