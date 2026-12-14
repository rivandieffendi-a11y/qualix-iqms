<?php

use App\Http\Controllers\{
    AdminController,
    AuditController,
    AuthController,
    CapaController,
    DashboardController,
    DocumentController,
    InspectionController,
    NcrController,
    ReportController,
    SettingsController
};
use App\Http\Middleware\ApplyUmkmScope;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', ApplyUmkmScope::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/switch-account', [AuthController::class, 'switchAccount'])->name('switch.account');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('global.search');
    Route::post('/notifications/read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');

    // Inspections (QC Inspector creates, Quality Manager views read-only)
    Route::get('/inspections', [InspectionController::class, 'index'])->middleware('role:qc,mm')->name('inspections.index');
    Route::post('/inspections', [InspectionController::class, 'store'])->middleware('role:qc')->name('inspections.store');

    // NCR (QC, Supervisor, Quality Manager)
    Route::get('/ncr', [NcrController::class, 'index'])->middleware('role:qc,sv,mm')->name('ncr.index');
    Route::post('/ncr', [NcrController::class, 'store'])->middleware('role:qc')->name('ncr.store');
    Route::post('/ncr/{ncr}/start', [NcrController::class, 'start'])->middleware('role:sv')->name('ncr.start');
    Route::post('/ncr/{ncr}/close', [NcrController::class, 'close'])->middleware('role:mm')->name('ncr.close');

    // CAPA (Supervisor & Quality Manager)
    Route::get('/capa', [CapaController::class, 'index'])->middleware('role:sv,mm')->name('capa.index');
    Route::post('/capa', [CapaController::class, 'store'])->middleware('role:mm')->name('capa.store');
    Route::post('/capa/{capa}/progress', [CapaController::class, 'progress'])->middleware('role:sv')->name('capa.progress');
    Route::post('/capa/{capa}/verify', [CapaController::class, 'verify'])->middleware('role:mm')->name('capa.verify');

    // Documents (QC, Supervisor, Quality Manager)
    Route::get('/documents', [DocumentController::class, 'index'])->middleware('role:qc,sv,mm')->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->middleware('role:mm')->name('documents.store');
    Route::post('/documents/{document}/approve', [DocumentController::class, 'approve'])->middleware('role:mm')->name('documents.approve');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->middleware('role:qc,sv,mm')->name('documents.download');

    // Internal Audits (QC, Supervisor, Quality Manager, Owner)
    Route::get('/audits', [AuditController::class, 'index'])->middleware('role:qc,sv,mm,ow')->name('audits.index');
    Route::post('/audits', [AuditController::class, 'store'])->middleware('role:mm')->name('audits.store');
    Route::post('/audits/{audit}/findings', [AuditController::class, 'storeFinding'])->middleware('role:mm')->name('audits.findings.store');
    Route::post('/audits/findings/{finding}/convert-ncr', [AuditController::class, 'convertFindingToNcr'])->middleware('role:mm')->name('audits.findings.convert');

    // Reports & Export (Quality Manager & Owner)
    Route::get('/reports', [ReportController::class, 'index'])->middleware('role:mm,ow')->name('reports.index');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->middleware('role:mm,ow')->name('reports.export.csv');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->middleware('role:mm,ow')->name('reports.export.pdf');

    // Owner Workspace Settings & Team
    Route::middleware('role:ow')->group(function () {
        Route::get('/team', [SettingsController::class, 'team'])->name('team.index');
        Route::post('/team', [SettingsController::class, 'teamStore'])->name('team.store');
        Route::patch('/team/{user}/toggle', [SettingsController::class, 'teamToggle'])->name('team.toggle');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
        Route::post('/settings/products', [SettingsController::class, 'productStore'])->name('settings.products.store');
    });

    // Platform Admin Governance
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/organizations', [AdminController::class, 'organizations'])->name('admin.organizations');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users', [AdminController::class, 'userStore'])->name('admin.users.store');
        Route::patch('/users/{user}/toggle', [AdminController::class, 'userToggle'])->name('admin.users.toggle');
        Route::get('/master-data', [AdminController::class, 'masterData'])->name('admin.master');
        Route::post('/master-data/products', [AdminController::class, 'masterProductStore'])->name('admin.master.products.store');
        Route::post('/master-data/defects', [AdminController::class, 'defectTypeStore'])->name('admin.master.defects.store');
    });
});
