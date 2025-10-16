<?php

use App\Http\Controllers\Admin\FormController;
use App\Http\Controllers\PublicFormController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicFormController::class, 'index'])->name('home');
Route::get('/forms', [PublicFormController::class, 'index'])->name('public.forms.index');
Route::get('/forms/{form}', [PublicFormController::class, 'show'])->name('public.forms.show');
Route::post('/forms/{form}', [PublicFormController::class, 'submit'])->name('public.forms.submit');
Route::get('/forms/{form}/thank-you', [PublicFormController::class, 'thankYou'])->name('public.forms.thank-you');

// Remove locale routes - comment out or delete these lines
// Route::post('/set-locale/{locale}', [LocaleController::class, 'setLocale'])->name('set-locale');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes (protected by auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/forms', [FormController::class, 'index'])->name('forms.index');
    Route::get('/forms/create', [FormController::class, 'create'])->name('forms.create');
    Route::post('/forms', [FormController::class, 'store'])->name('forms.store');
    Route::get('/forms/{form}/analysis', [FormController::class, 'analysis'])->name('forms.analysis');
    Route::get('/forms/{form}/download-pdf', [FormController::class, 'downloadPdf'])->name('forms.download-pdf');
    Route::get('/forms/{form}/download-csv', [FormController::class, 'downloadCsv'])->name('forms.download-csv');
});