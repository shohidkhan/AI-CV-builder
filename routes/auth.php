<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Web\Frontend\HomeController;
use App\Livewire\Auth\ConfirmPassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [HomeController::class, 'login'])->name('login');
});

Route::post('logout', App\Livewire\Actions\Logout::class)
    ->name('logout');
