<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::controller(ArticleController::class)->group(function() {
    Route::redirect('/', '/home');
    Route::get('/home', 'index');
    Route::get('/details/{id}', 'details');
});

Route::controller(ArticleController::class)->group(function() {
    Route::get('/practice', 'practice');
    Route::get('/champ', 'championship');
    Route::get('/rent', 'rent');
    Route::get('/support', 'support');
    Route::get('/login', 'login');
    Route::get('/register', 'register');
    Route::get('/contact', 'contact');
});
