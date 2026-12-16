<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DeviceCategoryController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\FeedbackVerificationController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ProblemCategoryController;
use App\Http\Controllers\Admin\QrManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicFeedbackController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('login');
});

// Public Mobile-First Feedback Flow (NO IP rate limiting)
Route::get('/feedback', [PublicFeedbackController::class, 'create'])->name('feedback.create');
Route::get('/feedback/options', [PublicFeedbackController::class, 'options'])->name('feedback.options');
Route::post('/feedback', [PublicFeedbackController::class, 'store'])->name('feedback.store');
Route::get('/feedback/terima-kasih', [PublicFeedbackController::class, 'thanks'])->name('feedback.thanks');

// Admin Authentication (Login only, no public registration)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.attempt');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Protected Admin Panel
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
    Route::post('/feedbacks/{feedback}/verify', [FeedbackVerificationController::class, 'store'])->name('feedbacks.verify');

    Route::get('/export', ExportController::class)->name('export');

    Route::get('/devices', [DeviceCategoryController::class, 'index'])->name('devices.index');
    Route::post('/devices', [DeviceCategoryController::class, 'store'])->name('devices.store');
    Route::put('/devices/{device}', [DeviceCategoryController::class, 'update'])->name('devices.update');
    Route::delete('/devices/{device}', [DeviceCategoryController::class, 'destroy'])->name('devices.destroy');

    Route::get('/categories', [ProblemCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [ProblemCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [ProblemCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [ProblemCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/master-data', MasterDataController::class)->name('master-data.index');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
    Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

    Route::get('/qr', [QrManagementController::class, 'index'])->name('qr.index');
    Route::get('/qr/print', [QrManagementController::class, 'print'])->name('qr.print');
    Route::get('/qr/download', [QrManagementController::class, 'download'])->name('qr.download');
    Route::post('/qr/rotate', [QrManagementController::class, 'rotate'])->name('qr.rotate');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])
        ->middleware('throttle:password-update')
        ->name('password.update');
});
