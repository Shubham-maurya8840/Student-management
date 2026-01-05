<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('login.form');
});

/* Auth Routes */
Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

/* Protected Routes Auth */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class)->except(['show']);
    Route::post('/students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulkDelete');
    Route::post('/students/bulk-status', [StudentController::class, 'bulkStatus'])->name('students.bulkStatus');
    Route::get('/students/export', [StudentController::class, 'exportExcel'])->name('students.export');
    Route::post('/students/import', [StudentController::class, 'importExcel'])->name('students.import');
});

