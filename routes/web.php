<?php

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
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumPollController;
use App\Http\Controllers\ForumReportController;
use App\Http\Controllers\Member\MemberEventController;
use App\Http\Controllers\Member\MemberFeeController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;
use App\Http\Controllers\Member\RenewalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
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
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/notifications',
        [NotificationController::class, 'all']
    )->name('notifications.index');

    Route::get(
        '/notifications/dropdown',
        [NotificationController::class, 'index']
    )->name('notifications.dropdown');

    Route::get(
        '/notifications/{notificationUser}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read');

    Route::patch(
        '/notifications/read-all',
        [NotificationController::class, 'readAll']
    )->name('notifications.readAll');

    /*
    |--------------------------------------------------------------------------
    | Announcements
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/announcements/dropdown',
        [AnnouncementController::class, 'dropdown']
    )->name('announcements.dropdown');

    Route::get(
        '/announcements/{announcement}/details',
        [AnnouncementController::class, 'details']
    )->name('announcements.details');

    Route::post(
        '/announcements',
        [AnnouncementController::class, 'store']
    )->name('announcements.store');

    Route::put(
        '/announcements/{announcement}',
        [AnnouncementController::class, 'update']
    )->name('announcements.update');

    Route::patch(
        '/announcements/{announcement}/toggle-pin',
        [AnnouncementController::class, 'togglePin']
    )->name('announcements.toggle-pin');
});

/*
|--------------------------------------------------------------------------
| Admin & Officer Management Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'role:admin,officer',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Account Settings
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/account-settings',
            [App\Http\Controllers\Admin\ProfileController::class, 'accountSettings']
        )->name('account-settings.index');

        Route::patch(
            '/account-settings/personal',
            [App\Http\Controllers\Admin\ProfileController::class, 'updatePersonal']
        )->name('account-settings.personal');

        Route::patch(
            '/account-settings/password',
            [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword']
        )->name('account-settings.password');

        /*
        |--------------------------------------------------------------------------
        | Forum Moderation
        |--------------------------------------------------------------------------
        */

        Route::prefix('forums')
            ->name('forums.')
            ->group(function () {

                Route::get(
                    '/moderation',
                    [ForumModerationController::class, 'index']
                )->name('moderation');

                Route::post(
                    '/moderation/{id}/hide',
                    [ForumModerationController::class, 'hidePost']
                )->name('moderation.hide');

                Route::post(
                    '/moderation/{id}/delete',
                    [ForumModerationController::class, 'deletePost']
                )->name('moderation.delete');

                Route::post(
                    '/moderation/{id}/suspend',
                    [ForumModerationController::class, 'suspendUser']
                )->name('moderation.suspend');

                Route::post(
                    '/moderation/{id}/restore',
                    [ForumModerationController::class, 'restorePost']
                )->name('moderation.restore');

                Route::post(
                    '/moderation/user/{id}/unsuspend',
                    [ForumModerationController::class, 'unsuspendUser']
                )->name('moderation.unsuspend');

            });

        /*
        |--------------------------------------------------------------------------
        | Member Management
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/members/archived',
            [MemberController::class, 'archived']
        )->name('members.archived');

        Route::patch(
            '/members/{id}/restore',
            [MemberController::class, 'restore']
        )->name('members.restore');

        Route::delete(
            '/members/{id}/force-delete',
            [MemberController::class, 'forceDelete']
        )->name('members.forceDelete');

        Route::resource(
            'members',
            MemberController::class
        );

        Route::patch(
            '/members/{id}/suspend',
            [MemberController::class, 'suspend']
        )->name('members.suspend');

        Route::patch(
            '/members/{id}/activate',
            [MemberController::class, 'activate']
        )->name('members.activate');

        Route::patch(
            '/members/{id}/approve',
            [MemberController::class, 'approve']
        )->name('members.approve');

        /*
        |--------------------------------------------------------------------------
        | Fee Management
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/fees',
            [FeeManagementController::class, 'index']
        )->name('fees.index');

        Route::post(
            '/fees/create',
            [FeeController::class, 'store']
        )->name('fees.store');

        Route::get(
            '/fees/archived',
            [FeeController::class, 'archived']
        )->name('fees.archived');

        Route::get(
            '/fees/record/{fee}',
            [FeeController::class, 'show']
        )->name('fees.record.show');

        Route::put(
            '/fees/record/{fee}',
            [FeeController::class, 'update']
        )->name('fees.record.update');

        Route::patch(
            '/fees/record/{fee}/archive',
            [FeeController::class, 'archive']
        )->name('fees.record.archive');

        Route::patch(
            '/fees/record/{id}/restore',
            [FeeController::class, 'restore']
        )->name('fees.record.restore');

        Route::delete(
            '/fees/record/{id}/force-delete',
            [FeeController::class, 'forceDelete']
        )->name('fees.record.forceDelete');

        /*
        |--------------------------------------------------------------------------
        | Payment Records
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/fees/reports/generate',
            [FeeReportController::class, 'generate']
        )->name('fees.reports.generate');

        Route::get(
            '/fees/export',
            [FeeManagementController::class, 'exportPayments']
        )->name('fees.export');

        Route::get(
            '/fees/{payment}',
            [FeeManagementController::class, 'show']
        )->name('fees.show');

        Route::put(
            '/fees/{payment}',
            [FeeManagementController::class, 'update']
        )->name('fees.update');

        Route::post(
            '/fees/{payment}/approve',
            [FeeManagementController::class, 'approve']
        )->name('fees.approve');

        Route::post(
            '/fees/{payment}/reject',
            [FeeManagementController::class, 'reject']
        )->name('fees.reject');

        Route::delete(
            '/fees/{payment}',
            [FeeManagementController::class, 'destroy']
        )->name('fees.destroy');

        /*
        |--------------------------------------------------------------------------
        | Expense Routes
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/expenses/reports/generate',
            [ExpenseReportController::class, 'generate']
        )->name('expenses.reports.generate');

        Route::post(
            '/expenses/{expense}/approve',
            [ExpenseController::class, 'approve']
        )->name('expenses.approve');

        Route::post(
            '/expenses/{expense}/reject',
            [ExpenseController::class, 'reject']
        )->name('expenses.reject');

        Route::post(
            '/expenses',
            [ExpenseController::class, 'store']
        )->name('expenses.store');

        Route::put(
            '/expenses/{expense}',
            [ExpenseController::class, 'update']
        )->name('expenses.update');

        Route::delete(
            '/expenses/{expense}',
            [ExpenseController::class, 'destroy']
        )->name('expenses.destroy');

        /*
        |--------------------------------------------------------------------------
        | Payment QR Management
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/payment-qr/update',
            [PaymentQrController::class, 'update']
        )->name('payment-qr.update');

        /*
        |--------------------------------------------------------------------------
        | Event Management
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/events/archived',
            [EventController::class, 'archived']
        )->name('events.archived');

        Route::patch(
            '/events/{id}/restore',
            [EventController::class, 'restore']
        )->name('events.restore');

        Route::delete(
            '/events/{id}/force-delete',
            [EventController::class, 'forceDelete']
        )->name('events.forceDelete');

        Route::patch(
            '/events/{id}/open-registration',
            [EventController::class, 'openRegistration']
        )->name('events.open-registration');

        Route::patch(
            '/events/{id}/close-registration',
            [EventController::class, 'closeRegistration']
        )->name('events.close-registration');

        Route::resource(
            'events',
            EventController::class
        );

        Route::get(
            '/events/{id}/participants',
            [EventController::class, 'participants']
        )->name('events.participants');

        Route::get(
            '/events/{id}/participants-data',
            [EventController::class, 'participantsData']
        )->name('events.participants.data');

        Route::get(
            '/events/{event}/report',
            [EventController::class, 'report']
        )->name('events.report');

        /*
        |--------------------------------------------------------------------------
        | Attendance Management
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/attendance/mark',
            [AttendanceController::class, 'markAttendance']
        )->name('attendance.mark');

        Route::post(
            '/attendance/scan',
            [AttendanceController::class, 'scanQrAttendance']
        )->name('attendance.scan');

        /*
        |--------------------------------------------------------------------------
        | Meeting Management
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/meetings',
            [MeetingController::class, 'index']
        )->name('meetings.index');

        Route::post(
            '/meetings',
            [MeetingController::class, 'store']
        )->name('meetings.store');

        Route::put(
            '/meetings/{meeting}',
            [MeetingController::class, 'update']
        )->name('meetings.update');

        Route::delete(
            '/meetings/{meeting}',
            [MeetingController::class, 'destroy']
        )->name('meetings.destroy');

        /*
        |--------------------------------------------------------------------------
        | Report Routes
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/members/reports/generate',
            [MemberReportController::class, 'generate']
        )->name('members.reports.generate');

    });

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'role:member,officer',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Member Events
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/member/events',
        [MemberEventController::class, 'index']
    )->name('member.events.index');

    Route::get(
        '/member/events/{event}',
        [MemberEventController::class, 'show']
    )->name('member.events.show');

    Route::post(
        '/member/events/{event}/register',
        [EventRegistrationController::class, 'register']
    )->name('member.events.register');

    Route::delete(
        '/member/events/{event}/unregister',
        [EventRegistrationController::class, 'cancel']
    )->name('member.events.unregister');

    /*
    |--------------------------------------------------------------------------
    | Member Profile & Account Settings
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/member/profile',
        [MemberProfileController::class, 'myProfile']
    )->name('member.profile.index');

    Route::get(
        '/member/account-settings',
        [MemberProfileController::class, 'accountSettings']
    )->name('member.account-settings.index');

    Route::patch(
        '/member/account-settings/personal',
        [MemberProfileController::class, 'updatePersonal']
    )->name('member.account-settings.personal');

    Route::patch(
        '/member/account-settings/emergency',
        [MemberProfileController::class, 'updateEmergency']
    )->name('member.account-settings.emergency');

    Route::patch(
        '/member/account-settings/password',
        [MemberProfileController::class, 'updatePassword']
    )->name('member.account-settings.password');

    Route::get(
        '/member/download-qr',
        [MemberProfileController::class, 'downloadQr']
    )->name('member.download-qr');

    /*
    |--------------------------------------------------------------------------
    | Member Fees
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/member/fees',
        [MemberFeeController::class, 'index']
    )->name('member.fees.index');

    Route::get(
        '/member/fees/due-payments',
        [MemberFeeController::class, 'duePayments']
    )->name('member.fees.due');

    Route::get(
        '/member/fees/history',
        [MemberFeeController::class, 'history']
    )->name('member.fees.history');

    Route::post(
        '/member/fees/{fee}/submit',
        [MemberFeeController::class, 'submit']
    )->name('member.fees.submit');

    /*
    |--------------------------------------------------------------------------
    | Member Renewal
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/renew-membership',
        [RenewalController::class, 'index']
    )->name('member.renew.index');

    Route::post(
        '/renew-membership',
        [RenewalController::class, 'store']
    )->name('member.renew.store');

    Route::get(
        '/renew-membership/pending',
        [RenewalController::class, 'pending']
    )->name('member.renew.pending');

});

/*
|--------------------------------------------------------------------------
| Forum Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
])
    ->prefix('forums')
    ->name('forums.')
    ->group(function () {

        Route::get(
            '/',
            [ForumController::class, 'index']
        )->name('index');

        Route::post(
            '/',
            [ForumController::class, 'store']
        )->name('store');

        Route::get(
            '/{forumPost}',
            [ForumController::class, 'show']
        )->name('show');

        Route::put(
            '/{forumPost}',
            [ForumController::class, 'update']
        )->name('update');

        Route::delete(
            '/{forumPost}',
            [ForumController::class, 'destroy']
        )->name('destroy');

        /*
        |--------------------------------------------------------------------------
        | Forum Reports
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{forumPost}/report',
            [ForumReportController::class, 'store']
        )->name('report.store');

        /*
        |--------------------------------------------------------------------------
        | Forum Comments
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{forumPost}/comments',
            [ForumCommentController::class, 'store']
        )->name('comments.store');

        Route::put(
            '/comments/{forumComment}',
            [ForumCommentController::class, 'update']
        )->name('comments.update');

        Route::post(
            '/comments/{comment}/report',
            [ForumReportController::class, 'storeCommentReport']
        )->name('comments.report');

        Route::delete(
            '/comments/{forumComment}',
            [ForumCommentController::class, 'destroy']
        )->name('comments.destroy');

        Route::post(
            '/comments/{forumComment}/reply',
            [ForumCommentController::class, 'reply']
        )->name('comments.reply');

        /*
        |--------------------------------------------------------------------------
        | Forum Polls
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{forumPost}/poll/vote',
            [ForumPollController::class, 'vote']
        )->name('poll.vote');

    });

/*
|--------------------------------------------------------------------------
| Forgot Password Routes
|--------------------------------------------------------------------------
*/

Route::post(
    '/forgot-password/send-otp',
    [ForgotPasswordController::class, 'sendOtp']
)->name('forgot-password.send-otp');

Route::post(
    '/forgot-password/verify-otp',
    [ForgotPasswordController::class, 'verifyOtp']
)->name('forgot-password.verify-otp');

Route::post(
    '/forgot-password/reset',
    [ForgotPasswordController::class, 'resetPassword']
)->name('forgot-password.reset');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
