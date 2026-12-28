<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PracticeAreaController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\Admin\LegalInsightController;
use App\Http\Middleware\EnsureAdmin;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIK (Pakai PageController)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

// Form Konsultasi Publik
Route::post('/consultation', [PageController::class, 'storeConsultation'])->name('consultations.store');

// Halaman Wawasan Hukum (Publik)
Route::get('/wawasan-hukum', [PageController::class, 'insights'])->name('insights.index');
Route::get('/wawasan-hukum/{slug}', [PageController::class, 'insightShow'])->name('insights.show');


/*
|--------------------------------------------------------------------------
| 2. ROUTE LOGIN / LOGOUT ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login-admin', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login-admin', [AdminAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


/*
|--------------------------------------------------------------------------
| 3. ROUTE ADMIN (Wajib login & lolos middleware EnsureAdmin)
|--------------------------------------------------------------------------
*/
Route::middleware([EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Redirect /admin ke /admin/dashboard supaya tidak 404
        Route::redirect('/', '/admin/dashboard');

        // Dashboard utama admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Modul yang sudah selesai sebelumnya
        Route::resource('practice-areas', PracticeAreaController::class);
        Route::resource('team-members', TeamMemberController::class);
        Route::resource('consultations', ConsultationController::class)->only(['index', 'show', 'update', 'destroy']);

        // Modul Wawasan Hukum
        Route::resource('legal-insights', LegalInsightController::class);
    });