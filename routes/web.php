<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// 1. PUBLIC ROUTES (Tanpa Login)
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// 2. PROTECTED ROUTES (Semua yang sudah Login)
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- KHUSUS ROLE: ADMIN ---
    Route::middleware(['role:admin'])->group(function () {

        // Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');

        // Users Management
        Route::get('/users/admin', [UserController::class, 'indexAdmin'])->name('users.admin');
        Route::get('/users/operator', [UserController::class, 'indexOperator'])->name('users.operator');
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export'); // Route Export
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit'); // Route Edit
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update'); // Route Update
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Items Management
        Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');
        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');
        Route::get('/items/{id}/lending-detail', [ItemController::class, 'showLendingDetail'])->name('items.lending.detail');
    });

    // --- KHUSUS ROLE: STAFF / OPERATOR ---
    // --- KHUSUS ROLE: STAFF / OPERATOR ---
Route::middleware(['role:staff'])->group(function () {

    // Items
    Route::get('/staff/items', [ItemController::class, 'index'])->name('item.index');
    Route::get('/staff/items/export', [ItemController::class, 'export'])->name('item.export');

    // Lending - PINDAHKAN EXPORT KE ATAS
    Route::get('/lending/export', [LendingController::class, 'export'])->name('lending.export'); // <-- Taruh di sini
    Route::get('/lending', [LendingController::class, 'index'])->name('lending.index');
    Route::post('/lending', [LendingController::class, 'store'])->name('lending.store');
    Route::patch('/lending/{id}/return', [LendingController::class, 'returnItem'])->name('lending.return');
    Route::delete('/lending/{id}', [LendingController::class, 'destroy'])->name('lending.destroy');
});

}); // Akhir Middleware Auth
