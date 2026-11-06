<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    function getCategoryTasks($catId)
    {
        $category = Category::findOrFail($catId);
        $tasks = $category->tasks;
        return response()->json($tasks, 200);
    }
}
