<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\SeoController;
use App\Http\Controllers\Web\Backend\BlogController;
use App\Http\Controllers\Web\Backend\UserController;
use App\Http\Controllers\Web\Backend\OrderController;
use App\Http\Controllers\Web\Backend\ScriptController;
use App\Http\Controllers\Web\Backend\ContestController;
use App\Http\Controllers\Web\Backend\ProductController;
use App\Http\Controllers\Web\Backend\CMS\HomeController;
use App\Http\Controllers\Web\Backend\PreorderController;
use App\Http\Controllers\Web\Backend\ShippingController;
use App\Http\Controllers\Web\Backend\CMS\AboutController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\TestimonialController;
use App\Http\Controllers\Web\Backend\PhotoGalleryController;
use App\Http\Controllers\Web\Backend\PreorderMailController;
use App\Http\Controllers\Web\Backend\CMS\ContestRewardController;
use App\Http\Controllers\Api\PreOrderController as ApiPreOrderController;
use App\Http\Controllers\Web\Backend\AffiliateProgramController;
use App\Http\Controllers\Web\Backend\CKEditorUploadController;
use App\Http\Controllers\Web\Backend\CouponSubscriptionController;
use App\Http\Controllers\Web\Backend\CuponController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::controller(UserController::class)->name('admin.')->group(function () {
    Route::get('/users', 'index')->name('user.index');
});
