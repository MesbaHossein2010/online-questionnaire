<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Form Routes
|--------------------------------------------------------------------------
*/
Route::prefix('/forms/{slug}')->group(function () {
    Route::get('/', fn() => view('submissions.intro'))->name('forms.intro');
    Route::get('/fill', fn() => view('submissions.fill'))->name('forms.fill');
    Route::post('/submit', fn() => 'submit')->name('forms.submit');
    Route::get('/thank-you', fn() => view('submissions.thankyou'))->name('forms.thankyou');
});


/*
|--------------------------------------------------------------------------
| FMU Auth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('/auth')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('/dashboard')->middleware('CheckAuth')->group(function () {

    Route::get('/', [FormController::class, "index"])->name('dashboard.index');

    // Forms
    Route::prefix('/forms')->group(function () {
        Route::get('/create', fn() => view('forms.create'))->name('dashboard.forms.create');
        Route::post('/store', fn() => 'store-form')->name('dashboard.forms.store');

        Route::get('/{id}/edit', fn() => view('forms.edit'))->name('dashboard.forms.edit');
        Route::post('/{id}/update', fn() => 'update-form')->name('dashboard.forms.update');
        Route::delete('/{id}', fn() => 'delete-form')->name('dashboard.forms.delete');
    });

    // Questions
    Route::prefix('/questions')->group(function () {
        Route::post('/{form_id}/add', fn() => 'add-question')->name('dashboard.questions.add');
        Route::post('/{qid}/update', fn() => 'update-question')->name('dashboard.questions.update');
        Route::delete('/{qid}', fn() => 'delete-question')->name('dashboard.questions.delete');
    });
});
