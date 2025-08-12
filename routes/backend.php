<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Livewire\Dashboard\CMS\AdminLoginSection;
use App\Livewire\Dashboard\CMS\HeroSection;
use App\Livewire\Dashboard\DynamicPage\DynamicPageCreateEdit;
use App\Livewire\Dashboard\DynamicPage\DynamicPageIndex;
use App\Livewire\Dashboard\FAQ\FaqCreateEdit;
use App\Livewire\Dashboard\FAQ\FAQIndex;
use App\Livewire\Dashboard\Settings\MailSetting;
use App\Livewire\Dashboard\Settings\ProfileSetting;
use App\Livewire\Dashboard\Settings\SystemSetting;
use App\Livewire\Dashboard\User\UsersIndex;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/users', UsersIndex::class)->name('user.index');

Route::get('/faqs', FAQIndex::class)->name('faqs.index');
Route::get('/faq/{id?}', FaqCreateEdit::class)->name('faqs.create.edit');

Route::get('/cms/hero-section', HeroSection::class)->name('cms.heroSection');

Route::get('/cms/admin-login-section', AdminLoginSection::class)->name('cms.adminLoginSection');

Route::get('/dynamic-pages', DynamicPageIndex::class)->name('dynamicPages.index');
Route::get('/dynamic-page/{id?}', DynamicPageCreateEdit::class)->name('dynamicPages.create.edit');

Route::get('/cms/profile-setting', ProfileSetting::class)->name('setting.profileSetting');

Route::get('/cms/system-setting', SystemSetting::class)->name('setting.systemSetting');

Route::get('/cms/mail-setting', MailSetting::class)->name('setting.mailSetting');


