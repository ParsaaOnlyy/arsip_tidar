<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AdminAuthController;

// LOGIN ROUTES
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ADMIN PROTECTED ROUTES
Route::middleware('auth:admin')->group(function () {

    Route::get('/admin/dashboard', [DocumentController::class, 'index'])->name('documents.index');

    Route::get('/upload', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/upload', [DocumentController::class, 'store'])->name('documents.upload');
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/download/{document}', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/preview/{id}', [DocumentController::class, 'preview'])
    ->name('documents.preview');

});

// PUBLIC LANDING PAGE (opsional)
Route::get('/', function () {
    return redirect()->route('admin.login');
});
