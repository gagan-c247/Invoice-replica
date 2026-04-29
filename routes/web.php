<?php

use App\Http\Controllers\Admin\Web\BankController;
use App\Http\Controllers\Admin\Web\ClientController;
use App\Http\Controllers\Admin\Web\InvoiceController;
use App\Http\Controllers\Admin\Web\MultiFactorAuthController;
use App\Http\Controllers\Admin\Web\ProjectController;
use App\Http\Middleware\AdminAuthMiddleware;
use App\Http\Middleware\MultiFactorVerification;
// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Route::get(uri: '/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');


    Route::get('2fa', [MultiFactorAuthController::class, 'index'])->name('2fa.index');
    Route::post('2fa', [MultiFactorAuthController::class, 'validate2fa'])->name('admin.login.verification');
    Route::get('2fa-setting', [MultiFactorAuthController::class, 'create'])->name('2fa.create');
    Route::post('2fa-setting', [MultiFactorAuthController::class, 'verify2fa'])->name('2fa.verify');
    Route::get('2fa/email', [MultiFactorAuthController::class, 'emailForm'])->name('2fa.email.form');
    Route::post('2fa/email/resend', [MultiFactorAuthController::class, 'resendEmailCode'])->name('2fa.email.resend');
    Route::post('2fa/email/verify', [MultiFactorAuthController::class, 'verifyEmailCode'])->name('2fa.email.verify');

Route::middleware(AdminAuthMiddleware::class, 'auth', MultiFactorVerification::class)->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client Routes
    Route::post('client/{id}/change-status', [ClientController::class, 'updateStatus']);
    Route::post('/clients/global-store', [ClientController::class, 'globalStore'])->name('clients.global-store');
    Route::resource('clients', ClientController::class);

    Route::post('project/{id}/change-status', [ProjectController::class, 'updateStatus']);
    Route::resource('projects', ProjectController::class);

    Route::resource('setting', BankController::class);

    // Invoice routes - specific routes must come BEFORE resource route
    Route::get('invoices/create-form', [InvoiceController::class, 'createForm'])->name('invoices.create-form');
    Route::post('invoices/create-form', [InvoiceController::class, 'storeForm'])->name('invoices.store-form');
    Route::get('invoices/{invoice_number}/created-preview', [InvoiceController::class, 'createdPreview'])->name('invoices.created-preview');
    Route::get('invoices/preview-number', [InvoiceController::class, 'previewNumber'])->name('invoices.preview-number');
    Route::get('invoice/pdf/{id}', [InvoiceController::class, 'downloadInvoice'])->name('invoices.pdf');
    Route::post('invoice/{id}/change-status', [InvoiceController::class, 'updateStatus'])->name('invoices.change-status');
    // Recurring invoice series helpers (must come before resource route)
    Route::get('invoices/{invoice}/recurring-series', [InvoiceController::class, 'recurringSeriesInfo'])->name('invoices.recurring-series.info');
    Route::delete('invoices/{invoice}/recurring-series', [InvoiceController::class, 'destroyRecurringSeries'])->name('invoices.recurring-series.destroy');
    // Bulk actions (must come before resource route)
    Route::delete('invoices/bulk', [InvoiceController::class, 'destroyBulk'])->name('invoices.bulk-destroy');
    // Filter options (tab-aware)
    Route::get('invoices/filters', [InvoiceController::class, 'filterOptions'])->name('invoices.filter-options');
    Route::resource('invoices', InvoiceController::class);

});

require __DIR__ . '/auth.php';
