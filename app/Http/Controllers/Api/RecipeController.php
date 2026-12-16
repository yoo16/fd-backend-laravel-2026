<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecipeController extends Controller
{

    public function index()
    {
        return "API レシピ一覧";
    }

    public function show(int $id)
    {
        return "API のレシピ詳細: {$id}";
    }
}
