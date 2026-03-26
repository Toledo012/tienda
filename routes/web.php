<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\EmployeeManagementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:cliente')->prefix('cliente')->name('client.')->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/carrito', [CartController::class, 'index'])->name('cart');
        Route::get('/productos', [ProductController::class, 'clientIndex'])->name('products.index');
    });

    Route::middleware('role:empleado,gerente')->prefix('empleado')->name('employee.')->group(function () {
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/solicitudes-compra', [PurchaseRequestController::class, 'index'])->name('purchase-requests.index');
    });

    Route::middleware('role:gerente')->prefix('gerente')->name('manager.')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/usuarios', [EmployeeManagementController::class, 'index'])->name('users.index');
        Route::get('/empleados/crear', [EmployeeManagementController::class, 'create'])->name('users.create');
        Route::post('/empleados', [EmployeeManagementController::class, 'store'])->name('users.store');
    });

    Route::middleware('role:empleado,gerente')->prefix('inventario')->name('inventory.')->group(function () {
        Route::resource('products', ProductController::class);
    });
});

require __DIR__.'/auth.php';
