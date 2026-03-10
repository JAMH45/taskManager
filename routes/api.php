<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TaskController;

Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}/tasks', [UserController::class, 'tasksUser']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks', [TaskController::class, 'index']);
Route::put('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);