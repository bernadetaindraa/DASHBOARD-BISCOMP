<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\UI\AnnualReportController;
use App\Http\Controllers\UI\DocumentVerificationController;
use App\Http\Controllers\UI\ProjectController;

Route::redirect('/', '/dashboard');

Route::get('/locale/{locale}', function (string $locale) {
    if ($locale === 'auto') {
        session()->forget('app_locale');
    } elseif (in_array($locale, ['id', 'en'], true)) {
        session()->put('app_locale', $locale);
    }

    return redirect()->back();
})->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::get('/login/otp', [LoginController::class, 'showOtpForm'])->name('login.otp');
    Route::post('/login/otp', [LoginController::class, 'verifyOtp'])->name('login.otp.verify');
    Route::post('/login/otp/resend', [LoginController::class, 'resendOtp'])->name('login.otp.resend');
    Route::post('/login/otp/cancel', [LoginController::class, 'cancelOtp'])->name('login.otp.cancel');
    Route::get('/auth/microsoft', [LoginController::class, 'redirectToMicrosoft'])->name('microsoft.login');
    Route::get('/auth/microsoft/callback', [LoginController::class, 'handleMicrosoftCallback'])->name('microsoft.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('role:ADMIN,UI')->group(function () {
        Route::get('/reports/annual-export', [AnnualReportController::class, 'export'])->name('reports.annual.export');
        Route::get('/activity-logs', [ProjectController::class, 'allActivityLogs'])->name('activity-logs.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::patch('/projects/{project}/periods/{period}/toggle-status', [ProjectController::class, 'togglePeriodStatus'])->name('projects.periods.toggle-status');
        Route::post('/projects/{project}/periods', [ProjectController::class, 'storePeriod'])->name('projects.periods.store');
        Route::get('/projects/{project}/activity-log', [ProjectController::class, 'activityLog'])->name('projects.activity-log');
        Route::put('/projects/leadtime/{period}', [ProjectController::class, 'updateLeadtime'])->name('projects.leadtime.update');
    });

    Route::middleware('role:ADMIN,UI,Auditor')->group(function () {
        Route::get('/verifications', [DocumentVerificationController::class, 'index'])->name('verifications.index');
        Route::post('/projects/{project}/documents/{document}/verify', [ProjectController::class, 'verifyDocument'])->name('projects.documents.verify');
    });

    Route::middleware('role:Auditor')->group(function () {
        Route::patch('/projects/{project}/documents/{document}/checklist', [ProjectController::class, 'toggleDocumentChecklist'])->name('projects.documents.checklist');
    });

    Route::middleware('role:ADMIN,Auditor')->group(function () {
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    Route::middleware('role:ADMIN,UI,AMS,UB,US,UO')->group(function () {
        Route::post('/projects/{project}/documents/{document}/upload', [ProjectController::class, 'uploadDocument'])->name('projects.documents.upload');
    });

    Route::middleware('role:ADMIN,UI,AMS,UB,Auditor,Risk,US,UO')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/document-compliance/export-excel', [DashboardController::class, 'exportDocumentComplianceExcel'])->name('dashboard.document-compliance.excel');
        Route::get('/global-search', [DashboardController::class, 'globalSearch'])->name('global-search');
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/leadtime', [ProjectController::class, 'leadtime'])->name('projects.leadtime');
        Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/evidences/{evidence}/preview', [ProjectController::class, 'previewEvidence'])->name('projects.evidences.preview');
        Route::get('/projects/{project}/evidences/{evidence}/download', [ProjectController::class, 'downloadEvidence'])->name('projects.evidences.download');
    });
});
