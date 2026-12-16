<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);

Route::get('/admin/recipes', function () {
    return "管理者用レシピページ";
});

Route::get('/admin/recipes/{id}', function (int $id) {
    return "管理者用レシピ詳細ページ: id = {$id}";
});