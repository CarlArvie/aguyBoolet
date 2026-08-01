<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\TimeEntryController;



Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1')->name('register.submit');
});

Route::middleware('auth.user')->group(function () {
    Route::get('/dashboard', [TimeEntryController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [TimeEntryController::class, 'data'])->name('dashboard.data');

    Route::get('/time-entry', [TimeEntryController::class, 'create'])->name('time-entries.create');
    Route::get('/time-entry/data', [TimeEntryController::class, 'entryData'])->name('time-entries.data');
    Route::get('/time-entry/{timeEntry}/data', [TimeEntryController::class, 'showData'])->name('time-entries.show-data');
    Route::get('/time-entry/{timeEntry}', [TimeEntryController::class, 'show'])
        ->whereNumber('timeEntry')
        ->name('time-entries.show');
    Route::post('/time-entry', [TimeEntryController::class, 'store'])->name('time-entries.store');
    Route::post('/time-entry/quick', [TimeEntryController::class, 'quickStore'])->name('time-entries.quick-store');
    Route::delete('/time-entry/{timeEntry}', [TimeEntryController::class, 'destroy'])
        ->whereNumber('timeEntry')
        ->name('time-entries.destroy');

    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/time-entries', [AuthController::class, 'resetData'])->name('profile.reset-data');

    Route::get('/export/csv', [TimeEntryController::class, 'exportCsv'])->name('time-entries.export.csv');
    Route::get('/export/pdf', [TimeEntryController::class, 'exportPdf'])->name('time-entries.export.pdf');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/about', function () {
        return view('about');
    })->name('about');
});

Route::get('/verify-otp', [OtpController::class, 'show'])->name('otp.register.verify');
Route::post('/verify-otp', [OtpController::class, 'verify'])->middleware('throttle:6,1')->name('otp.register.check');
Route::post('/resend-otp', [OtpController::class, 'resend'])->middleware('throttle:3,1')->name('otp.resend');

Route::get('/login/verify-otp', [OtpController::class, 'showLoginOtp'])
    ->name('otp.login.verify');

Route::post('/login/verify-otp', [OtpController::class, 'verifyLoginOtp'])->middleware('throttle:6,1')
    ->name('otp.login.check');
