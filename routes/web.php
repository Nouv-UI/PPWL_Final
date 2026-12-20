<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('portfolio.home'))->name('home');
Route::get('/about', fn () => view('portfolio.about'))->name('about');
Route::get('/education', fn () => view('portfolio.education'))->name('education');
Route::get('/projects', fn () => view('portfolio.projects'))->name('projects');

Route::prefix('post')->name('post.')->group(function () {
    Route::resource('projects', ProjectController::class)->only(['index', 'create', 'store', 'show']);
});
