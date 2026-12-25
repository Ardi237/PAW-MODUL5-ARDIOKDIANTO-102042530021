<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', fn() => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.post');
});

// TODO 3: Bungkus route terproteksi dengan middleware 'auth', pisahkan route khusus 'role:dosen' dan 'role:mahasiswa', serta aktifkan route penilaian & export CSV
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/courses', [MataKuliahController::class, 'index'])
        ->name('courses.index');

    Route::get('/courses/{course}', [MataKuliahController::class, 'show'])
        ->whereNumber('course')
        ->name('courses.show');

    Route::middleware(['role:dosen'])->group(function () {
        Route::get('/courses/create', [MataKuliahController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [MataKuliahController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}/edit', [MataKuliahController::class, 'edit'])
            ->whereNumber('course')
            ->name('courses.edit');

        Route::put('/courses/{course}', [MataKuliahController::class, 'update'])
            ->whereNumber('course')
            ->name('courses.update');

        Route::delete('/courses/{course}', [MataKuliahController::class, 'destroy'])
            ->whereNumber('course')
            ->name('courses.destroy');

        Route::patch(
            '/courses/{course}/enrollments/{user}/approve',
            [MataKuliahController::class, 'approveStudent']
        )->name('courses.enrollments.approve');

        Route::patch(
            '/courses/{course}/enrollments/{user}/reject',
            [MataKuliahController::class, 'rejectStudent']
        )->name('courses.enrollments.reject');

        Route::delete(
            '/courses/{course}/unenroll/{user}',
            [MataKuliahController::class, 'unenrollStudent']
        )->name('courses.unenroll');

        Route::get(
            '/courses/{course}/materials/create',
            [MaterialController::class, 'create']
        )->name('materials.create');

        Route::post(
            '/courses/{course}/materials',
            [MaterialController::class, 'store']
        )->name('materials.store');

        Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])
            ->name('materials.edit');

        Route::put('/materials/{material}', [MaterialController::class, 'update'])
            ->name('materials.update');

        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])
            ->name('materials.destroy');

        Route::get(
            '/courses/{course}/assignments/create',
            [AssignmentController::class, 'create']
        )->name('assignments.create');

        Route::post(
            '/courses/{course}/assignments',
            [AssignmentController::class, 'store']
        )->name('assignments.store');

        Route::get(
            '/assignments/{assignment}/edit',
            [AssignmentController::class, 'edit']
        )->name('assignments.edit');

        Route::put(
            '/assignments/{assignment}',
            [AssignmentController::class, 'update']
        )->name('assignments.update');

        Route::delete(
            '/assignments/{assignment}',
            [AssignmentController::class, 'destroy']
        )->name('assignments.destroy');

        Route::get(
            '/assignments/{assignment}/submissions',
            [AssignmentController::class, 'submissions']
        )->name('assignments.submissions');

        Route::patch(
            '/submissions/{submission}/grade',
            [SubmissionController::class, 'grade']
        )->name('submissions.grade');

        Route::get(
            '/assignments/{assignment}/export-csv',
            [SubmissionController::class, 'exportCsv']
        )->name('assignments.export-csv');
    });

    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::post(
            '/courses/{course}/enroll-request',
            [MataKuliahController::class, 'enrollRequest']
        )->name('courses.enroll-request');

        Route::post(
            '/assignments/{assignment}/submit',
            [SubmissionController::class, 'store']
        )->name('submissions.store');
    });
});