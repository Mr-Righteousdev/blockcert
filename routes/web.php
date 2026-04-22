<?php

use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\InstitutionVerificationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\VerificationController;
use App\Livewire\Admin\Index;
use App\Livewire\Admin\Institution\BatchDetails;
use App\Livewire\Admin\Institution\Batches;
use App\Livewire\Admin\Institutions\InstitutionDetails;
use App\Livewire\Admin\Institutions\PendingInstitutions;
use App\Livewire\Admin\LedgerView;
use App\Livewire\Admin\Permissions;
use App\Livewire\Admin\Permissions\CreatePermission;
use App\Livewire\Admin\Permissions\EditPermission;
use App\Livewire\Admin\Roles;
use App\Livewire\Admin\Roles\CreateRole;
use App\Livewire\Admin\Roles\EditRole;
use App\Livewire\Admin\Users;
use App\Livewire\Admin\Users\CreateUser;
use App\Livewire\Admin\Users\EditUser;
use App\Livewire\Admin\Users\ViewUser;
use App\Livewire\Institution\CertificateList;
use App\Livewire\Institution\Dashboard;
use App\Livewire\Institution\IssueCertificate;
use App\Livewire\Institution\PendingApprovals;
use App\Livewire\Institution\UploadBatch;
use App\Livewire\Public\InstitutionRegister;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Public Institution Registration
Route::middleware('guest')->group(function () {
    Route::get('institution/register', InstitutionRegister::class)->name('institution.register');
});
Route::get('registration/success', [RegistrationController::class, 'success'])->name('registration.success');
Route::get('email/verified', [RegistrationController::class, 'verified'])->name('email.verified');
Route::get('institution/verify/{token}', [InstitutionVerificationController::class, 'verify'])->name('institution.verify');

// Impersonations
Route::post('impersonate/{user}', [ImpersonationController::class, 'store'])->name('impersonate.store')->middleware('can:impersonate');
Route::delete('impersonate/stop', [ImpersonationController::class, 'destroy'])->name('impersonate.destroy');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');

    // Institution Dashboard & Management
    Route::get('institution/dashboard', Dashboard::class)->name('institution.dashboard');
    Route::get('institution/issue', IssueCertificate::class)->name('institution.issue');
    Route::get('institution/upload-batch', UploadBatch::class)->name('institution.upload-batch');
    Route::get('institution/certificates', CertificateList::class)->name('institution.certificates');
    Route::get('institution/pending-approvals', PendingApprovals::class)->name('institution.pending-approvals');
});

// Certificate viewing
Route::get('certificate/{certificate}/view', [CertificateController::class, 'view'])->name('certificate.view');
Route::get('certificate/{certificate}/download', [CertificateController::class, 'download'])->name('certificate.download');

// Public certificate verification
Route::get('verify', [VerificationController::class, 'verify'])->name('verify');
Route::get('verify/{hash}', [VerificationController::class, 'verify']);

// Admin
Route::prefix('admin')->as('admin.')->group(function (): void {
    Route::get('/', Index::class)->middleware(['auth', 'verified'])->name('index')->middleware('can:access dashboard');
    Route::get('/users', Users::class)->name('users.index')->middleware('can:view users');
    Route::get('/users/create', CreateUser::class)->name('users.create')->middleware('can:create users');
    Route::get('/users/{user}', ViewUser::class)->name('users.show')->middleware('can:view users');
    Route::get('/users/{user}/edit', EditUser::class)->name('users.edit')->middleware('can:update users');
    Route::get('/roles', Roles::class)->name('roles.index')->middleware('can:view roles');
    Route::get('/roles/create', CreateRole::class)->name('roles.create')->middleware('can:create roles');
    Route::get('/roles/{role}/edit', EditRole::class)->name('roles.edit')->middleware('can:update roles');
    Route::get('/permissions', Permissions::class)->name('permissions.index')->middleware('can:view permissions');
    Route::get('/permissions/create', CreatePermission::class)->name('permissions.create')->middleware('can:create permissions');
    Route::get('/permissions/{permission}/edit', EditPermission::class)->name('permissions.edit')->middleware('can:update permissions');

    // Ledger
    Route::get('/ledger', LedgerView::class)->name('ledger');

    // Institution Management
    Route::get('/institutions/pending', PendingInstitutions::class)->name('institutions.pending');
    Route::get('/institutions/{hash}/details', InstitutionDetails::class)->name('institutions.details');
    Route::post('/institutions/{hash}/approve', [InstitutionController::class, 'approve'])->name('institutions.approve');
    Route::post('/institutions/{hash}/reject', [InstitutionController::class, 'reject'])->name('institutions.reject');
    Route::post('/institutions/{hash}/delete', [InstitutionController::class, 'delete'])->name('institutions.delete');
    Route::post('/institutions/{hash}/suspend', [InstitutionController::class, 'suspend'])->name('institutions.suspend');
    Route::post('/institutions/{hash}/reactivate', [InstitutionController::class, 'reactivate'])->name('institutions.reactivate');

    // Institution Batch Management
    Route::get('/institutions/{hash}/batches', Batches::class)->name('institution.batches');
    Route::get('/institutions/{hash}/batch/{id}', BatchDetails::class)->name('institution.batch-details');
});

require __DIR__.'/auth.php';
