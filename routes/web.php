<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegistrationController;

use App\Http\Controllers\Admin\FeeManagementController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\PaymentQrController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\EventController;

use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\AttendanceController;

use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumPollController;

use App\Http\Controllers\MemberEventController;

/*
|--------------------------------------------------------------------------
| Welcome Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Registration Routes
|--------------------------------------------------------------------------
*/

Route::get('/register/step-1', [RegistrationController::class, 'showStep1'])
    ->name('register.step1');

Route::post('/register/step-1', [RegistrationController::class, 'storeStep1']);

Route::get('/register/step-2', [RegistrationController::class, 'showStep2'])
    ->name('register.step2');

Route::post('/register/step-2', [RegistrationController::class, 'storeStep2']);

Route::get('/register/step-3', [RegistrationController::class, 'showStep3'])
    ->name('register.step3');

Route::post('/register/step-3', [RegistrationController::class, 'storeStep3']);

Route::get('/register/step-4', [RegistrationController::class, 'showStep4'])
    ->name('register.step4');

Route::post('/register/complete', [RegistrationController::class, 'completeRegistration'])
    ->name('register.complete');

/*
|--------------------------------------------------------------------------
| Shared Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status'
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin & Officer Management Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'role:admin,officer'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Member Management
        |--------------------------------------------------------------------------
        */

        Route::resource('members', MemberController::class);

        /*
        |--------------------------------------------------------------------------
        | Custom Member Actions
        |--------------------------------------------------------------------------
        */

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

Route::get('/fees', [FeeManagementController::class, 'index'])
    ->name('fees.index');

/*
|--------------------------------------------------------------------------
| Export Payments
|--------------------------------------------------------------------------
| MUST BE ABOVE /fees/{payment}
*/

Route::get('/fees/export', [FeeManagementController::class, 'exportPayments'])
    ->name('fees.export');

Route::get('/fees/{payment}', [FeeManagementController::class, 'show'])
    ->name('fees.show');

Route::get('/fees/{payment}/edit', [FeeManagementController::class, 'edit'])
    ->name('fees.edit');

Route::put('/fees/{payment}', [FeeManagementController::class, 'update'])
    ->name('fees.update');

Route::post('/fees/{payment}/approve', [FeeManagementController::class, 'approve'])
    ->name('fees.approve');

Route::post('/fees/{payment}/reject', [FeeManagementController::class, 'reject'])
    ->name('fees.reject');

Route::delete('/fees/{payment}', [FeeManagementController::class, 'destroy'])
    ->name('fees.destroy');
        /*
        |--------------------------------------------------------------------------
        | Expense Management
        |--------------------------------------------------------------------------
        */

        Route::post('/expenses', [ExpenseController::class, 'store'])
            ->name('expenses.store');

        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
            ->name('expenses.update');

        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
            ->name('expenses.destroy');

        Route::get('/expenses/export', [ExpenseController::class, 'export'])
            ->name('expenses.export');

        /*
        |--------------------------------------------------------------------------
        | Payment QR Management
        |--------------------------------------------------------------------------
        */

        Route::post('/payment-qr/update', [PaymentQrController::class, 'update'])
            ->name('payment-qr.update');

        /*
        |--------------------------------------------------------------------------
        | Event Management
        |--------------------------------------------------------------------------
        */

        Route::resource('events', EventController::class);

        Route::get(
            '/events/{id}/participants',
            [EventController::class, 'participants']
        )->name('events.participants');

        Route::get(
            '/events/{id}/participants-data',
            [EventController::class, 'participantsData']
        )->name('events.participants.data');

        /*
        |--------------------------------------------------------------------------
        | Attendance Management
        |--------------------------------------------------------------------------
        */

        Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])
            ->name('attendance.mark');

        Route::post('/attendance/scan', [AttendanceController::class, 'scanQrAttendance'])
            ->name('attendance.scan');
    });

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status',
    'role:member'
])
    ->group(function () {

        Route::view('/member/dashboard', 'member.dashboard')
            ->name('member.dashboard');

        Route::post('/events/{event}/register', [EventRegistrationController::class, 'register'])
            ->name('events.register');

        Route::post('/events/{event}/cancel', [EventRegistrationController::class, 'cancel'])
            ->name('events.cancel');

        Route::get(
    '/events',
    [MemberEventController::class, 'index']
)->name('member.events.index');
    });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Forum Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.status'
])
    ->prefix('forums')
    ->name('forums.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Forum Feed
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/',
            [ForumController::class, 'index']
        )->name('index');

        /*
        |--------------------------------------------------------------------------
        | Create Post
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/',
            [ForumController::class, 'store']
        )->name('store');

        /*
        |--------------------------------------------------------------------------
        | View Discussion
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/{forumPost}',
            [ForumController::class, 'show']
        )->name('show');

        /*
        |--------------------------------------------------------------------------
        | Edit Own Post
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/{forumPost}',
            [ForumController::class, 'update']
        )->name('update');

        /*
        |--------------------------------------------------------------------------
        | Delete Own Post
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/{forumPost}',
            [ForumController::class, 'destroy']
        )->name('destroy');
/*
|--------------------------------------------------------------------------
| Comment Routes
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
| Poll Routes
|--------------------------------------------------------------------------
*/

Route::post(
    '/{forumPost}/poll',
    [ForumPollController::class, 'store']
)->name('poll.store');

Route::post(
    '/{forumPost}/vote',
    [ForumPollController::class, 'vote']
)->name('poll.vote');
    });

    

require __DIR__ . '/auth.php';