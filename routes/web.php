<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\FoodController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FoodController::class, 'index'])->name('menu.index');

Route::prefix(config('snacker.admin_path'))->name('admin.')->group(function () {
    Route::get('/login', [AdminMenuController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminMenuController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminMenuController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminMenuController::class, 'index'])->name('menus.index');
        Route::post('/menus', [AdminMenuController::class, 'store'])->name('menus.store');
        Route::put('/menus/{menu}', [AdminMenuController::class, 'update'])->name('menus.update');
        Route::patch('/menus/{menu}/toggle', [AdminMenuController::class, 'toggle'])->name('menus.toggle');
        Route::delete('/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('menus.destroy');
    });
});
