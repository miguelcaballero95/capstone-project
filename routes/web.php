<?php

use App\EventCategory;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Dashboard\DashboardApplicationController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\DashboardEventController;
use App\Http\Controllers\Dashboard\DashboardProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\OntarioCity;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return inertia('home/index', [
        'categories' => EventCategory::getArray(),
        'cities' => OntarioCity::getArray(),
    ]);
})->name('home');

// Events (public)
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
    // Register
    Route::get('/register', [RegisterUserController::class, 'create']);
    Route::post('/register', [RegisterUserController::class, 'store']);
    // Forgot Password
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    // Reset Password
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy']);

    Route::middleware('role:organizer')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/dashboard/events', [DashboardEventController::class, 'index'])->name('dashboard.events.index');
        Route::get('/dashboard/events/create', [DashboardEventController::class, 'create'])
            ->name('dashboard.events.create');
        Route::post('/dashboard/events', [DashboardEventController::class, 'store'])
            ->name('dashboard.events.store');
        Route::get('/dashboard/events/{event}', [DashboardEventController::class, 'show'])
            ->name('dashboard.events.show');
        Route::get('/dashboard/events/{event}/edit', [DashboardEventController::class, 'edit'])
            ->name('dashboard.events.edit');
        Route::patch('/dashboard/events/{event}', [DashboardEventController::class, 'update'])
            ->name('dashboard.events.update');
        Route::get('/dashboard/events/{event}/delete', [DashboardEventController::class, 'delete'])
            ->name('dashboard.events.delete');
        Route::delete('/dashboard/events/{event}', [DashboardEventController::class, 'destroy'])
            ->name('dashboard.events.destroy');
        Route::get('/dashboard/applications', [DashboardApplicationController::class, 'index'])->name('dashboard.applications.index');
        Route::get('/dashboard/applications/{application}', [DashboardApplicationController::class, 'show'])
            ->name('dashboard.applications.show');
        Route::patch('/dashboard/applications/{application}/status', [DashboardApplicationController::class, 'updateStatus'])
            ->name('dashboard.applications.updateStatus');
        Route::get('/dashboard/profile', [DashboardProfileController::class, 'edit'])->name('dashboard.profile.edit');
        Route::patch('/dashboard/profile', [ProfileController::class, 'update'])->name('dashboard.profile.update');
    });
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->middleware('role:vendor')
        ->name('profile.update');
    // Applications
    Route::middleware('role:vendor')->group(function () {
        Route::get('/applications', [ApplicationController::class, 'index'])
            ->name('applications.index');
        Route::get('/applications/create', [ApplicationController::class, 'create'])
            ->name('applications.create');
        Route::get('/applications/{application}', [ApplicationController::class, 'show'])
            ->name('applications.show');
        Route::post('/applications', [ApplicationController::class, 'store'])
            ->name('applications.store');
        Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])
            ->name('applications.edit');
        Route::patch('/applications/{application}', [ApplicationController::class, 'update'])
            ->name('applications.update');
        Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])
            ->name('applications.destroy');
    });
});
