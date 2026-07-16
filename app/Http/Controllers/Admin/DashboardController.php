<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $applicants = User::where('role', 'applicant')->count();

        $members = User::where('role', 'member')->count();

        $events = 0;

        $attendance = 0;

        return view('admin.dashboard', compact(
            'applicants',
            'members',
            'events',
            'attendance'
        ));
    }
}
