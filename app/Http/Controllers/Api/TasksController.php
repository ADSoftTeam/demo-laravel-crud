<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\Api\CreateTaskRequest;
use App\Http\Requests\Api\UpdateTaskRequest;
use App\Http\Requests\Api\DeleteTaskRequest;

class TasksController extends Controller
{
	/**
     * @api {post} tasks Добавление задачи
     * @apiVersion 0.0.1
     * @apiName Task create
     * @apiGroup Tasks 
	 * @apiBody {String} title Название задачи
	 * @apiBody {String} [description] Описание задачи
	 * @apiBody {Enum='created','done','canceled'} status Статус задачи
     *     
     */
    public function create(CreateTaskRequest $request)
	{
		$task = Task::create($request);
		
		return response()->json($task, 200);	
	}
	
	public function view(Task $task)
	{		
		return response()->json($task, 200);	
	}
	
	public function tasks()
	{		
		$tasks = Task::orderBy('created_at','DESC')
			->get();
			
		return response()->json($tasks, 200);	
	}
	
	public function update(Task $task, CreateTaskRequest $request)
	{	
		if (in_array($task->status,['done','cancelled'])) {
			
			return response()->json(['errors' => ["You can't change this status."]], 422);		
			
		}
		
		$task = tap($task)->update($request);
		
		return response()->json($task, 200);	
	}
	
	public function delete(Task $task)
	{		
		$task->delete;
		
		return response()->json(['ok'], 200);	
	}
}
