<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\RecipeController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);

Route::get('/admin/recipes', [RecipeController::class, 'index']);
Route::get('/admin/recipes/{id}', [RecipeController::class, 'show']);