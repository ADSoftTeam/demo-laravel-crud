<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TasksController;

Route::prefix('tasks')->group(function () {
	Route::post('/', [TasksController::class, 'create']);
	Route::get('/{task}', [TasksController::class, 'view'])
		->missing(function (Request $request) {
			return response()->json(['errors' => ['task' => 'Not exists task']], 404);
		});
	Route::get('', [TasksController::class, 'tasks']);	
	Route::put('/{task}', [TasksController::class, 'update'])
		->missing(function (Request $request) {
			return response()->json(['errors' => ['task' => 'Not exists task']], 404);
		});
	Route::delete('/{task}', [TasksController::class, 'destroy'])
		->missing(function (Request $request) {
			return response()->json(['errors' => ['task' => 'Not exists task']], 404);
		});
});

Route::fallback(function() {
	return response()->json(['errors' => ['Not found API route']], 404);	
});