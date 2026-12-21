<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GroupeController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Toutes les routes de l'administrateur : /admin/...  (réservées au rôle "admin")
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('users', UserController::class)->except('show');
Route::resource('groupes', GroupeController::class)
    ->only(['index', 'store', 'edit', 'update', 'destroy']);    
Route::resource('modules', ModuleController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
});
