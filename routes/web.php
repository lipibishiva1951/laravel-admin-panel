<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\AdminUserController;


Route::get('/', function () {
    return view('welcome');
});


/* ---------- LOGIN ROUTES ---------- */
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

/* ---------- DASHBOARD ROUTES ---------- */
Route::middleware(['auth'])->group(function () {

    Route::get('/super/dashboard', fn() => view('super.dashboard'))->name('super.dashboard')->middleware('role:super_admin');

    Route::middleware(['auth', 'role:super_admin'])->get(
        '/super/admin_management',
        [AdminUserController::class, 'index']
    )->name('super.admin_management');


    Route::get('/super/subscription_management', fn() => view('super.subscription_management'))
        ->name('super.subscription_management')
        ->middleware('role:super_admin');

    Route::get('/super/payment_tracking', fn() => view('super.payment_tracking'))
        ->name('super.payment_tracking')
        ->middleware('role:super_admin');

    Route::get('/super/reports', fn() => view('super.reports'))
        ->name('super.reports')
        ->middleware('role:super_admin');

    Route::get('/super/system _settings', fn() => view('super.system _settings'))
        ->name('super.system _settings')
        ->middleware('role:super_admin');




    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))
        ->name('admin.dashboard')
        ->middleware('role:admin');

    Route::get('/admin/vehicle_management', fn() => view('admin.vehicle_management'))
        ->name('admin.vehicle_management')
        ->middleware('role:admin');

    Route::get('/admin/trip_management', fn() => view('admin.trip_management'))
        ->name('admin.trip_management')
        ->middleware('role:admin');

    Route::get('/admin/fuel _reports', fn() => view('admin.fuel _reports'))
        ->name('admin.fuel _reports')
        ->middleware('role:admin');

    Route::get('/admin/maintenance_reports', fn() => view('admin.maintenance_reports'))
        ->name('admin.maintenance_reports')
        ->middleware('role:admin');

    Route::get('/admin/driver_expenses', fn() => view('admin.driver_expenses'))
        ->name('admin.driver_expenses')
        ->middleware('role:admin');

    Route::get('/admin/reports _& _export', fn() => view('admin.reports _& _export'))
        ->name('admin.reports _& _export')
        ->middleware('role:admin');

    Route::get('/admin/admin _profile', fn() => view('admin.admin _profile'))
        ->name('admin.admin _profile')
        ->middleware('role:admin');

    Route::get('/admin/admin _profile', fn() => view('admin.admin _profile'))
        ->name('admin.admin _profile')
        ->middleware('role:admin');


    Route::get('/driver/management', fn() => view('driver.management'))
        ->name('admin.driver_management')
        ->middleware('role:driver');




    Route::get('/driver/dashboard', fn() => view('driver.dashboard'))
        ->name('driver.dashboard')
        ->middleware('role:driver');

    Route::get('/driver/trip_entry', fn() => view('driver.trip_entry'))
        ->name('admin.trip_entry')
        ->middleware('role:driver');

    Route::get('/driver/fuel_entry', fn() => view('driver.fuel_entry'))
        ->name('admin.fuel_entry')
        ->middleware('role:driver');


    Route::get('/driver/Maintenance_entry', fn() => view('driver.Maintenance_entry'))
        ->name('admin.Maintenance_entry')
        ->middleware('role:driver');

    Route::get('/driver/Food_entry', fn() => view('driver.Food_entry'))
        ->name('admin.Food_entry')
        ->middleware('role:driver');

    Route::get('/driver/Other_expenses', fn() => view('driver.Other_expenses'))
        ->name('admin.Other_expenses')
        ->middleware('role:driver');

    Route::get('/driver/Driver_profile', fn() => view('driver.Driver_profile'))
        ->name('admin.Driver_profile')
        ->middleware('role:driver');
});

//Admin Route



Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->group(function () {

    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/addForm', [AdminUserController::class, 'addForm'])->name('admin.users.addForm');
    Route::post('/users/store', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::post('/users/{id}/update', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{id}/status', [AdminUserController::class, 'changeStatus'])->name('admin.users.status');
});
