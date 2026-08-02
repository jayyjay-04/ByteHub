<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MemberReportController extends Controller
{
    public function generate(Request $request)
    {
        if ($request->report_type === 'complete') {

            $members = User::with('memberProfile')
                ->whereIn('role', ['member', 'officer', 'admin'])
                ->get()
                ->sortBy(fn ($user) => $user->memberProfile->last_name ?? '');

            $pdf = Pdf::loadView('admin.reports.complete-member-list', [
                'members' => $members,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('Complete_Member_List.pdf');
        }

        if ($request->report_type === 'registration') {

            $query = User::with('memberProfile')
                ->whereIn('role', ['member', 'officer', 'admin']);

            if ($request->registration_status === 'valid') {

                $query->where('status', 'active');

            } else {

                $query->where('status', 'expired');

            }

            $members = $query->get()
                ->sortBy(fn ($user) => $user->memberProfile->last_name ?? '');

            $pdf = Pdf::loadView('admin.reports.member-registration-status', [
                'members' => $members,
                'registrationStatus' => ucfirst($request->registration_status),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('Member_Registration_Status_Report.pdf');
        }

        return back();
    }
}
