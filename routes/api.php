<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;


Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function()
{
Route::prefix('profile')->group(function(){
Route::post('', [ProfileController::class, 'store']);
Route::get('/{id}', [ProfileController::class, 'show']);
Route::put('/{id}', [ProfileController::class, 'update']);
});


Route::get('user', [UserController::class, 'GetUser']);
Route::get('user/{id}/profile', [UserController::class, 'getProfile']);
Route::get('user/{id}/tasks', [UserController::class, 'getUserTasks']);

Route::apiResource('tasks',TasksController::class);
Route::get('task/all',[TasksController::class,'getAllTasks'])->middleware('CheckUser');
Route::get('task/ordered', [TasksController::class, 'getTasksByPriority']);

Route::post('task/{id}/favorite', [TasksController::class, 'addToFavorites']);
Route::delete('task/{id}/favorite',[TasksController::class,'removeFromFavorites']);
Route::get('task/favorites',[TasksController::class,'getFavoriteTasks']);

Route::get('tasks/{id}/user', [TasksController::class, 'getTaskUser']);
Route::post('tasks/{taskId}/categories',[TasksController::class,'addCategoriesToTask']);
Route::get('tasks/{taskId}/categories',[TasksController::class,'getTaskCategories']);

});