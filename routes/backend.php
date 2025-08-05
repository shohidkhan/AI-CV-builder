<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\UserController;
use App\Http\Controllers\Web\Backend\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::controller(UserController::class)->name('admin.')->group(function () {
    Route::get('/users', 'index')->name('user.index');
});
