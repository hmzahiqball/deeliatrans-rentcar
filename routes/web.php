<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuaranteeController;
use App\Http\Controllers\Admin\InspectionController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientRentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Portal Client (Public — Token Protected)
Route::get('/sewa/{unique_token}', [ClientRentalController::class, 'show'])->name('client.rental.show');
Route::post('/sewa/{unique_token}/submit', [ClientRentalController::class, 'submit'])->name('client.rental.submit');
Route::get('/sewa/{unique_token}/pdf', [ClientRentalController::class, 'pdf'])->name('client.rental.pdf');

// Dashboard Admin (Authenticated)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::post('/vehicles/{vehicle}/health-logs', [VehicleController::class, 'storeHealthLog'])->name('vehicles.health-logs.store');
    Route::patch('/vehicles/{vehicle}/health-logs/{healthLog}/toggle', [VehicleController::class, 'toggleResolveHealthLog'])->name('vehicles.health-logs.toggle');

    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
    Route::patch('/rentals/{rental}/fees', [RentalController::class, 'updateFees'])->name('rentals.fees.update');
    Route::post('/rentals/{rental}/complete', [RentalController::class, 'complete'])->name('rentals.complete');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');

    Route::get('/rentals/{rental}/inspection/{type}', [InspectionController::class, 'edit'])->name('inspections.edit');
    Route::post('/rentals/{rental}/inspection/{type}', [InspectionController::class, 'store'])->name('inspections.store');

    Route::post('/rentals/{rental}/payments', [PaymentController::class, 'store'])->name('payments.store');

    Route::post('/guarantees/{guarantee}/reveal', [GuaranteeController::class, 'reveal'])->name('guarantees.reveal');
    Route::get('/guarantees/{guarantee}/stream', [GuaranteeController::class, 'stream'])->name('guarantees.stream');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('super_admin')
        ->name('audit-logs.index');
});
