<?php

use App\Http\Controllers\Admin\Web\BankController;
use App\Http\Controllers\Admin\Web\ClientController;
use App\Http\Controllers\Admin\Web\ProjectController;
// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client Routes
    Route::post('client/{id}/change-status', [ClientController::class, 'updateStatus']);
    Route::resource('clients', ClientController::class);

    Route::post('project/{id}/change-status', [ProjectController::class, 'updateStatus']);
    Route::resource('projects', ProjectController::class);

    Route::resource('banks', BankController::class);
});

require __DIR__ . '/auth.php';
