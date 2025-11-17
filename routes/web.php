<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    // return view('welcome');
});

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // User pages
    Route::get('/forms', [PageController::class, 'forms']);
    Route::get('/forms/{id}', [PageController::class, 'formDetail']);
    Route::get('/submissions', [PageController::class, 'submissions']);
    Route::get('/submissions/{id}', [PageController::class, 'submissionDetail']);
    Route::post('/forms/{formId}/submissions', [PageController::class, 'formstore']);
    // Payments
    Route::post('/submissions/{submissionId}/payments/initiate', [PaymentController::class, 'initiate']);
    // Webhooks - don't require auth, provider will POST
    Route::post('/payments/webhook/{provider}', [PaymentController::class, 'providerCallback']);
    // Admin pages
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/forms', [PageController::class, 'adminForms']);
        Route::get('/admin/forms/create', [PageController::class, 'createForm']);
        Route::post('/admin/forms/create', [PageController::class, 'saveCreateForm']);
        Route::get('/admin/submissions', [PageController::class, 'adminSubmissions']);
        Route::get('/admin/payments', [PageController::class, 'adminPayments']);
    });
});
