<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('portfolio.home'))->name('home');
Route::get('/about', fn () => view('portfolio.about'))->name('about');
Route::get('/education', fn () => view('portfolio.education'))->name('education');
Route::get('/projects', fn () => view('portfolio.projects'))->name('projects');
