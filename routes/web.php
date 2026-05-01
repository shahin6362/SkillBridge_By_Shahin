<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('welcome'));



/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // =========================
    // DASHBOARD
    // =========================
    Route::get('/dashboard', [DashboardController::class, 'redirect'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | STUDENT
    |--------------------------------------------------------------------------
    */

    Route::get('/student/dashboard', [DashboardController::class, 'student'])
        ->name('student.dashboard');

    // 🔥 APPLY FLOW
    Route::get('/apply/{job}', [ApplicationController::class, 'create'])
    ->name('applications.create');

    Route::post('/applications', [ApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

    Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])
        ->name('applications.edit');

    Route::put('/applications/{application}', [ApplicationController::class, 'update'])
        ->name('applications.update');

    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])
        ->name('applications.destroy');

    Route::patch('/applications/{application}/status',
        [ApplicationController::class, 'updateStatus']
    )->name('applications.updateStatus');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/student/profile', [DashboardController::class, 'profile'])
        ->name('student.profile');

    Route::get('/student/profile/view', [DashboardController::class, 'profileView'])
        ->name('student.profile.view');

    Route::post('/student/profile', [DashboardController::class, 'updateProfile'])
        ->name('student.profile.update');


    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', [DashboardController::class, 'settings'])
        ->name('settings');

    Route::post('/settings/profile', [DashboardController::class, 'updateProfileInfo'])
        ->name('settings.profile');

    Route::post('/settings/password', [DashboardController::class, 'updatePassword'])
        ->name('settings.password');

    Route::delete('/settings/delete', [DashboardController::class, 'deleteAccount'])
        ->name('settings.delete');


    /*
    |--------------------------------------------------------------------------
    | JOB VIEW (COMMON)
    |--------------------------------------------------------------------------
    */

    Route::get('/jobs/{job}', [JobController::class, 'show'])
        ->name('jobs.show');

    Route::get('/jobs', [JobController::class, 'index'])
        ->name('jobs.index');

    /*
    |--------------------------------------------------------------------------
    | RECRUITER
    |--------------------------------------------------------------------------
    */

    Route::prefix('recruiter')->name('recruiter.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'recruiter'])
            ->name('dashboard');

        // 🔥 IMPORTANT: custom routes BEFORE resource
        Route::get('/jobs/{job}/applicants', [JobController::class, 'applicants'])
            ->name('jobs.applicants');

        Route::post('/jobs/{job}/toggle', [JobController::class, 'toggleStatus'])
            ->name('jobs.toggle');

        Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');
        // 🔥 resource routes
        Route::resource('jobs', JobController::class)->except(['show']);
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

});