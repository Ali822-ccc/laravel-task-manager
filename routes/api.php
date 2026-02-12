<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\TaskController;


// Ye route localhost:9000/api/all-tasks par chalega
Route::get('/all-tasks', [TaskController::class, 'getTasksApi']);
