<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FraudAnalysisController;
use App\Http\Controllers\FraudCaseController;
use App\Http\Controllers\KnowledgeBaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Landing
Route::get('/', fn() => view('landing'))->name('landing');

// Auth
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Analyst + Admin
    Route::middleware('role:admin,analyst')->group(function () {
        Route::get('/transaction-simulation',   [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaction-simulation',  [TransactionController::class, 'store'])->name('transactions.store');

        Route::get('/fraud-analysis',           [FraudAnalysisController::class, 'index'])->name('fraud-analysis.index');
        Route::get('/fraud-analysis/{transaction}', [FraudAnalysisController::class, 'show'])->name('fraud-analysis.show');

        Route::get('/fraud-cases',                   [FraudCaseController::class, 'index'])->name('fraud-cases.index');
        Route::post('/fraud-cases/bulk-destroy',     [FraudCaseController::class, 'destroyBulk'])->name('fraud-cases.bulk-destroy');
        Route::get('/fraud-cases/{case}',            [FraudCaseController::class, 'show'])->name('fraud-cases.show');
        Route::patch('/fraud-cases/{case}/status',   [FraudCaseController::class, 'updateStatus'])->name('fraud-cases.update-status');

        Route::get('/reports',                  [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/export',          [ReportController::class, 'export'])->name('reports.export');
    });

    // Expert + Admin
    Route::middleware('role:admin,expert')->group(function () {
        Route::get('/knowledge-base',           [KnowledgeBaseController::class, 'index'])->name('knowledge-base.index');
        Route::post('/knowledge-base',          [KnowledgeBaseController::class, 'store'])->name('knowledge-base.store');
        Route::put('/knowledge-base/{knowledgeBase}', [KnowledgeBaseController::class, 'update'])->name('knowledge-base.update');
        Route::delete('/knowledge-base/{knowledgeBase}', [KnowledgeBaseController::class, 'destroy'])->name('knowledge-base.destroy');
        Route::patch('/knowledge-base/{knowledgeBase}/toggle', [KnowledgeBaseController::class, 'toggle'])->name('knowledge-base.toggle');
        Route::post('/knowledge-base/{knowledgeBase}/test', [KnowledgeBaseController::class, 'test'])->name('knowledge-base.test');
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('/audit-logs',               [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::post('/settings/users',          [SettingsController::class, 'createUser'])->name('settings.create-user');
        Route::put('/settings/users/{user}',    [SettingsController::class, 'updateUser'])->name('settings.update-user');

        // Fraud case CRUD (store / full-update / destroy)
        Route::post('/fraud-cases',             [FraudCaseController::class, 'store'])->name('fraud-cases.store');
        Route::put('/fraud-cases/{case}',       [FraudCaseController::class, 'update'])->name('fraud-cases.update');
        Route::delete('/fraud-cases/{case}',    [FraudCaseController::class, 'destroy'])->name('fraud-cases.destroy');
    });

    // All authenticated
    Route::get('/settings',                     [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile',            [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password',           [SettingsController::class, 'updatePassword'])->name('settings.password');
});
