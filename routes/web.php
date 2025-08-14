<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StrokeDetectionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserDashboardController;

// Authentication routes (untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::redirect('/', '/login'); // Redirect ke login jika belum login
});

// Logout route (untuk yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes untuk USER (role: user)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/user/dashboard', [UserDashboardController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/', [UserDashboardController::class, 'dashboard'])->name('stroke.index');
    Route::post('/predict', [StrokeDetectionController::class, 'predict'])->name('stroke.predict');
    Route::get('/history', [StrokeDetectionController::class, 'history'])->name('stroke.history');

    // FAST Test routes
    Route::post('/fast-test', [UserDashboardController::class, 'submitFastTest'])->name('user.fast-test.submit');

    // Additional routes
    Route::get('/education', [UserDashboardController::class, 'education'])->name('user.education');
    Route::get('/vital-signs', [UserDashboardController::class, 'vitalSigns'])->name('user.vital-signs');
});

// Routes untuk ADMIN (role: admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
    Route::get('/patient/{id}', [AdminController::class, 'patientDetail'])->name('patient.detail');
    Route::get('/create-admin', [AdminController::class, 'showCreateAdminForm'])->name('create-admin');
    Route::post('/create-admin', [AdminController::class, 'createAdmin'])->name('store-admin');
});

// CSRF refresh route
Route::get('/refresh-csrf', function() {
    return response()->json(['token' => csrf_token()]);
});

// Debug route (hapus setelah selesai debug)
Route::get('/debug-users', function() {
    $users = App\Models\User::all();
    return response()->json($users);
});
