<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthLogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PregnancyController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Pregnancies
    Route::resource('pregnancies', PregnancyController::class)->except(['destroy']);
    Route::delete('/pregnancies/{pregnancy}', [PregnancyController::class, 'destroy'])->name('pregnancies.destroy');
    Route::get('/pregnancies/{pregnancy}/week/{week}', [PregnancyController::class, 'week'])->name('pregnancies.week');

    // Appointments (nested under pregnancy)
    Route::resource('pregnancies.appointments', AppointmentController::class)->except(['show']);

    // Health logs (nested under pregnancy)
    Route::resource('pregnancies.health-logs', HealthLogController::class)->except(['show']);

    // Notes (nested under pregnancy)
    Route::resource('pregnancies.notes', NoteController::class)->except(['show']);

    // Checklist
    Route::post('/pregnancies/{pregnancy}/checklist/{item}', [ChecklistController::class, 'toggle'])->name('pregnancies.checklist.toggle');
});
