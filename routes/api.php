<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Models\Task;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware as ControllersMiddleware;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Routes;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('tasks', [TaskController::class, 'store']);
// Route::get('tasks', [TaskController::class, 'index']);
// Route::get('tasks/{id}', [TaskController::class, 'show']);
// Route::put('tasks/{id}', [TaskController::class, 'update']);
// Route::delete('tasks/{id}', [TaskController::class, 'destroy']);


//AUTHENTICATION
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    //TASKS
    Route::get('tasks/ordered/{order}', [TaskController::class, 'getTasksByPriority']);
    Route::apiResource('tasks', TaskController::class);

    //FAVOURITES
    Route::post('task/favourites/{id}', [TaskController::class, 'addToFavourites']);
    Route::delete('task/favourites/{id}', [TaskController::class, 'deleteFromFavourites']);
    Route::get('task/favourites', [TaskController::class, 'getFavourites']);

    Route::get('task/all', [TaskController::class, 'getAllTasks'])->middleware('CheckUser');

    Route::get('task/{id}/user', [TaskController::class, 'getTaskUser']);



    //PROFILES
    Route::prefix('profiles')->group(function () {
        Route::apiResource('', ProfileController::class)->except(['destroy']);
        Route::delete('', [ProfileController::class, 'destroy']);
        Route::get('user/profile', [UserController::class, 'getProfile']);
    });
    //USERS
    Route::get('user/{id}/tasks', [UserController::class, 'getUserTasks']);
    Route::get('user/data', [UserController::class, 'getUser']);



    //CATEGORIES

    Route::prefix('task')->group(function () {
        Route::post('/{taskId}/categories', [TaskController::class, 'addcategoriesToTask']);
        Route::get('/{taskId}/categories', [TaskController::class, 'getTaskCategories']);
    });

    Route::get('category/{categoryId}/tasks', [CategoryController::class, 'getCategoryTasks']);
});
