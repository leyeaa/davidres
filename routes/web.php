<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GeneralController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [GeneralController::class, 'index']);

Route::get('/about', [GeneralController::class, 'about']);

Route::get('/tutoring-model', [GeneralController::class, 'model']);

Route::get('/book-a-session', [GeneralController::class, 'register'])->name('register');

Route::get('/testimonial', [GeneralController::class, 'testimonial']);

Route::get('/contact-us', [ContactController::class, 'contact']);

Route::post('/send-feedback', [ContactController::class, 'feedback'])->name('send.feedback');
