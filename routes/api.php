<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TechnologyController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:portfolio-api')->name('api.')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/technologies', [TechnologyController::class, 'index'])->name('technologies.index');
});
