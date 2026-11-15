<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SubmissionController;
use App\Models\Form;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Groups
|--------------------------------------------------------------------------
|
| Public routes: forms/{unique_link}/fill and form submissions
| Auth routes: login, logout
| Dashboard routes: forms, questions, analytics, submissions (CheckAuth)
|
| Rate limiters registered in AppServiceProvider boot.
*/

/*
|--------------------------------------------------------------------------
| Public routes (no auth required)
|--------------------------------------------------------------------------
*/
Route::get('/forms/create', [FormController::class, 'create'])->middleware('CheckAuth')->name('dashboard.forms.create');
Route::get('/forms/{unique_link}', [FormController::class, 'publicShow'])
    ->where('unique_link', 'form-[0-9]+-.+-[A-Za-z0-9]+')
    ->middleware('throttle:public-form-view')
    ->name('forms.public.show');
Route::get('/forms/{unique_link}/fill', [SubmissionController::class, 'publicFill'])
    ->where('unique_link', 'form-[0-9]+-.+-[A-Za-z0-9]+')
    ->middleware('throttle:public-form-view')
    ->name('forms.fill');
Route::post('/forms/{unique_link}/submit', [SubmissionController::class, 'publicSubmit'])
    ->where('unique_link', 'form-[0-9]+-.+-[A-Za-z0-9]+')
    ->middleware('throttle:public-form')
    ->name('forms.submit');
Route::get('/forms/{unique_link}/thankyou', [SubmissionController::class, 'thankyou'])
    ->where('unique_link', 'form-[0-9]+-.+-[A-Za-z0-9]+')
    ->name('forms.thankyou');

/*
|--------------------------------------------------------------------------
| Auth routes (rate limited)
|--------------------------------------------------------------------------
*/
Route::middleware(['throttle:auth'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/check-auth', [AuthController::class, 'checkAuth'])->name('check-auth');
Route::get('/user', [AuthController::class, 'user'])->name('user');

/*
|--------------------------------------------------------------------------
| Email verification routes (no auth required)
|--------------------------------------------------------------------------
*/
Route::get('/verify-email/show', [AuthController::class, 'showVerifyPage'])->name('verify.email.show');
Route::get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('verify.email');

/*
|--------------------------------------------------------------------------
| Dashboard routes (CheckAuth middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['CheckAuth', 'VerifiedEmail'])->group(function () {
    // Forms
    Route::get('/dashboard', [FormController::class, 'index'])->name('dashboard.index');
    Route::get('/forms', [FormController::class, 'index'])->name('dashboard.forms');
    Route::post('/forms', [FormController::class, 'store'])->name('dashboard.forms.store');
    Route::put('/forms/{id}', [FormController::class, 'update'])->name('dashboard.forms.update');
    Route::delete('/forms/{id}', [FormController::class, 'destroy'])->name('dashboard.forms.destroy');
    Route::get('/forms/{id}', [FormController::class, 'show'])->name('dashboard.forms.show');
    Route::get('/forms/{id}/edit', [FormController::class, 'edit'])->name('dashboard.forms.edit');
    Route::get('/forms/{form_id}/submissions', [SubmissionController::class, 'index'])->name('dashboard.submissions');

    // Questions
    Route::post('/forms/{form_id}/questions', [QuestionController::class, 'store'])->name('dashboard.questions.store');
    Route::put('/questions/{question_id}', [QuestionController::class, 'update'])->name('dashboard.questions.update');
    Route::delete('/questions/{question_id}', [QuestionController::class, 'destroy'])->name('dashboard.questions.destroy');
    Route::get('/questions/{question_id}/duplicate', [QuestionController::class, 'duplicate'])->name('dashboard.questions.duplicate');
    Route::post('/questions/{question_id}/duplicate', [QuestionController::class, 'duplicate'])->name('dashboard.questions.duplicate.post');
    Route::get('/questions/{question_id}/move', [QuestionController::class, 'move'])->name('dashboard.questions.move');
    Route::post('/questions/{question_id}/move', [QuestionController::class, 'move'])->name('dashboard.questions.move.post');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('dashboard.analytics');
    Route::get('/analytics/{form_id}', [AnalyticsController::class, 'show'])->name('dashboard.analytics.show');
    Route::get('/analytics/{form_id}/export', [AnalyticsController::class, 'export'])->name('dashboard.analytics.export');

    // Submissions
    Route::get('/submissions/{submission_id}', [SubmissionController::class, 'show'])->name('dashboard.submissions.show');
    Route::delete('/submissions/{submission_id}', [SubmissionController::class, 'destroy'])->name('dashboard.submissions.destroy');
});
