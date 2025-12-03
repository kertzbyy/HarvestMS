<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;


    // Login (first page)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
    Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
    Route::post('/register', [AuthController::class, 'register'])->middleware('guest');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
    Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [HarvestController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [HarvestController::class, 'index']);

    // Harvest form
    Route::get('/harvestform', [HarvestController::class, 'create'])->name('harvestform.create');
    Route::post('/harvestform', [HarvestController::class, 'store'])->name('harvestform.store');

    // Inventory
    Route::get('/inventory', [HarvestController::class, 'inventory'])->name('inventory.index');
    Route::post('/inventory', [HarvestController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{id}', [HarvestController::class, 'destroy'])->name('inventory.destroy');

    // Show a single inventory item
    Route::get('/harvest/{id}', [HarvestController::class, 'show'])->name('inventory.show');

    // Staff CRUD
    Route::resource('staff', StaffController::class);

    // Admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::put('/admin/update', [AdminController::class, 'update'])->name('admin.update');

    Route::get('/harvest/{id}/download-pdf', [HarvestController::class, 'downloadPDF'])->name('harvest.downloadPDF');
});
