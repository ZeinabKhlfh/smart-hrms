<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | Employee Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/employees/create', [EmployeeController::class, 'create']);
        Route::post('/employees', [EmployeeController::class, 'store']);

        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']);
        Route::put('/employees/{id}', [EmployeeController::class, 'update']);
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

    });


    /*
    |--------------------------------------------------------------------------
    | Department Management
    |--------------------------------------------------------------------------
    */

    Route::get('/departments', [DepartmentController::class, 'index'])
        ->middleware('role:Administrator,HR Officer,Manager,Employee');

    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/departments/create', [DepartmentController::class, 'create']);
        Route::post('/departments', [DepartmentController::class, 'store']);

        Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit']);
        Route::put('/departments/{id}', [DepartmentController::class, 'update']);
        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']);

    });


    /*
    |--------------------------------------------------------------------------
    | Attendance Management
    |--------------------------------------------------------------------------
    */

    // All roles can view attendance
    Route::get('/attendances', [AttendanceController::class, 'index'])
        ->middleware('role:Administrator,HR Officer,Manager,Employee');

    // Employees can check in and check out
    Route::middleware('role:Employee')->group(function () {

        Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut']);

    });

    // Only Administrator and HR Officer can manage attendance
    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/attendances/create', [AttendanceController::class, 'create']);
        Route::post('/attendances', [AttendanceController::class, 'store']);

        Route::get('/attendances/{id}/edit', [AttendanceController::class, 'edit']);
        Route::put('/attendances/{id}', [AttendanceController::class, 'update']);
        Route::delete('/attendances/{id}', [AttendanceController::class, 'destroy']);

    });


    /*
    |--------------------------------------------------------------------------
    | Leave Request Management
    |--------------------------------------------------------------------------
    */

    Route::get('/leave-requests', [LeaveRequestController::class, 'index'])
        ->middleware('role:Administrator,HR Officer,Manager,Employee');

    // Create leave requests
    Route::middleware('role:Administrator,HR Officer,Employee')->group(function () {

        Route::get('/leave-requests/create', [LeaveRequestController::class, 'create']);
        Route::post('/leave-requests', [LeaveRequestController::class, 'store']);

    });

    // Edit and delete leave requests
    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/leave-requests/{id}/edit', [LeaveRequestController::class, 'edit']);
        Route::put('/leave-requests/{id}', [LeaveRequestController::class, 'update']);
        Route::delete('/leave-requests/{id}', [LeaveRequestController::class, 'destroy']);

    });

    // Approve and reject leave requests
    Route::middleware('role:Administrator,HR Officer,Manager')->group(function () {

        Route::put('/leave-requests/{id}/approve', [LeaveRequestController::class, 'approve']);
        Route::put('/leave-requests/{id}/reject', [LeaveRequestController::class, 'reject']);

    });


    /*
    |--------------------------------------------------------------------------
    | Payroll Management
    |--------------------------------------------------------------------------
    */

    // Administrator, HR Officer and Employee can view payroll
    Route::get('/payroll', [PayrollController::class, 'index'])
        ->middleware('role:Administrator,HR Officer,Employee');

    // Only Administrator and HR Officer can manage payroll
    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/payroll/create', [PayrollController::class, 'create']);
        Route::post('/payroll', [PayrollController::class, 'store']);

        Route::get('/payroll/{id}/edit', [PayrollController::class, 'edit']);
        Route::put('/payroll/{id}', [PayrollController::class, 'update']);
        Route::delete('/payroll/{id}', [PayrollController::class, 'destroy']);

    });


    /*
    |--------------------------------------------------------------------------
    | Recruitment / Job Vacancies
    |--------------------------------------------------------------------------
    */

    Route::get('/job-vacancies', [JobVacancyController::class, 'index'])
        ->middleware('role:Administrator,HR Officer,Employee');

    Route::middleware('role:Administrator,HR Officer')->group(function () {

        Route::get('/job-vacancies/create', [JobVacancyController::class, 'create']);
        Route::post('/job-vacancies', [JobVacancyController::class, 'store']);

        Route::get('/job-vacancies/{id}/edit', [JobVacancyController::class, 'edit']);
        Route::put('/job-vacancies/{id}', [JobVacancyController::class, 'update']);
        Route::delete('/job-vacancies/{id}', [JobVacancyController::class, 'destroy']);

    });

    /*
|--------------------------------------------------------------------------
| Performance Reviews
|--------------------------------------------------------------------------
*/

// All roles can access the listing.
// The controller will filter records according to the user's role.
Route::get('/performance-reviews', [PerformanceReviewController::class, 'index'])
    ->middleware('role:Administrator,HR Officer,Manager,Employee');

// Administrator, HR Officer, and Manager can create reviews.
Route::middleware('role:Administrator,HR Officer,Manager')->group(function () {

    Route::get('/performance-reviews/create', [PerformanceReviewController::class, 'create']);
    Route::post('/performance-reviews', [PerformanceReviewController::class, 'store']);

});

// Only Administrator and HR Officer can edit or delete reviews.
Route::middleware('role:Administrator,HR Officer')->group(function () {

    Route::get('/performance-reviews/{id}/edit', [PerformanceReviewController::class, 'edit']);
    Route::put('/performance-reviews/{id}', [PerformanceReviewController::class, 'update']);
    Route::delete('/performance-reviews/{id}', [PerformanceReviewController::class, 'destroy']);

});


    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('role:Administrator');

});
