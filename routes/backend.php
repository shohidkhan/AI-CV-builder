<?php

use App\Livewire\Dashboard\Category\Category;
use App\Livewire\Dashboard\Category\CategoryEdit;
use App\Livewire\Dashboard\CMS\CoverLetter;
use App\Livewire\Dashboard\CMS\CreateResume;
use App\Livewire\Dashboard\CMS\Interview;
use App\Livewire\Dashboard\CMS\JobMatch;
use App\Livewire\Dashboard\CMS\LinkedinProfile;
use App\Livewire\Dashboard\JobRole\JobRoleCreateEdit;
use App\Livewire\Dashboard\JobRole\JobRoleIndex;
use App\Livewire\Dashboard\OpenAiCredentials\OpenAiCredentials;
use App\Livewire\Dashboard\PaypalCredentials\PaypalCredentials;
use App\Livewire\Dashboard\StripeCredentials\StripeCredentials;
use App\Livewire\Dashboard\Subscribers\Subscribers;
use App\Livewire\Dashboard\SubscriptionPlan\SubscriptionPlan;
use App\Livewire\Dashboard\SubscriptionPlan\SubscriptionPlanCreateEdit;
use App\Livewire\Dashboard\SubscriptionPlan\SubscriptionPlanIndex;
use App\Models\JobRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\Settings\SocialMediaController;
use App\Livewire\Dashboard\CMS\AdminLoginSection;
use App\Livewire\Dashboard\CMS\HeroSection;
use App\Livewire\Dashboard\DynamicPage\DynamicPageCreateEdit;
use App\Livewire\Dashboard\DynamicPage\DynamicPageIndex;
use App\Livewire\Dashboard\FAQ\FaqCreateEdit;
use App\Livewire\Dashboard\FAQ\FAQIndex;
use App\Livewire\Dashboard\ResumeTemplate\ResumeTemplateCreateEdit;
use App\Livewire\Dashboard\ResumeTemplate\ResumeTemplateIndex;
use App\Livewire\Dashboard\Settings\MailSetting;
use App\Livewire\Dashboard\Settings\ProfileSetting;
use App\Livewire\Dashboard\Settings\SystemSetting;
use App\Livewire\Dashboard\SocialMedia\SocialMediaCreateEdit;
use App\Livewire\Dashboard\SocialMedia\SocialMediaIndexComponent;
use App\Livewire\Dashboard\User\UsersIndex;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/users', UsersIndex::class)->name('user.index');

Route::get('/faqs', FAQIndex::class)->name('faqs.index');
Route::get('/faq/{id?}', FaqCreateEdit::class)->name('faqs.create.edit');

Route::get('/cms/hero-section', HeroSection::class)->name('cms.heroSection');
Route::get('/cms/admin-login-section', AdminLoginSection::class)->name('cms.adminLoginSection');
Route::get('/profile-setting', ProfileSetting::class)->name('setting.profileSetting');
Route::get('/cms/system-setting', SystemSetting::class)->name('setting.systemSetting');
Route::get('/cms/mail-setting', MailSetting::class)->name('setting.mailSetting');
Route::get("/create-resume",CreateResume::class)->name('create.resume');
Route::get("/cover-letter",CoverLetter::class)->name('cover.letter');
Route::get("/interview",Interview::class)->name('interview');
Route::get("/job-match",JobMatch::class)->name('job.match');
Route::get("/linkedin-profile",LinkedinProfile::class)->name('linkedin.profile');

Route::get('/dynamic-pages', DynamicPageIndex::class)->name('dynamicPages.index');
Route::get('/dynamic-page/{id?}', DynamicPageCreateEdit::class)->name('dynamicPages.create.edit');

Route::get("/category",Category::class)->name('category.index');
Route::get("/category/{id?}",CategoryEdit::class)->name('category.edit');

Route::get('/social-medias', SocialMediaIndexComponent::class)->name('setting.socialMedia');
Route::get('/social-media/{id?}', SocialMediaCreateEdit::class)->name('socialMedia.create.edit');


Route::get('/resume-templates', ResumeTemplateIndex::class)->name('resumeTemplate.index');
Route::get('/resume-template/{id?}', ResumeTemplateCreateEdit::class)->name('resumeTemplate.create.edit');

Route::get('/job-roles', JobRoleIndex::class)->name('job-role.index');
Route::get('/job-role/{id?}', JobRoleCreateEdit::class)->name('job-role.create.edit');


Route::get('/stripe-credentials',StripeCredentials::class)->name('stripe.credentials');
Route::get('/paypal-credentials',PaypalCredentials::class)->name('paypal.credentials');
Route::get('/openai-credentials', OpenAiCredentials::class)->name('openai.credentials');

Route::get('/subscription-plans', SubscriptionPlanIndex::class)->name('subscription.plan');
Route::get('/subscription-plan/{id?}', SubscriptionPlanCreateEdit::class)->name('subscription.plan.create.edit');


Route::get('/subscribers',Subscribers::class)->name('subscribers');


