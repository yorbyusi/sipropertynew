<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

// Protected Admin Routes
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // Units
    Route::get('/units', [AdminController::class, 'units']);
    Route::get('/units/create', [AdminController::class, 'createUnit']);
    Route::post('/units', [AdminController::class, 'storeUnit']);
    Route::get('/units/{id}/edit', [AdminController::class, 'editUnit']);
    Route::put('/units/{id}', [AdminController::class, 'updateUnit']);
    Route::delete('/units/{id}', [AdminController::class, 'destroyUnit']);

    // Tenants
    Route::get('/tenants', [AdminController::class, 'tenants']);

    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings']);
    Route::post('/bookings/{id}/approve', [AdminController::class, 'approveBooking']);
    Route::post('/bookings/{id}/reject', [AdminController::class, 'rejectBooking']);

    // Billings
    Route::get('/billings', [AdminController::class, 'billings']);
    Route::get('/billings/create', [AdminController::class, 'createBilling']);
    Route::post('/billings', [AdminController::class, 'storeBilling']);

    // Complaints
    Route::get('/complaints', [AdminController::class, 'complaints']);
    Route::post('/complaints/{id}/status', [AdminController::class, 'updateComplaintStatus']);

    // Maintenance
    Route::get('/maintenance', [AdminController::class, 'maintenance']);
    Route::post('/maintenance/{id}/status', [AdminController::class, 'updateMaintenanceStatus']);
});
