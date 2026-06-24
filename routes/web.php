<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegistrationController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeeManagementController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\PaymentQrController;
use App\Http\Controllers\Admin\MemberController;

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\AttendanceController;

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

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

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

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,officer'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Member Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'members',
            MemberController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Fee Management
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/fees',
            [FeeManagementController::class, 'index']
        )->name('fees.index');

        Route::get(
            '/fees/{payment}',
            [FeeManagementController::class, 'show']
        )->name('fees.show');

        Route::get(
            '/fees/{payment}/edit',
            [FeeManagementController::class, 'edit']
        )->name('fees.edit');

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
        | Expense Management
        |--------------------------------------------------------------------------
        */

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

        Route::get(
            '/expenses/export',
            [ExpenseController::class, 'export']
        )->name('expenses.export');

        /*
        |--------------------------------------------------------------------------
        | Payment QR Management
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/payment-qr/update',
            [PaymentQrController::class, 'update']
        )->name('payment-qr.update');

        Route::get(

    '/events/{id}/participants',

    [EventController::class, 'participants']

)->name('events.participants');

    });

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:member'])
    ->group(function () {

        Route::view(
            '/member/dashboard',
            'member.dashboard'
        )->name('member.dashboard');

    });

/*
|--------------------------------------------------------------------------
| Applicant Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:applicant'])
    ->group(function () {

        Route::view(
            '/applicant/dashboard',
            'applicant.dashboard'
        )->name('applicant.dashboard');

    });

    
/*
|--------------------------------------------------------------------------
| Admin Event Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Event CRUD
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'events',
                EventController::class
            );

        });

    /*
    |--------------------------------------------------------------------------
    | Member Event Registration
    |--------------------------------------------------------------------------
    */

    Route::post(

        '/events/{event}/register',

        [EventRegistrationController::class, 'register']

    )->name('events.register');

    /*
    |--------------------------------------------------------------------------
    | Cancel Registration
    |--------------------------------------------------------------------------
    */

    Route::post(

        '/events/{event}/cancel',

        [EventRegistrationController::class, 'cancel']

    )->name('events.cancel');

    /*
    |--------------------------------------------------------------------------
    | Attendance
    |--------------------------------------------------------------------------
    */

    Route::post(

        '/attendance/mark',

        [AttendanceController::class, 'markAttendance']

    )->name('attendance.mark');

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';