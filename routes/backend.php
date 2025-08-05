<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\UserController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Livewire\Dashboard\User\Index;
use App\Livewire\Dashboard\User\UsersIndex;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Route::controller(UserController::class)->name('admin.')->group(function () {
// });

Route::get('/users', UsersIndex::class)->name('user.index');
