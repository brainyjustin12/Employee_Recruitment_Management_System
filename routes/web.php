<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\ReportController;
use App\Models\Applicant;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Dashboard
Route::get('/dashboard', function () {
    $applicants = Applicant::with('jobPosition')->latest()->take(6)->get();
    $totalApplicants = Applicant::count();
    return view('dashboard', compact('applicants', 'totalApplicants'));
})->middleware('auth')->name('dashboard');

// Job Position Routes (Admin only - Insert only)
Route::middleware('auth')->prefix('job-positions')->group(function () {
    Route::get('/', [JobPositionController::class, 'index'])->name('job-positions.index');
    Route::get('/create', [JobPositionController::class, 'create'])->name('job-positions.create');
    Route::post('/', [JobPositionController::class, 'store'])->name('job-positions.store');
    Route::get('/{jobPosition}', [JobPositionController::class, 'show'])->name('job-positions.show');
});

// Applicant Routes (Insert only for applicants)
Route::middleware('auth')->prefix('applicants')->group(function () {
    Route::get('/', [ApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/create', [ApplicantController::class, 'create'])->name('applicants.create');
    Route::post('/', [ApplicantController::class, 'store'])->name('applicants.store');
    Route::get('/{applicant}', [ApplicantController::class, 'show'])->name('applicants.show');
});

// Mark Routes (Full CRUD - Admin only)
Route::middleware('auth')->prefix('marks')->group(function () {
    Route::get('/', [MarkController::class, 'index'])->name('marks.index');
    Route::get('/create', [MarkController::class, 'create'])->name('marks.create');
    Route::post('/', [MarkController::class, 'store'])->name('marks.store');
    Route::get('/{mark}', [MarkController::class, 'show'])->name('marks.show');
    Route::get('/{mark}/edit', [MarkController::class, 'edit'])->name('marks.edit');
    Route::put('/{mark}', [MarkController::class, 'update'])->name('marks.update');
    Route::delete('/{mark}', [MarkController::class, 'destroy'])->name('marks.destroy');
});

// Report Routes (Admin only)
Route::middleware('auth')->prefix('reports')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/export-pdf', [ReportController::class, 'exportPDF'])->name('reports.export-pdf');
});
