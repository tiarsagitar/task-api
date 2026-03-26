<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', TaskController::class);
Route::put('/tasks/{task}/update-status', [TaskController::class, 'updateStatus']);
