<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MemberReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Generate Member Report
    |--------------------------------------------------------------------------
    |
    | The report uses the same filters currently applied to the
    | Members Management table.
    |
    */

    public function generate(Request $request)
    {
        $this->authorizeMemberReports();

        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        */

        $query = MemberProfile::with([
            'user',
            'emergencyContact',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'first_name',
                    'like',
                    "%{$search}%"
                )
                    ->orWhere(
                        'last_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'student_number',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'user',
                        function ($user) use ($search) {

                            $user->where(
                                'email',
                                'like',
                                "%{$search}%"
                            );

                        }
                    );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Year Level
        |--------------------------------------------------------------------------
        */

        if ($request->filled('year_level')) {

            $query->where(
                'year_level',
                $request->year_level
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Section
        |--------------------------------------------------------------------------
        */

        if ($request->filled('section')) {

            $query->where(
                'section',
                $request->section
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->whereHas(
                'user',
                function ($q) use ($request) {

                    $q->where(
                        'status',
                        $request->status
                    );

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Role
        |--------------------------------------------------------------------------
        */

        if ($request->filled('role')) {

            $query->whereHas(
                'user',
                function ($q) use ($request) {

                    $q->where(
                        'role',
                        $request->role
                    );

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get All Matching Members
        |--------------------------------------------------------------------------
        |
        | Do NOT paginate the report.
        |
        | If the table has 37 matching members across 4 pages,
        | the report must contain all 37 members.
        |
        */
        $sort = $request->input('sort', 'az');

        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'za') {
            $query
                ->orderBy('last_name', 'desc')
                ->orderBy('first_name', 'desc');
        } else {
            $query
                ->orderBy('last_name', 'asc')
                ->orderBy('first_name', 'asc');
        }

        $members = $query->get();

        /*
        |--------------------------------------------------------------------------
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView(
            'admin.reports.complete-member-list',
            [
                'members' => $members,

                'filters' => [
                    'search' => $request->search,

                    'year_level' => $request->year_level,

                    'section' => $request->section,

                    'status' => $request->status,

                    'role' => $request->role,

                    'sort' => $request->sort,
                ],
            ]
        )->setPaper(
            'a4',
            'landscape'
        );

        /*
        |--------------------------------------------------------------------------
        | Report Filename
        |--------------------------------------------------------------------------
        */

        return $pdf->stream(
            'Member_Report.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Member Reports
    |--------------------------------------------------------------------------
    |
    | Admin, President and Secretary can generate
    | member management reports.
    |
    */

    private function authorizeMemberReports(): void
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | President / Secretary / Vice President
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'vice_president_internal',
                    'secretary',
                ],
                true
            )
        ) {
            return;
        }

        abort(403);
    }
}
