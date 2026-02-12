<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Guest login
Route::post('/guest-login', [App\Http\Controllers\GuestLoginController::class, 'login'])
    ->middleware('guest')
    ->name('guest.login');

require __DIR__.'/settings.php';

// Mobile camera example pages (NativePHP)
Route::view('camera', 'pages.camera')->name('camera.index');
Route::view('camera/photo', 'pages.camera_photo')->name('camera.photo');
Route::view('camera/video', 'pages.camera_video')->name('camera.video');
Route::view('camera/gallery', 'pages.camera_gallery')->name('camera.gallery');
