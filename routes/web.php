<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AccessDeniedAuth;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Dashboard\DummyController;
use App\Http\Controllers\Dashboard\DashboardController;

// MIDDLEWARE ROUTES (ONLY AUTHENTICATIONS)
Route::middleware([AccessDeniedAuth::class])->group(function () {

    Route::get('admin/dashboard', [DashboardController::class, 'index'])
        ->name('backend.dashboard');

    Route::post('admin/logout', [AuthController::class, 'logout'])
        ->name('backend.auth.logout');

    Route::get('admin/templates', [DummyController::class, 'index'])
        ->name('backend.templates.index');

    Route::get('admin/create', [DummyController::class, 'create'])
        ->name('backend.templates.create');

    Route::get('admin/edit', [DummyController::class, 'edit'])
        ->name('backend.templates.edit');

});

//LOGIN TO ADMIN
Route::get('admin/login', [AuthController::class, 'showLoginForm'])
    ->name('backend.auth.login');

Route::post('admin/login', [AuthController::class, 'login']);