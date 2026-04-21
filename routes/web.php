<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DTSController;

Route::get('/', [DTSController::class, 'index'])->name('home');

Route::get('/about-us', [DTSController::class, 'about'])->name('about');

Route::get('/services', [DTSController::class, 'services'])->name('services');

Route::get('/services/{id}', [DTSController::class, 'getAservice'])->name('getAservice');

Route::get('/contact-us', [DTSController::class, 'contact'])->name('contact');

Route::get('/blog', [DTSController::class, 'blog'])->name('blog');

Route::get('/blog/{id}', [DTSController::class, 'getAblog'])->name('getAblog');

Route::post('/contactUs', [DTSController::class, 'contactUs'])->name('contactUs');
