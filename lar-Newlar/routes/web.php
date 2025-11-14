<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HealthWorkerController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Admin\VaccineTypeController;
use App\Http\Controllers\Admin\VaccineBatchController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\HealthWorker\VaccinationController;
use App\Http\Controllers\HealthWorker\OwnerApprovalController;
use App\Http\Controllers\Owner\VaccinationHistoryController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\MessageController;


// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register/health-worker', [AuthController::class, 'showHealthWorkerRegister'])
        ->name('register.health-worker');
    Route::post('/register/health-worker', [AuthController::class, 'registerHealthWorker']);
    
    Route::get('/register/owner', [AuthController::class, 'showOwnerRegister'])
        ->name('register.owner');
    Route::post('/register/owner', [AuthController::class, 'registerOwner']);
    
    // Password Reset Routes
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');
});

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Approval Routes for Health Workers
    Route::get('/approvals/health-workers', [ApprovalController::class, 'pendingHealthWorkers'])
        ->name('approvals.health-workers');
    Route::post('/approvals/health-workers/{user}/approve', [ApprovalController::class, 'approveHealthWorker'])
        ->name('approvals.approve-health-worker');
    Route::post('/approvals/health-workers/{user}/reject', [ApprovalController::class, 'rejectHealthWorker'])
        ->name('approvals.reject-health-worker');
    Route::get('/approvals/all-health-workers', [ApprovalController::class, 'allHealthWorkers'])
        ->name('approvals.all-health-workers');
    
    // Management Routes
    Route::get('/puroks', [AdminController::class, 'puroks'])->name('puroks.index');
    Route::get('/health-workers', [AdminController::class, 'healthWorkers'])->name('health-workers.index');
    Route::get('/health-workers/{id}', [AdminController::class, 'showHealthWorker'])->name('health-workers.show');
    Route::get('/dogs', [AdminController::class, 'dogs'])->name('dogs.index');
    
    // Owner Routes
    Route::get('/owners', [AdminController::class, 'owners'])->name('owners.index');
    Route::get('/owners/{id}', [AdminController::class, 'showOwner'])->name('owners.show');
    
    // Reports Routes
    Route::get('/reports/coverage', [App\Http\Controllers\Admin\ReportsController::class, 'coverage'])->name('reports.coverage');
    Route::get('/reports/comparison', [App\Http\Controllers\Admin\ReportsController::class, 'comparison'])->name('reports.comparison');
    Route::get('/reports/export', [App\Http\Controllers\Admin\ReportsController::class, 'exportPage'])->name('reports.export');
    Route::get('/reports/export/dogs', [App\Http\Controllers\Admin\ReportsController::class, 'exportDogs'])->name('reports.export-dogs');
    Route::get('/reports/export/vaccinations', [App\Http\Controllers\Admin\ReportsController::class, 'exportVaccinations'])->name('reports.export-vaccinations');
    Route::get('/reports/export/coverage-report', [App\Http\Controllers\Admin\ReportsController::class, 'exportCoverageReport'])->name('reports.export-coverage');

    // Vaccine Management
    Route::resource('vaccine-types', VaccineTypeController::class);
    Route::resource('vaccine-batches', VaccineBatchController::class);
    Route::get('vaccine-batches/{vaccineBatch}/deactivate', [VaccineBatchController::class, 'deactivate'])
        ->name('vaccine-batches.deactivate');
});

// Health Worker routes (with approval check)
Route::middleware(['auth', 'role:health_worker', 'check.approval'])->prefix('health-worker')->name('health-worker.')->group(function () {
    Route::get('/dashboard', [HealthWorkerController::class, 'dashboard'])->name('dashboard');
    
    // Approval Routes for Owners
    Route::get('/approvals/owners', [OwnerApprovalController::class, 'pendingOwners'])
        ->name('approvals.owners');
    Route::patch('/approvals/owners/{user}/approve', [OwnerApprovalController::class, 'approveOwner'])
        ->name('approvals.owners.approve');
    Route::patch('/approvals/owners/{user}/reject', [OwnerApprovalController::class, 'rejectOwner'])
        ->name('approvals.owners.reject');
    Route::get('/approvals/all-owners', [OwnerApprovalController::class, 'allOwners'])
        ->name('approvals.all-owners');
    
    // Vaccination Management
    Route::resource('vaccinations', VaccinationController::class);
    
    // Dogs in Purok
    Route::get('/dogs', [VaccinationController::class, 'dogs'])->name('dogs.index');
    Route::get('/dogs/due', [VaccinationController::class, 'dogsDue'])->name('vaccinations.due');
    
    // Certificate Download
    Route::get('/vaccinations/{vaccination}/certificate', [VaccinationController::class, 'downloadCertificate'])
        ->name('vaccinations.certificate');
    
    // AJAX routes
    Route::get('/api/dogs/search', [VaccinationController::class, 'searchDogs'])->name('api.dogs.search');
    Route::get('/api/batches/{vaccineType}', [VaccinationController::class, 'getBatches'])->name('api.batches');
});

// Owner routes (with approval check)
Route::middleware(['auth', 'role:owner', 'check.approval'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    
    // Dog Vaccination History
    Route::get('/dogs/{dog}/vaccinations', [VaccinationHistoryController::class, 'show'])
        ->name('dogs.vaccinations');
    Route::get('/vaccinations/{vaccination}/certificate/download', [VaccinationHistoryController::class, 'downloadCertificate'])
        ->name('vaccinations.certificate.download');
});

Route::get('/test-email', function () {
    Mail::raw('This is a test email from Dog Vaccination System.', function ($message) {
        $message->to('adinacts32@gmail.com')
                ->subject('Test Email from Laravel');
    });
    return 'Email sent!';
});

Route::get('/admin/password-resets', [PasswordResetController::class, 'adminIndex'])
    ->name('admin.password-resets.index');

// Password Reset Routes (Public)
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetCode'])->name('password.email');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// Admin Password Reset Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/password-resets', [PasswordResetController::class, 'adminIndex'])->name('password-resets.index');
    Route::post('/password-resets/{id}/approve', [PasswordResetController::class, 'approve'])->name('password-resets.approve');
    Route::post('/password-resets/{id}/reject', [PasswordResetController::class, 'reject'])->name('password-resets.reject');
});

// Messaging Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{userId}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{userId}/new', [MessageController::class, 'getNewMessages'])->name('messages.new');
    Route::get('/contact-admin', [MessageController::class, 'contactAdmin'])->name('contact.admin');
});