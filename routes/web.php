<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ActivityController,
    AttendanceController,
    CertificateController,
    FeedbackController,
    RegistrationController,
    UserController,
    VolunteerController,
    OverviewController
};

// Public Routes
Route::get('/', [ActivityController::class, 'home'])->name('home');
Route::get('/activities/list', [ActivityController::class, 'homeAllActivity'])->name('home.activities.all');
Route::get('activities/{id}', [ActivityController::class, 'show'])->where('id', '[0-9]+')->name('activities.detail');

// Guest Only Routes
Route::get('/signup', function () {
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('isGuest');

// Authentication
Route::post('/signup', [UserController::class, 'store'])->name('signup.store');
Route::post('/login', [UserController::class, 'login'])->name('login.auth');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    // Profile user
    Route::get('/profile', [VolunteerController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [VolunteerController::class, 'update'])->name('profile.update');
    // Proses daftar
    Route::post('/activities/{id}/register', [RegistrationController::class, 'store'])->name('activities.register');
    // Absen dan Feedback
    Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');

    Route::get('/activities/{activity}/certificate', [CertificateController::class, 'generate'])
        ->name('certificate.generate');

    Route::get('/history', [ActivityController::class, 'history'])->name('history.index');
    Route::get('history/datatables', [ActivityController::class, 'historyDatatables'])->name('history.datatables');
});

// Admin Routes
Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/chart/attendance', [AttendanceController::class, 'chartData'])->name('attendance.chart');
    Route::get('/chart/activity', [ActivityController::class, 'dataChart'])->name('activity.chart');

    Route::prefix('/activities')->name('activities.')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('index');
        Route::get('/create', [ActivityController::class, 'create'])->name('create');
        Route::post('/store', [ActivityController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ActivityController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ActivityController::class, 'update'])->name('update');
        Route::get('/export', [ActivityController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [ActivityController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ActivityController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ActivityController::class, 'deletePermanent'])->name('delete_permanent');
        Route::delete('/{id}', [ActivityController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}', [ActivityController::class, 'patch'])->name('patch');

        // Admin Overview Page
        Route::get('/overview', [OverviewController::class, 'index'])->name('overview');
        Route::get('/{activity}/detail', [OverviewController::class, 'show'])->name('show');
    });
    Route::prefix('/registrations')->name('registrations.')->group(function () {
        Route::get('/', [RegistrationController::class, 'index'])->name('index');
        Route::patch('/{id}/approve', [RegistrationController::class, 'approve'])->name('approve');
        Route::patch('/{id}/reject', [RegistrationController::class, 'reject'])->name('reject');
    });
    Route::prefix('/certificates')->name('certificates.')->group(function () {
        Route::get('/', [CertificateController::class, 'adminIndex'])->name('index');
        Route::get('/generate/{registration}', [CertificateController::class, 'adminGenerate'])->name('generate');
    });
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/trashed', [UserController::class, 'trashed'])->name('trashed');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::patch('/{user}/restore', [UserController::class, 'restore'])->name('restore');
        Route::delete('/{user}/force', [UserController::class, 'forceDelete'])->name('forceDelete');
    });

});
