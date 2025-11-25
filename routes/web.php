<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UploadController;  
use App\Http\Controllers\UserController;
use App\Models\Upload;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $uploads = Upload::all();
    $users = User::all();
    
    return view('dashboard', compact('uploads', 'users'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Route logout
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Upload file - PASTIKAN TIDAK ADA TYPO DI SINI
    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
    Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])->name('upload.destroy');
    Route::get('/upload/{upload}/edit', [UploadController::class, 'edit'])->name('upload.edit');
    Route::put('/upload/{upload}', [UploadController::class, 'update'])->name('upload.update');


    // hapus user
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

require __DIR__.'/auth.php';