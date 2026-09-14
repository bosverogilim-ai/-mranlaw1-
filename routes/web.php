<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\CaseDocumentController;
use App\Http\Controllers\CaseNoteController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LawyerDirectoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SlotController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/about', 'pages.about')->name('pages.about');
Route::get('/contact', [ContactController::class, 'show'])->name('pages.contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('pages.contact.submit');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');
Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::get('/attorneys', [LawyerDirectoryController::class, 'index'])->name('attorneys.index');
Route::get('/attorneys/{user}', [LawyerDirectoryController::class, 'show'])->name('attorneys.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/cases', [CaseController::class, 'index'])->name('cases.index');
    Route::get('/cases/create', [CaseController::class, 'create'])->name('cases.create');
    Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');
    Route::get('/cases/{legalCase}', [CaseController::class, 'show'])->name('cases.show');
    Route::patch('/cases/{legalCase}/status', [CaseController::class, 'updateStatus'])->name('cases.status.update');
    Route::patch('/cases/{legalCase}/assign', [CaseController::class, 'assign'])->name('cases.assign');
    Route::post('/cases/{legalCase}/documents', [CaseDocumentController::class, 'store'])->name('cases.documents.store');
    Route::get('/cases/{legalCase}/documents/{document}', [CaseDocumentController::class, 'download'])->name('cases.documents.download');
    Route::delete('/cases/{legalCase}/documents/{document}', [CaseDocumentController::class, 'destroy'])->name('cases.documents.destroy');
    Route::post('/cases/{legalCase}/notes', [CaseNoteController::class, 'store'])->name('cases.notes.store');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status.update');

    Route::get('/slots', [SlotController::class, 'index'])->name('slots.index');
    Route::post('/slots', [SlotController::class, 'store'])->name('slots.store');
    Route::delete('/slots/{slot}', [SlotController::class, 'destroy'])->name('slots.destroy');

    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
});
