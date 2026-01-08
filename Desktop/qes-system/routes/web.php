<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkPlanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BudgetItemController;
Route::get('/', function () {
    return view('welcome');
});
// Dashboard routes
Route::middleware('auth')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/activity/{activity}', [DashboardController::class, 'show'])->name('dashboard.show');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Guest routes
Route::middleware('guest')->group(function() {
    // Login
    Route::get('/login', function() {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');

    // Register
    Route::get('/register', function() {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'registerSubmit'])->name('register.submit');

    // Placeholder for password reset link so Blade doesn't break
    Route::get('/password/reset', function() {
        return "Password reset page not implemented yet.";
    })->name('password.request');
});

Route::post('/budget-items/store', [BudgetItemController::class, 'store'])->name('budget-items.store');
// Work Plan routes
Route::prefix('work-plan')->group(function () {

    // Analytics route first (specific)
    Route::get('/analytics', [WorkPlanController::class, 'analytics'])
        ->name('work-plan.analytics');

    // Dashboard route (all activities)
    Route::get('/', [WorkPlanController::class, 'index'])->name('work-plan.index');

    // Single activity (dynamic) must come last
    Route::get('/{activity}', [WorkPlanController::class, 'show'])->name('work-plan.show');
});