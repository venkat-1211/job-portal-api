<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Job Portal Management API v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    Route::prefix('auth')
        ->name('auth.')
        ->controller(AuthController::class)
        ->middleware('throttle:auth')
        ->group(function () {
            Route::post('/register', 'register')->name('register');
            Route::post('/login',    'login')->name('login');
        });

    Route::prefix('auth')
        ->name('auth.')
        ->controller(AuthController::class)
        ->middleware(['auth:sanctum', 'throttle:api'])
        ->group(function () {
            Route::post('/logout',     'logout')->name('logout');
            Route::post('/logout-all', 'logoutAll')->name('logout-all');
            Route::get('/me',          'me')->name('me');
        });

    Route::prefix('jobs')
        ->name('jobs.')
        ->controller(JobController::class)
        ->middleware('throttle:api')
        ->group(function () {
            Route::get('/',      'index')->name('index');
            Route::get('/{uuid}', 'show')->name('show');
        });

    Route::prefix('jobs')
        ->name('jobs.')
        ->controller(JobController::class)
        ->middleware(['auth:sanctum', 'throttle:api'])
        ->group(function () {
            Route::post('/',           'store')->name('store');
            Route::put('/{uuid}',      'update')->name('update');
            Route::delete('/{uuid}',   'destroy')->name('destroy');
            Route::get('/my-jobs/list', 'myJobs')->name('my-jobs');
            Route::get('/{uuid}/applications', [ApplicationController::class, 'jobApplications'])->name('applications');
        });

    Route::prefix('applications')
        ->name('applications.')
        ->controller(ApplicationController::class)
        ->middleware(['auth:sanctum', 'throttle:api'])
        ->group(function () {
            Route::post('/',                     'store')->name('store');
            Route::get('/my',                    'myApplications')->name('my');
            Route::get('/{uuid}',                'show')->name('show');
            Route::patch('/{uuid}/status',       'updateStatus')->name('update-status');
            Route::patch('/{uuid}/withdraw',     'withdraw')->name('withdraw');
        });
});
