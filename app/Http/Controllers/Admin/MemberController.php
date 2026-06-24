<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Members List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = MemberProfile::with([
            'user',
            'emergencyContact'
        ]);

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%");

            });
        }

        if ($request->filled('year_level')) {

            $query->where(
                'year_level',
                $request->year_level
            );
        }

        if ($request->filled('section')) {

            $query->where(
                'section',
                $request->section
            );
        }

        if ($request->filled('status')) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'status',
                    $request->status
                );

            });
        }

        $members = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalMembers = MemberProfile::count();

        $activeMembers = MemberProfile::whereHas(
            'user',
            fn($q) =>
            $q->where('status', 'active')
        )->count();

        $pendingMembers = MemberProfile::whereHas(
            'user',
            fn($q) =>
            $q->where('status', 'pending')
        )->count();

        $adminMembers = MemberProfile::whereHas(
            'user',
            fn($q) =>
            $q->where('role', 'admin')
        )->count();

        return view(
            'admin.members.index',
            compact(
                'members',
                'totalMembers',
                'activeMembers',
                'pendingMembers',
                'adminMembers'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Member
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'first_name' => 'required|string|max:255',

            'middle_name' => 'nullable|string|max:255',

            'last_name' => 'required|string|max:255',

            'mobile_number' => 'required|regex:/^09[0-9]{9}$/',

            'facebook_link' => 'nullable|url',

            'course' => 'required|string|max:255',

            'year_level' => 'required|string|max:255',

            'section' => 'required|string|max:255',

            'status' => 'required|in:active,pending,suspended,expired',

            'role' => 'nullable|in:admin,officer,member,applicant'

        ]);

        $member = MemberProfile::with([
            'user',
            'user.payment'
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Officer Restrictions
        |--------------------------------------------------------------------------
        */

        if (auth()->user()->role === 'officer') {

            if (

                $member->user->role === 'admin' ||

                $member->user->role === 'officer'

            ) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'You are not allowed to edit this account.'
                    );
            }
        }

        DB::transaction(function () use ($request, $member) {

            /*
            |--------------------------------------------------------------------------
            | Update Member Profile
            |--------------------------------------------------------------------------
            */

            $member->update([

                'first_name' => $request->first_name,

                'middle_name' => $request->middle_name,

                'last_name' => $request->last_name,

                'mobile_number' => $request->mobile_number,

                'facebook_link' => $request->facebook_link,

                'course' => $request->course,

                'year_level' => $request->year_level,

                'section' => $request->section

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update User Status
            |--------------------------------------------------------------------------
            */

            $member->user->update([

                'status' => $request->status

            ]);

            /*
            |--------------------------------------------------------------------------
            | Sync Payment Status
            |--------------------------------------------------------------------------
            */

            if ($member->user->payment) {

                if ($request->status === 'active') {

                    $member->user->payment->update([

                        'payment_status' => 'approved'

                    ]);

                } elseif ($request->status === 'pending') {

                    $member->user->payment->update([

                        'payment_status' => 'pending'

                    ]);

                } elseif (

                    $request->status === 'suspended' ||

                    $request->status === 'expired'

                ) {

                    $member->user->payment->update([

                        'payment_status' => 'rejected'

                    ]);

                }
            }

            /*
            |--------------------------------------------------------------------------
            | Role Permission Rules
            |--------------------------------------------------------------------------
            */

            if ($request->filled('role')) {

                if (

                    auth()->user()->role !== 'admin' &&

                    $request->role === 'admin'

                ) {

                    return;
                }

                $member->user->update([

                    'role' => $request->role

                ]);
            }

        });

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'Member updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Member
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $member = MemberProfile::with([
            'user',
            'emergencyContact',
            'user.payment'
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Officer Restrictions
        |--------------------------------------------------------------------------
        */

        if (auth()->user()->role === 'officer') {

            if (

                $member->user->role === 'admin' ||

                $member->user->role === 'officer'

            ) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'You cannot delete this account.'
                    );
            }
        }

        DB::transaction(function () use ($member) {

            if ($member->emergencyContact) {

                $member->emergencyContact->delete();

            }

            if ($member->user->payment) {

                $member->user->payment->delete();

            }

            $member->delete();

            $member->user->delete();

        });

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'User deleted successfully.'
            );
    }
}