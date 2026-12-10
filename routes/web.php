<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil publik
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

// Pendaftaran publik
Route::get('/daftar', [EnrollmentController::class, 'publicCreate'])
    ->name('public.enrollments.create');

Route::post('/daftar', [EnrollmentController::class, 'publicStore'])
    ->name('public.enrollments.store');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')->name('login.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Audit Log - Admin dan Operator
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
});

    // CRUD Participant khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('participants', ParticipantController::class)
            ->except(['show']);
    });

    // Daftar Course
    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    // Admin dan Operator mengelola Course
    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/courses/create', [CourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [CourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [CourseController::class, 'update'])
            ->name('courses.update');

        // Pendaftaran
        Route::resource('enrollments', EnrollmentController::class)
            ->except(['show']);
    });

    // Cek ketersediaan Course
    Route::get('/courses/{course}/availability', function (int $course) {
        $availability = [
            1 => ['course' => 'Web Dasar', 'remaining' => 12],
            2 => ['course' => 'PHP Dasar', 'remaining' => 8],
            3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
        ];

        abort_unless(isset($availability[$course]), 404);

        return response()->json($availability[$course]);
    })->name('courses.availability');

    // Hanya Admin boleh menghapus Course
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('courses.destroy');

    // Detail Course
    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->name('courses.show');
});