<?php

use App\EventCategory;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Dashboard\DashboardApplicationController;
use App\Http\Controllers\Dashboard\DashboardEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Models\Event;
use App\OntarioCity;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return inertia('home/index', [
        'categories' => EventCategory::getArray(),
        'cities' => OntarioCity::getArray(),
    ]);
})->name('home');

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
        Route::get('/dashboard', function () {
            return inertia('dashboard/index');
        });
        Route::get('/dashboard/events', [DashboardEventController::class, 'index'])->name('dashboard.events.index');
        Route::get('/dashboard/events/create', [DashboardEventController::class, 'create'])
            ->can('create', Event::class)
            ->name('dashboard.events.create');
        Route::post('/dashboard/events', [DashboardEventController::class, 'store'])
            ->can('create', Event::class)
            ->name('dashboard.events.store');
        Route::get('/dashboard/applications', [DashboardApplicationController::class, 'index'])->name('dashboard.applications.index');
    });
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Events
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/past', [EventController::class, 'past'])
        ->can('create', Event::class)
        ->name('events.past');
    Route::get('/events/{event}', [EventController::class, 'show'])
        ->name('events.show');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])
        ->name('events.edit');
    Route::patch('/events/{event}', [EventController::class, 'update'])
        ->name('events.update');
    Route::get('/events/{event}/delete', [EventController::class, 'delete'])
        ->name('events.delete');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');
    // Applications
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');
    Route::get('/applications/create', [ApplicationController::class, 'create'])
        ->name('applications.create');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])
        ->name('applications.show');
    Route::post('/applications', [ApplicationController::class, 'store'])
        ->name('applications.store');
    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
        ->name('applications.updateStatus');
    Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])
        ->name('applications.edit');
    Route::patch('/applications/{application}', [ApplicationController::class, 'update'])
        ->name('applications.update');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])
        ->name('applications.destroy');
});
