<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\InterestController;
use App\Http\Controllers\Admin\RecommendationController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DecisionTreeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/consultation', [ConsultationController::class, 'index'])->name('consultation.index');
Route::post('/consultation', [ConsultationController::class, 'process'])
    ->middleware('throttle:20,1')
    ->name('consultation.process');
Route::get('/consultation/{id}/result', [ConsultationController::class, 'result'])->name('consultation.result');
Route::get('/consultation/{id}/export-pdf', [ConsultationController::class, 'exportPdf'])->name('consultation.export-pdf');
Route::get('/decision-tree', [DecisionTreeController::class, 'index'])->name('decision-tree.index');

// Admin / Expert Authentication (Login & Logout only)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Admin / Knowledge Base Panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/export-kb', [DashboardController::class, 'exportKb'])->name('export-kb');

    Route::get('/histories', [HistoryController::class, 'index'])->name('histories.index');
    Route::patch('/histories/{history}/validate', [HistoryController::class, 'validateResult'])->name('histories.validate');

    Route::resource('courses', CourseController::class)->except(['show']);
    Route::resource('interests', InterestController::class)->except(['show']);
    Route::resource('recommendations', RecommendationController::class)->except(['show']);
    Route::resource('rules', RuleController::class)->except(['show']);
});
