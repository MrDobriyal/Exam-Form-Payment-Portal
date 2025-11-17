<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\PaymentController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/', [AuthController::class, 'login']);


Route::group(['middleware' => 'auth:api'], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/me', [AuthController::class, 'me']);

    // Forms - public list + admin CRUD
    Route::get('/forms', [FormController::class, 'index']);
    Route::get('/forms/{id}', [FormController::class, 'show']);

    // admin
    Route::group(['middleware' => 'role:admin'], function () {
        Route::post('/forms', [FormController::class, 'store']);
        Route::put('/forms/{id}', [FormController::class, 'update']);
        Route::delete('/forms/{id}', [FormController::class, 'destroy']);
    });

    // Submissions
    Route::post('/forms/{formId}/submissions', [SubmissionController::class, 'store']);
    Route::get('/submissions', [SubmissionController::class, 'index']);
    Route::get('/submissions/{id}', [SubmissionController::class, 'show']);

    // Payments
    Route::post('/submissions/{submissionId}/payments/initiate', [PaymentController::class, 'initiate']);
    // Webhooks - don't require auth, provider will POST
    Route::post('/payments/webhook/{provider}', [PaymentController::class, 'providerCallback']);

    // new for submissions
    Route::get('/submissions/{id}/receipts', [SubmissionController::class, 'listSubmissionReceipts']);
    Route::get('/submissions/{submission_id}/receipts/{payment_id}', [SubmissionController::class, 'downloadSubmissionReceipt']);
});

Route::middleware(['auth:api'])->group(function () {
    // Protected routes go here

});

Route::middleware(['auth:api', 'role:admin'])->group(function () {

});