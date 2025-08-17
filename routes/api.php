<?php

use App\Http\Controllers\Api\ResumeTemplate\ResumeTemplateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/generate/{id}/pdf',[ResumeTemplateController::class,'generatePdf']);
