<?php
use App\Http\Controllers\Api\CMS\HomePageController;
use App\Http\Controllers\Api\CoverLetterController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DraftController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\InterviewPreparationAssistantController;
use App\Http\Controllers\Api\JobMatchController;
use App\Http\Controllers\Api\JobRoleController;
use App\Http\Controllers\Api\LinkedinProfileOptimizerController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\RecentActivityController;
use App\Http\Controllers\Api\Resume\ResumeCreateController;
use App\Http\Controllers\Api\Resume\ResumeTemplateController as ResumeResumeTemplateController;
use App\Http\Controllers\Api\SitesettingController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\SubscriptionPlanController;
use App\Models\Document;
use App\Models\RecentActivity;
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
Route::controller(ResumeCreateController::class)->middleware('auth:sanctum')->group(function () {
    Route::post('/generate/{id}/pdf', 'generatePdf');
    Route::post('/generate/{id}/pdf/app', 'generatePdfApp')->middleware('checkSubscription');
    Route::post('/save-resume', 'saveResume')->middleware('checkSubscription');
    Route::post("/export-resume/pdf", 'exportResumePdf')->middleware('checkSubscription');
});

// Resume Template APIs
Route::controller(ResumeResumeTemplateController::class)->group(function () {
    Route::get('/resume-templates', 'showAllTemplates');
    Route::get('/resume-template/{id}', 'single');

});

// generate cover letter
Route::post('/generate-cover-letter', [CoverLetterController::class, 'generateCoverLetter'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/saved-cover-letters', [CoverLetterController::class, 'savedCoverLetters'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/download-cover-letter', [CoverLetterController::class, 'downloadCoverLetter'])->middleware(['auth:sanctum', 'checkSubscription']);

// interview preparation assistant
Route::post('/interview-preparation-assistant', [InterviewPreparationAssistantController::class, 'generateInterviewPreparation'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/ai-interviewer', [InterviewPreparationAssistantController::class, 'aiInterviewer'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::get('/chat-history', [InterviewPreparationAssistantController::class, 'chatHistory'])->middleware('auth:sanctum');

// linkedin profile optimizer apis
Route::post('/linkedin-profile-optimizer', action: [LinkedinProfileOptimizerController::class, 'linkedinProfileOptimizer'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/download-linkedin-profile-summary', action: [LinkedinProfileOptimizerController::class, 'downloadLinkedinProfileSummary'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/save-linkedin-profile-summary', action: [LinkedinProfileOptimizerController::class, 'saveLinkedinProfileSummary'])->middleware(['auth:sanctum', 'checkSubscription']);


Route::post('/interview-question-draft',[DraftController::class,'store'])->middleware('auth:sanctum');
Route::get("/all-drafts",[DraftController::class,'index'])->middleware('auth:sanctum');
Route::get('/draft/{id}',[DraftController::class,'show'])->middleware('auth:sanctum');
Route::post('/delete-draft/{id}',[DraftController::class,'deleteDraft'])->middleware('auth:sanctum');

Route::get('/all-recent-activities',[RecentActivityController::class,'allRecentActivities'])->middleware('auth:sanctum');
Route::get('/all-recent-activities-app',[RecentActivityController::class,'allRecentActivitiesApp'])->middleware('auth:sanctum');


Route::controller(NotificationController::class)->middleware('auth:sanctum')->group(function(){
    Route::post('/update-email-notification','updateEmailNotification');
    Route::post('/update-notification','updateNotification');
    Route::post('/update-application-deadline','updateApplicationDeadline');
    Route::post('/update-interview-preparation','updateInterviewPreparation');
    Route::post('/update-expiring-subscription','updateExpiringSubscription');
    Route::get('/all-notifications','allNotifications');
    Route::post("/all-notification-read","allNotificationRead");
});

Route::get('/all-job-roles',[JobRoleController::class,'allJobRoles']);

Route::controller(DocumentController::class)->middleware('auth:sanctum')->group(function(){
    Route::get('/all-documents','allDocuments');
    Route::get("/all-documents-app","allDocumentsApp");
    Route::post('/delete-document/{id}','deleteDocument');
    Route::post('/export-document/{id}','exportDocument');
    Route::get('/view-document/{id}','viewDocument');
});


Route::controller(PaymentController::class)->middleware('auth:sanctum')->group(function(){
    Route::post('/subscription-plan/{id}/payment','subscriptionPlanPayment');

});
Route::get("/subscription-plan/{id}",[PaymentController::class,'subscriptionPlan']);

Route::get("/subscription-plans",[SubscriptionPlanController::class,'allSubscriptionPlans']);

Route::get('paypal-payment-success',[PaymentController::class,'paypalPaymentSuccess'])->name('payments.paypal.success');
Route::get('paypal-payment-cancel',[PaymentController::class,'paypalPaymentCancel'])->name('payments.cancel');

Route::get('/stripe-success', [PaymentController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('/stripe-cancel', [PaymentController::class, 'stripeCancel'])->name('stripe.cancel');


// Job matching apis
Route::post('/job-matching', [JobMatchController::class, 'jobMatching'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/apply-changes', [JobMatchController::class, 'applyChanges'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/apply-changes-save', [JobMatchController::class, 'applyChangesSave'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/export-apply-changes', [JobMatchController::class, 'applyChangesExportPdf'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post('/apply-changes-app/{id}', [JobMatchController::class, 'applyChangesApp'])->middleware(['auth:sanctum', 'checkSubscription']);
Route::post("/cancel-subscription", [PaymentController::class, 'cancelSubscription'])->middleware(['auth:sanctum', 'checkSubscription']);

Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook']);


