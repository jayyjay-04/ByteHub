<?php

use App\Http\Controllers\Admin\AcademicPeriodController;
use App\Http\Controllers\Admin\AuditTrailController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExpenseReportController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\FeeManagementController;
use App\Http\Controllers\Admin\FeeReportController;
use App\Http\Controllers\Admin\ForumModerationController;
use App\Http\Controllers\Admin\MeetingController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MemberReportController;
use App\Http\Controllers\Admin\PaymentQrController;
use App\Http\Controllers\Admin\StudentRecordController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventCertificateController;
use App\Http\Controllers\EventEvaluationController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumPollController;
use App\Http\Controllers\ForumReportController;
use App\Http\Controllers\Member\MemberFeeController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;
use App\Http\Controllers\Member\RenewalController;
use App\Http\Controllers\MemberEventController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsefulLinkController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Welcome Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        if (in_array($user->role, ['admin', 'officer'])) {
            return redirect()->route('admin.members.index');
        }

        return redirect()->route('member.events.index');
    }

    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Registration Routes
|--------------------------------------------------------------------------
*/

Route::get(
    '/register/step-1',
    [RegistrationController::class, 'showStep1']
)->name('register.step1');

/*
|--------------------------------------------------------------------------
| Official Student Lookup
|--------------------------------------------------------------------------
|
| Used by registration Step 1 to find a student from the official
| BSIT student list using their student number.
|
*/

Route::post(
    '/register/student-lookup',
    [RegistrationController::class, 'lookupStudent']
)
    ->middleware('throttle:30,1')
    ->name('register.student-lookup');

Route::post(
    '/register/step-1',
    [RegistrationController::class, 'storeStep1']
);

Route::get(
    '/register/step-2',
    [RegistrationController::class, 'showStep2']
)->name('register.step2');

Route::post(
    '/register/step-2',
    [RegistrationController::class, 'storeStep2']
);

Route::get(
    '/register/step-3',
    [RegistrationController::class, 'showStep3']
)->name('register.step3');

Route::post(
    '/register/step-3',
    [RegistrationController::class, 'storeStep3']
);

Route::get(
    '/register/step-4',
    [RegistrationController::class, 'showStep4']
)->name('register.step4');

Route::post(
    '/register/complete',
    [RegistrationController::class, 'completeRegistration']
)->name('register.complete');

Route::post(
    '/register/send-otp',
    [RegistrationController::class, 'sendOtp']
)->name('register.send-otp');

Route::post(
    '/register/verify-otp',
    [RegistrationController::class, 'verifyOtp']
)->name('register.verify-otp');
/*
|--------------------------------------------------------------------------
| Shared Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'prevent.back.history',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', [NotificationController::class, 'all'])
        ->name('notifications.index');

    Route::get('/notifications/dropdown', [NotificationController::class, 'index'])
        ->name('notifications.dropdown');

    Route::get('/notifications/{notificationUser}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');

    /*
|--------------------------------------------------------------------------
| Announcements
|--------------------------------------------------------------------------
|
| All authenticated users can view announcements.
|
*/

    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');

    Route::get('/announcements/dropdown', [AnnouncementController::class, 'dropdown'])
        ->name('announcements.dropdown');

    Route::get('/announcements/{announcement}/details', [AnnouncementController::class, 'details'])
        ->name('announcements.details');
});

/*
|--------------------------------------------------------------------------
| Announcement Management
|--------------------------------------------------------------------------
|
| Admin, President, VP Internal, Secretary and PRO.
|
*/

Route::middleware([
    'auth',
    'account.status',
    'prevent.back.history',
    'role:admin,officer',
    'officer.position:president,vice_president_internal,secretary,pro',
])->group(function () {

    Route::post('/announcements', [AnnouncementController::class, 'store'])
        ->name('announcements.store');

    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
        ->name('announcements.update');

    Route::patch('/announcements/{announcement}/toggle-pin', [AnnouncementController::class, 'togglePin'])
        ->name('announcements.toggle-pin');

    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
        ->name('announcements.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin & Officer Management Routes
|--------------------------------------------------------------------------
|
| Admin has access to all management modules.
| Officer access is controlled by officer_position.
|
*/

Route::middleware([
    'auth',
    'account.status',
    'prevent.back.history',
    'role:admin,officer',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Account Settings
        |--------------------------------------------------------------------------
        |
        | Admin only.
        |
        */

        Route::middleware('role:admin')->group(function () {

            Route::get('/settings', function () {
                return view('admin.settings.index');
            })->name('settings.index');

            Route::get('/account-settings', [
                App\Http\Controllers\Admin\ProfileController::class,
                'accountSettings',
            ])->name('account-settings.index');

            Route::patch('/account-settings/personal', [
                App\Http\Controllers\Admin\ProfileController::class,
                'updatePersonal',
            ])->name('account-settings.personal');

            Route::patch('/account-settings/password', [
                App\Http\Controllers\Admin\ProfileController::class,
                'updatePassword',
            ])->name('account-settings.password');

            /*
|--------------------------------------------------------------------------
| Academic Period Management
|--------------------------------------------------------------------------
*/

            Route::get(
                '/academic-periods',
                [AcademicPeriodController::class, 'index']
            )->name('academic-periods.index');

            Route::post(
                '/academic-periods',
                [AcademicPeriodController::class, 'store']
            )->name('academic-periods.store');

            Route::put(
                '/academic-periods/{academicPeriod}',
                [AcademicPeriodController::class, 'update']
            )->name('academic-periods.update');

            Route::patch(
                '/academic-periods/{academicPeriod}/activate',
                [AcademicPeriodController::class, 'activate']
            )->name('academic-periods.activate');

            Route::delete(
                '/academic-periods/{academicPeriod}',
                [AcademicPeriodController::class, 'destroy']
            )->name('academic-periods.destroy');
        });

        /*
|--------------------------------------------------------------------------
| Official BSIT Student List
|--------------------------------------------------------------------------
|
| Admin only.
|
*/

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        |
        | Admin only.
        |
        */

        Route::middleware('role:admin')->group(function () {

            Route::get(
                '/audit-trail',
                [AuditTrailController::class, 'index']
            )->name('audit-trail.index');

        });

        Route::middleware('role:admin')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | View Student Records
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/student-records',
                [StudentRecordController::class, 'index']
            )->name('student-records.index');

            /*
            |--------------------------------------------------------------------------
            | Import Student CSV
            |--------------------------------------------------------------------------
            */

            Route::post(
                '/student-records/import',
                [StudentRecordController::class, 'import']
            )->name('student-records.import');

            /*
            |--------------------------------------------------------------------------
            | Delete Student Record
            |--------------------------------------------------------------------------
            */

            Route::delete(
                '/student-records/{studentRecord}',
                [StudentRecordController::class, 'destroy']
            )->name('student-records.destroy');

        });

        /*
        |--------------------------------------------------------------------------
        | Forum Moderation
        |--------------------------------------------------------------------------
        |
        | Admin, President and VP Internal.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal'
        )
            ->prefix('forums')
            ->name('forums.')
            ->group(function () {

                Route::get('/moderation', [
                    ForumModerationController::class,
                    'index',
                ])->name('moderation');

                Route::get('/moderation/reports/generate', [
                    ForumModerationController::class,
                    'generateReport',
                ])->name('moderation.reports.generate');

                Route::post('/moderation/{id}/hide', [
                    ForumModerationController::class,
                    'hidePost',
                ])->name('moderation.hide');

                Route::post('/moderation/{id}/delete', [
                    ForumModerationController::class,
                    'deletePost',
                ])->name('moderation.delete');

                Route::post('/moderation/{id}/suspend', [
                    ForumModerationController::class,
                    'suspendUser',
                ])->name('moderation.suspend');

                Route::post('/moderation/{id}/dismiss', [
                    ForumModerationController::class,
                    'dismissReport',
                ])->name('moderation.dismiss');

                Route::post('/moderation/{id}/restore', [
                    ForumModerationController::class,
                    'restorePost',
                ])->name('moderation.restore');

                Route::post('/moderation/user/{id}/unsuspend', [
                    ForumModerationController::class,
                    'unsuspendUser',
                ])->name('moderation.unsuspend');
            });

        /*
        |--------------------------------------------------------------------------
        | Member Management
        |--------------------------------------------------------------------------
        |
        | View/edit/approve/activate:
        | Admin, President, VP Internal, Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal,secretary'
        )->group(function () {

            Route::get('/members', [MemberController::class, 'index'])
                ->name('members.index');

            Route::put('/members/{id}', [MemberController::class, 'update'])
                ->name('members.update');

            Route::patch('/members/{id}/activate', [MemberController::class, 'activate'])
                ->name('members.activate');

            Route::patch('/members/{id}/approve', [MemberController::class, 'approve'])
                ->name('members.approve');
        });

        /*
        |--------------------------------------------------------------------------
        | Archived Members Viewing
        |--------------------------------------------------------------------------
        |
        | Admin, President, VP Internal and Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal,secretary'
        )->group(function () {

            Route::get(
                '/members/membership-archive',
                [MemberController::class, 'membershipArchive']
            )->name('members.membership-archive');

            Route::get('/members/archived', [MemberController::class, 'archived'])
                ->name('members.archived');
        });

        /*
        |--------------------------------------------------------------------------
        | Member Suspension / Unsuspension
        |--------------------------------------------------------------------------
        |
        | Admin, President, VP Internal and Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal,secretary'
        )->group(function () {

            Route::patch('/members/{id}/suspend', [MemberController::class, 'suspend'])
                ->name('members.suspend');

            Route::patch('/members/{id}/activate', [MemberController::class, 'activate'])
                ->name('members.activate');
        });

        /*
        |--------------------------------------------------------------------------
        | Member Archive
        |--------------------------------------------------------------------------
        |
        | Admin, President, VP Internal and Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal,secretary'
        )->group(function () {

            Route::delete('/members/{member}', [MemberController::class, 'destroy'])
                ->name('members.destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | Member Restore
        |--------------------------------------------------------------------------
        |
        | Admin and President only.
        |
        */

        Route::middleware('officer.position:president')->group(function () {

            Route::patch('/members/{id}/restore', [MemberController::class, 'restore'])
                ->name('members.restore');
        });

        /*
        |--------------------------------------------------------------------------
        | Permanent Member Deletion
        |--------------------------------------------------------------------------
        |
        | Admin and President only.
        |
        */

        Route::middleware('officer.position:president')->group(function () {

            Route::delete('/members/{id}/force-delete', [MemberController::class, 'forceDelete'])
                ->name('members.forceDelete');
        });

        /*
        |--------------------------------------------------------------------------
        | Member Reports
        |--------------------------------------------------------------------------
        |
        | Admin, President, VP Internal and Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal,secretary'
        )->group(function () {

            Route::get('/members/reports/generate', [MemberReportController::class, 'generate'])
                ->name('members.reports.generate');
        });

        /*
        |--------------------------------------------------------------------------
        | Fee Management
        |--------------------------------------------------------------------------
        |
        | Financial viewing:
        | Admin, President and Treasurer.
        |
        | Financial management:
        | Admin and Treasurer.
        |
        */

        /*
        |--------------------------------------------------------------------------
        | Financial Viewing
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'officer.position:president,treasurer'
        )->group(function () {

            Route::get('/fees', [FeeManagementController::class, 'index'])
                ->name('fees.index');

            Route::get('/fees/reports/generate', [FeeReportController::class, 'generate'])
                ->name('fees.reports.generate');

            Route::get('/fees/export', [FeeManagementController::class, 'exportPayments'])
                ->name('fees.export');

            /*
            |--------------------------------------------------------------------------
            | Archived Regular Fees
            |--------------------------------------------------------------------------
            */

            Route::get('/fees/archived', [FeeController::class, 'archived'])
                ->name('fees.archived');

            /*
            |--------------------------------------------------------------------------
            | Archived Payment Records
            |--------------------------------------------------------------------------
            |
            | Static route must come before /fees/{payment}.
            |
            */

            Route::get('/fees/payments/archived', [FeeManagementController::class, 'archived'])
                ->name('fees.payments.archived');

            /*
            |--------------------------------------------------------------------------
            | Payment Record Details
            |--------------------------------------------------------------------------
            */

            Route::get('/fees/{payment}', [FeeManagementController::class, 'show'])
                ->name('fees.show');
        });

        /*
        |--------------------------------------------------------------------------
        | Financial Management
        |--------------------------------------------------------------------------
        |
        | Admin and Treasurer.
        |
        */

        Route::middleware(
            'officer.position:president,treasurer'
        )->group(function () {

            Route::post('/fees/create', [FeeController::class, 'store'])
                ->name('fees.store');

            Route::get('/fees/record/{fee}', [FeeController::class, 'show'])
                ->name('fees.record.show');

            Route::put('/fees/record/{fee}', [FeeController::class, 'update'])
                ->name('fees.record.update');

            Route::patch('/fees/record/{fee}/archive', [FeeController::class, 'archive'])
                ->name('fees.record.archive');

            Route::patch('/fees/record/{id}/restore', [FeeController::class, 'restore'])
                ->name('fees.record.restore');

            /*
            |--------------------------------------------------------------------------
            | Permanent Fee Deletion
            |--------------------------------------------------------------------------
            |
            | Controller further restricts this to Admin.
            |
            */

            Route::delete('/fees/record/{id}/force-delete', [FeeController::class, 'forceDelete'])
                ->name('fees.record.forceDelete');

            /*
            |--------------------------------------------------------------------------
            | Payment Modification
            |--------------------------------------------------------------------------
            */

            Route::put('/fees/{payment}', [FeeManagementController::class, 'update'])
                ->name('fees.update');

            Route::post('/fees/{payment}/approve', [FeeManagementController::class, 'approve'])
                ->name('fees.approve');

            Route::post('/fees/{payment}/reject', [FeeManagementController::class, 'reject'])
                ->name('fees.reject');

            /*
            |--------------------------------------------------------------------------
            | Archive Payment
            |--------------------------------------------------------------------------
            */

            Route::delete('/fees/{payment}', [FeeManagementController::class, 'destroy'])
                ->name('fees.destroy');

            /*
            |--------------------------------------------------------------------------
            | Restore Archived Payment
            |--------------------------------------------------------------------------
            */

            Route::patch('/fees/payments/{id}/restore', [FeeManagementController::class, 'restorePayment'])
                ->name('fees.payments.restore');

            /*
            |--------------------------------------------------------------------------
            | Permanently Delete Archived Payment
            |--------------------------------------------------------------------------
            */

            Route::delete('/fees/payments/{id}/force-delete', [FeeManagementController::class, 'forceDeletePayment'])
                ->name('fees.payments.forceDelete');
        });

        /*
        |--------------------------------------------------------------------------
        | Expense Management
        |--------------------------------------------------------------------------
        |
        | Financial viewing:
        | Admin, President and Treasurer.
        |
        | Expense management:
        | Admin and Treasurer.
        |
        */

        Route::middleware(
            'officer.position:president,treasurer'
        )->group(function () {

            Route::get('/expenses/reports/generate', [ExpenseReportController::class, 'generate'])
                ->name('expenses.reports.generate');
        });

        Route::middleware('officer.position:treasurer')->group(function () {

            Route::post('/expenses', [ExpenseController::class, 'store'])
                ->name('expenses.store');

            Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
                ->name('expenses.update');
        });

        /*
|--------------------------------------------------------------------------
| Expense Approval / Deletion
|--------------------------------------------------------------------------
|
| Admin only.
|
*/

        Route::middleware('role:admin')->group(function () {

            Route::post('/expenses/{expense}/approve', [ExpenseController::class, 'approve'])
                ->name('expenses.approve');

            Route::post('/expenses/{expense}/reject', [ExpenseController::class, 'reject'])
                ->name('expenses.reject');

            Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
                ->name('expenses.destroy');
        });
        /*
        |--------------------------------------------------------------------------
        | Payment QR Management
        |--------------------------------------------------------------------------
        |
        | Admin and Treasurer.
        |
        */

        Route::middleware('officer.position:treasurer')->group(function () {

            Route::post('/payment-qr/update', [PaymentQrController::class, 'update'])
                ->name('payment-qr.update');
        });

        /*
        |--------------------------------------------------------------------------
        | Event Management
        |--------------------------------------------------------------------------
        |
        | Admin, President and VP Internal.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal'
        )->group(function () {

            Route::get('/events', [EventController::class, 'index'])
                ->name('events.index');

            Route::post('/events', [EventController::class, 'store'])
                ->name('events.store');

            Route::get('/events/create', [EventController::class, 'create'])
                ->name('events.create');

            Route::get('/events/{event}/edit', [EventController::class, 'edit'])
                ->name('events.edit');

            Route::put('/events/{event}', [EventController::class, 'update'])
                ->name('events.update');

            Route::get('/events/{id}/participants', [EventController::class, 'participants'])
                ->name('events.participants');

            Route::get('/events/{id}/participants-data', [EventController::class, 'participantsData'])
                ->name('events.participants.data');

            Route::patch('/events/{id}/open-registration', [EventController::class, 'openRegistration'])
                ->name('events.open-registration');

            Route::patch('/events/{id}/close-registration', [EventController::class, 'closeRegistration'])
                ->name('events.close-registration');

            Route::get('/events/{event}/report', [EventController::class, 'report'])
                ->name('events.report');

            /*
            |--------------------------------------------------------------------------
            | Event Evaluation Results
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/events/{event}/evaluations',
                [
                    EventController::class,
                    'evaluations',
                ]
            )->name(
                'events.evaluations'
            );

            /*
            |--------------------------------------------------------------------------
            | Attendance
            |--------------------------------------------------------------------------
            */

            Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])
                ->name('attendance.mark');

            Route::post('/attendance/scan', [AttendanceController::class, 'scanQrAttendance'])
                ->name('attendance.scan');
        });

        /*
        |--------------------------------------------------------------------------
        | Event Archive Viewing
        |--------------------------------------------------------------------------
        |
        | Admin, President and VP Internal.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal'
        )->group(function () {

            Route::get('/events/archived', [EventController::class, 'archived'])
                ->name('events.archived');
        });

        /*
        |--------------------------------------------------------------------------
        | Event Archive / Restore / Permanent Deletion
        |--------------------------------------------------------------------------
        |
        | Admin, President and VP Internal.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal'
        )->group(function () {

            Route::delete('/events/{event}', [EventController::class, 'destroy'])
                ->name('events.destroy');

            Route::patch('/events/{id}/restore', [EventController::class, 'restore'])
                ->name('events.restore');

            Route::delete('/events/{id}/force-delete', [EventController::class, 'forceDelete'])
                ->name('events.forceDelete');
        });

        /*
        |--------------------------------------------------------------------------
        | Event Details
        |--------------------------------------------------------------------------
        |
        | Admin, President and VP Internal.
        |
        */

        Route::middleware(
            'officer.position:president,vice_president_internal'
        )->group(function () {

            Route::get('/events/{event}', [EventController::class, 'show'])
                ->name('events.show');
        });

        /*
        |--------------------------------------------------------------------------
        | Meeting Management
        |--------------------------------------------------------------------------
        |
        | Admin, President and Secretary.
        |
        */

        /*
|--------------------------------------------------------------------------
| Meeting Viewing
|--------------------------------------------------------------------------
|
| Admin, President, Secretary and PRO.
|
*/

        Route::middleware(
            'officer.position:president,secretary,pro'
        )->group(function () {

            Route::get('/meetings', [MeetingController::class, 'index'])
                ->name('meetings.index');
        });

        /*
        |--------------------------------------------------------------------------
        | Meeting Management
        |--------------------------------------------------------------------------
        |
        | Admin, President and Secretary.
        |
        */

        Route::middleware(
            'officer.position:president,secretary'
        )->group(function () {

            Route::post('/meetings', [MeetingController::class, 'store'])
                ->name('meetings.store');

            Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])
                ->name('meetings.update');

            Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])
                ->name('meetings.destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'prevent.back.history',
    'role:member,officer',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Member Events
    |--------------------------------------------------------------------------
    */

    Route::get('/member/events', [MemberEventController::class, 'index'])
        ->name('member.events.index');

    Route::get('/member/events/{event}', [MemberEventController::class, 'show'])
        ->name('member.events.show');

    Route::post('/member/events/{event}/register', [EventRegistrationController::class, 'register'])
        ->name('member.events.register');

    Route::delete('/member/events/{event}/unregister', [EventRegistrationController::class, 'cancel'])
        ->name('member.events.unregister');

    /*
|--------------------------------------------------------------------------
| Event Evaluation
|--------------------------------------------------------------------------
|
| Members who were recorded as attendees may evaluate a finished event.
| Evaluation submission immediately unlocks certificate eligibility.
|
*/

    Route::get(
        '/member/events/{event}/evaluation',
        [
            EventEvaluationController::class,
            'create',
        ]
    )->name(
        'member.events.evaluation'
    );

    Route::post(
        '/member/events/{event}/evaluation',
        [
            EventEvaluationController::class,
            'store',
        ]
    )->name(
        'member.events.evaluation.store'
    );

    /*
|--------------------------------------------------------------------------
| Event Certificate
|--------------------------------------------------------------------------
|
| Certificate download requires:
|
| - finished event
| - recorded attendance
| - submitted evaluation
|
*/

    Route::get(
        '/member/events/{event}/certificate',
        [
            EventCertificateController::class,
            'download',
        ]
    )->name(
        'member.events.certificate'
    );

    /*
    |--------------------------------------------------------------------------
    | Member Profile & Account Settings
    |--------------------------------------------------------------------------
    */

    Route::get('/member/profile', [MemberProfileController::class, 'myProfile'])
        ->name('member.profile.index');

    Route::get('/member/account-settings', [MemberProfileController::class, 'accountSettings'])
        ->name('member.account-settings.index');

    Route::patch('/member/account-settings/personal', [MemberProfileController::class, 'updatePersonal'])
        ->name('member.account-settings.personal');

    Route::patch('/member/account-settings/emergency', [MemberProfileController::class, 'updateEmergency'])
        ->name('member.account-settings.emergency');

    Route::patch('/member/account-settings/password', [MemberProfileController::class, 'updatePassword'])
        ->name('member.account-settings.password');

    Route::get('/member/download-qr', [MemberProfileController::class, 'downloadQr'])
        ->name('member.download-qr');

    /*
    |--------------------------------------------------------------------------
    | Member Fees
    |--------------------------------------------------------------------------
    */

    Route::get('/member/fees', [MemberFeeController::class, 'index'])
        ->name('member.fees.index');

    Route::get('/member/fees/due-payments', [MemberFeeController::class, 'duePayments'])
        ->name('member.fees.due');

    Route::get('/member/fees/history', [MemberFeeController::class, 'history'])
        ->name('member.fees.history');

    Route::post('/member/fees/{fee}/submit', [MemberFeeController::class, 'submit'])
        ->name('member.fees.submit');

    /*
    |--------------------------------------------------------------------------
    | Member Renewal
    |--------------------------------------------------------------------------
    */

    Route::get('/renew-membership', [RenewalController::class, 'index'])
        ->name('member.renew.index');

    Route::post('/renew-membership', [RenewalController::class, 'store'])
        ->name('member.renew.store');

    Route::get('/renew-membership/pending', [RenewalController::class, 'pending'])
        ->name('member.renew.pending');
});

/*
|--------------------------------------------------------------------------
| Forum Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'prevent.back.history',
    'role:member,officer',
])
    ->prefix('forums')
    ->name('forums.')
    ->group(function () {

        /*
|--------------------------------------------------------------------------
| Useful Links Management
|--------------------------------------------------------------------------
|
| Admin and officers may create, update, and delete Useful Links.
| Regular members can only view them through the forum feed.
|
*/

        Route::middleware(
            'role:admin,officer'
        )->group(function () {

            Route::post(
                '/useful-links',
                [
                    UsefulLinkController::class,
                    'store',
                ]
            )->name(
                'useful-links.store'
            );

            Route::put(
                '/useful-links/{usefulLink}',
                [
                    UsefulLinkController::class,
                    'update',
                ]
            )->name(
                'useful-links.update'
            );

            Route::delete(
                '/useful-links/{usefulLink}',
                [
                    UsefulLinkController::class,
                    'destroy',
                ]
            )->name(
                'useful-links.destroy'
            );

        });

        Route::get('/', [ForumController::class, 'index'])
            ->name('index');

        Route::post('/', [ForumController::class, 'store'])
            ->name('store');

        Route::get('/{forumPost}', [ForumController::class, 'show'])
            ->name('show');

        Route::put('/{forumPost}', [ForumController::class, 'update'])
            ->name('update');

        Route::delete('/{forumPost}', [ForumController::class, 'destroy'])
            ->name('destroy');

        /*
        |--------------------------------------------------------------------------
        | Forum Reports
        |--------------------------------------------------------------------------
        */

        Route::post('/{forumPost}/report', [ForumReportController::class, 'store'])
            ->name('report.store');

        /*
        |--------------------------------------------------------------------------
        | Forum Comments
        |--------------------------------------------------------------------------
        */

        Route::post('/{forumPost}/comments', [ForumCommentController::class, 'store'])
            ->name('comments.store');

        Route::put('/comments/{forumComment}', [ForumCommentController::class, 'update'])
            ->name('comments.update');

        Route::post('/comments/{comment}/report', [ForumReportController::class, 'storeCommentReport'])
            ->name('comments.report');

        Route::delete('/comments/{forumComment}', [ForumCommentController::class, 'destroy'])
            ->name('comments.destroy');

        Route::post('/comments/{forumComment}/reply', [ForumCommentController::class, 'reply'])
            ->name('comments.reply');

        /*
        |--------------------------------------------------------------------------
        | Forum Polls
        |--------------------------------------------------------------------------
        */

        Route::post('/{forumPost}/poll/vote', [ForumPollController::class, 'vote'])
            ->name('poll.vote');
    });

/*
|--------------------------------------------------------------------------
| Forgot Password Routes
|--------------------------------------------------------------------------
*/

Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])
    ->name('forgot-password.send-otp');

Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])
    ->name('forgot-password.verify-otp');

Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])
    ->name('forgot-password.reset');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
