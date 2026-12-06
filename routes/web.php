<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('events.index')
    : Inertia::render('home/index'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
    Route::get('/register', [RegisterUserController::class, 'create']);
    Route::post('/register', [RegisterUserController::class, 'store']);
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])
        ->can('create', Event::class)
        ->name('events.create');
    Route::post('/events', [EventController::class, 'store'])
        ->can('create', Event::class)
        ->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])
        ->name('events.edit');
    Route::patch('/events/{event}', [EventController::class, 'update'])
        ->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');
    Route::get('/events/past', [EventController::class, 'past'])
        ->can('create', Event::class)
        ->name('events.past');
    Route::get('/events/{event}', [EventController::class, 'show'])
        ->name('events.show');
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
});
