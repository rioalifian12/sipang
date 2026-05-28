<?php

use App\Exports\UserExport;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/settings', [UserController::class, 'settings']);
    Route::put('/dashboard/settings', [UserController::class, 'updateSetting']);
    Route::resource('/dashboard/loans', LoanController::class);
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::resource('/dashboard/users', UserController::class);
    Route::resource('/dashboard/items', ItemController::class);
    Route::resource('/dashboard/categories', CategoryController::class);

    Route::get('/users/export', [UserController::class, 'export']);
    Route::get('/items/export', [ItemController::class, 'export']);
    Route::get('/loans/export', [LoanController::class, 'export']);

    Route::post('/items/import', [ItemController::class, 'import']);
});

