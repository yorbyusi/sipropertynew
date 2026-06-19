<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ───────────────────────────────────────────────────────────

// API/Backend root redirects to Admin Dashboard or Login
Route::get('/', function () {
    return redirect('/admin/login');
});

// ─── Admin Auth (publik) ─────────────────────────────────────────────────────
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('logout');

// ─── Protected Admin Routes ──────────────────────────────────────────────────
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Units
    Route::get('/units', [AdminController::class, 'units'])->name('admin.units');
    Route::get('/units/create', [AdminController::class, 'createUnit'])->name('admin.units.create');
    Route::post('/units', [AdminController::class, 'storeUnit'])->name('admin.units.store');
    Route::get('/units/{id}/edit', [AdminController::class, 'editUnit'])->name('admin.units.edit');
    Route::put('/units/{id}', [AdminController::class, 'updateUnit'])->name('admin.units.update');
    Route::delete('/units/{id}', [AdminController::class, 'destroyUnit'])->name('admin.units.destroy');

    // Tenants
    Route::get('/tenants', [AdminController::class, 'tenants'])->name('admin.tenants');

    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::post('/bookings/{id}/approve', [AdminController::class, 'approveBooking'])->name('admin.bookings.approve');
    Route::post('/bookings/{id}/reject', [AdminController::class, 'rejectBooking'])->name('admin.bookings.reject');

    // Billings
    Route::get('/billings', [AdminController::class, 'billings'])->name('admin.billings');
    Route::get('/billings/create', [AdminController::class, 'createBilling'])->name('admin.billings.create');
    Route::post('/billings', [AdminController::class, 'storeBilling'])->name('admin.billings.store');

    // Complaints
    Route::get('/complaints', [AdminController::class, 'complaints'])->name('admin.complaints');
    Route::post('/complaints/{id}/status', [AdminController::class, 'updateComplaintStatus'])->name('admin.complaints.status');

    // Maintenance
    Route::get('/maintenance', [AdminController::class, 'maintenance'])->name('admin.maintenance');
    Route::post('/maintenance/{id}/status', [AdminController::class, 'updateMaintenanceStatus'])->name('admin.maintenance.status');
});
