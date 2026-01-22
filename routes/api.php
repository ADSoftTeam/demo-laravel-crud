<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TasksController;

Route::prefix('tasks')->group(function () {
	Route::post('', [TasksController::class, 'create']);
	Route::get('{id}', [TasksController::class, 'view']);
	Route::get('', [TasksController::class, 'tasks']);	
	Route::put('{id}', [TasksController::class, 'update']);
	Route::delete('{i}', [TasksController::class, 'destroy']);
});

Route::fallback(function() {
	return response()->json(['errors' => ['Not found API route']], 404);	
});