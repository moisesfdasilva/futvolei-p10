<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::controller(ArticleController::class)->group(function() {
    Route::get('/', 'index');
    Route::get('/details/{id}', 'details');
});

// Route::get('/std', function () {
//     return view('stdMain');
// });

// Route::get('/std2', function () {
//     return view('stdDetails');
// });

Route::get('/stdnot', function () {
    return view('stdNotFound');
});

Route::get('/stdinit', function () {
    return view('stdInit');
});

Route::get('/stdreg', function () {
    return view('stdRegister');
});

Route::get('/stdtec', function () {
    return view('stdTechnicalSupport');
});

Route::get('/stdctt', function () {
    return view('stdContactUs');
});

Route::get('/stdpra', function () {
    return view('stdPractice');
});

Route::get('/stdcha', function () {
    return view('stdChampionship');
});

Route::get('/stdrnt', function () {
    return view('stdRent');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
