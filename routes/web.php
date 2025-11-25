<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/welcome', 'welcome')->name('welcome');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/menu', 'menu')->name('menu');
    Route::get('/service', 'service')->name('service');
    Route::get('/reservation', 'reservation')->name('reservation');
    Route::get('/testimonial', 'testimonial')->name('testimonial');
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('staff', StaffController::class);
});