<?php

use App\Http\Controllers\Api\CMS\HomePageController;
use App\Http\Controllers\Api\CoverLetterController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\InterviewPreparationAssistantController;
use App\Http\Controllers\Api\Resume\ResumeCreateController;
use App\Http\Controllers\Api\Resume\ResumeTemplateController as ResumeResumeTemplateController;
use App\Http\Controllers\Api\SitesettingController;
use App\Http\Controllers\Api\SocialLinkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ResumeTemplate\ResumeTemplateController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

//SiteSetting Page
Route::controller(SitesettingController::class)->group(function () {
    Route::get('/site-settings', 'siteSettings');
});

//Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic-pages', 'dynamicPages');
    Route::get('/dynamic-pages/single/{slug}', 'single');
});

//Social Links
Route::controller(SocialLinkController::class)->group(function () {
    Route::get('/social-links', 'socialLinks');
});

//FAQ APIs
Route::controller(FaqController::class)->group(function () {
    Route::get('/faq/all', 'FaqAll');
});

//Homepage CMS APIs
Route::controller(HomePageController::class)->group(function () {
    Route::get('/cms/home-page', 'homePage');
});

// Resume Create APIs
Route::controller(ResumeCreateController::class)->group(function () {
    Route::post('/generate/{id}/pdf', 'generatePdf');
});

// Resume Template APIs
Route::controller(ResumeResumeTemplateController::class)->group(function () {
    Route::get('/resume-templates', 'showAllTemplates');
    Route::get('/resume-template/{id}', 'single');
});

// generate cover letter
Route::post('/generate-cover-letter', [CoverLetterController::class, 'generateCoverLetter'])->middleware('auth:sanctum');

// interview preparation assistant
Route::post('/interview-preparation-assistant', [InterviewPreparationAssistantController::class, 'generateInterviewPreparation'])->middleware('auth:sanctum');

Route::post('/ai-interviewer', [InterviewPreparationAssistantController::class, 'aiInterviewer'])->middleware('auth:sanctum');

Route::get('/linkedin-profile-optimizer', [CoverLetterController::class, 'linkedinProfileOptimizer'])->middleware('auth:sanctum');


