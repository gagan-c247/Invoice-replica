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
    Route::resource('clients', ClientController::class);

    Route::post('project/{id}/change-status', [ProjectController::class, 'updateStatus']);
    Route::resource('projects', ProjectController::class);

    Route::resource('banks', BankController::class);

    Route::resource('invoices', InvoiceController::class);
    Route::get('invoice/pdf/{id}', [InvoiceController::class, 'downloadInvoice'])->name('invoices.pdf');
    Route::post('invoice/{id}/change-status', [InvoiceController::class, 'updateStatus'])->name('invoices.pdf');

});

require __DIR__ . '/auth.php';
