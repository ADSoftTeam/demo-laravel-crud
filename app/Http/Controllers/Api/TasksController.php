<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\Api\TaskRequest;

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
	 * @apiSuccessExample Success-Response	 
     *     HTTP/1.1 200 OK
     *     {
     *         "title": "Первая задача",
     *         "description": "Описание первой задачи",
     *         "status": "created",
     *         "updated_at": "2026-01-22T10:17:15.000000Z",
     *         "created_at": "2026-01-22T10:17:15.000000Z",
     *         "id": 1
     *     } 
     *  		 
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 422 Unprocessable Content
     *     {
     *         "message": "The title field is required. (and 1 more error)",
     *         "errors": {
     *             "title": [
     *                 "The title field is required."
     *             ],
     *             "status": [
     *                 "The selected status is invalid."
     *             ]
     *         }
     *     }
	 */
    public function create(TaskRequest $request)
	{
		$task = Task::create([
			'title' => $request->title,
			'description' => $request->description ?? null,
			'status' => $request->status,
		]);
		
		return response()->json($task, 200);	
	}
	
	/**
     * @api {get} tasks/{id} Получение задачи по {id)
     * @apiVersion 0.0.1
     * @apiName Task get
	 * @apiGroup Tasks
	 * @apiSuccessExample Success-Response
     *     HTTP/1.1 200 OK
     *     {
     *         "title": "Первая задача",
     *         "description": "Описание первой задачи",
     *         "status": "created",
     *         "updated_at": "2026-01-22T10:17:15.000000Z",
     *         "created_at": "2026-01-22T10:17:15.000000Z",
     *         "id": 1
     *     }
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 404 Not Found
     *     {
     *         "errors": {
     *             "task": "Not exists task"
     *         }
     *     }	 
     *     
     */
	public function view(Task $task)
	{			
		return response()->json($task, 200);	
	}
	
	/**
     * @api {get} tasks Получение всех задач
     * @apiVersion 0.0.1
     * @apiName Tasks get
     * @apiGroup Tasks	 
	 * @apiSuccessExample Success-Response
     *     HTTP/1.1 200 OK
     *     [
     *         {
     *             "id": 2,
     *             "title": "Вторая задача",
     *             "description": "",
     *             "status": "done",
     *             "created_at": "2026-01-22T10:17:15.000000Z",
     *             "updated_at": "2026-01-22T10:17:15.000000Z"
     *         },
     *         {
     *             "id": 1,
     *             "title": "Первая задача",
     *             "description": "Описание первой задачи",
     *             "status": "created",
     *             "created_at": "2026-01-22T10:16:37.000000Z",
     *             "updated_at": "2026-01-22T10:16:37.000000Z"
     *         }
     *     ]
     *     
     */
	public function tasks()
	{		
		$tasks = Task::orderBy('created_at','DESC')
			->get();
			
		return response()->json($tasks, 200);	
	}
	
	/**
     * @api {put} tasks/{id} Изменение задачи по {id)
     * @apiVersion 0.0.1
     * @apiName Task update
     * @apiGroup Tasks	 
	 * @apiSuccessExample Success-Response
     *     HTTP/1.1 200 OK
     *     {
     *         "title": "Измененная задача",
     *         "description": "Описание задачи",
     *         "status": "done",
     *         "updated_at": "2026-01-22T10:17:15.000000Z",
     *         "created_at": "2026-01-22T10:17:15.000000Z",
     *         "id": 1
     *     }
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 404 Not Found
     *     {
     *         "errors": {
     *             "task": "Not exists task"
     *         }
     *     }	 
     *   
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 422 Unprocessable Content
     *     {
     *         "message": "The title field is required. (and 1 more error)",
     *         "errors": {
     *             "title": [
     *                 "The title field is required."
     *             ],
     *             "status": [
     *                 "The selected status is invalid."
     *             ]
     *         }
     *     }
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 422 Unprocessable Content
     *     {
     *         "errors": [
     *             "You can't change this status."
     *         ]
     *     } 
     */
	public function update(Task $task, TaskRequest $request)
	{	
		if (in_array($task->status,['done','cancelled'])) {
			
			return response()->json(['errors' => ["You can't change this status."]], 422);		
			
		}
		
		$task = tap($task)->update([
			'title' => $request->title,
			'description' => $request->description ?? null,
			'status' => $request->status,
		]);
		
		return response()->json($task, 200);	
	}
	
	/**
     * @api {delete} tasks/{id} Удаление задачи по {id)
     * @apiVersion 0.0.1
     * @apiName Task delete
     * @apiGroup Tasks	 
	 * @apiSuccessExample Success-Response
     *     HTTP/1.1 200 OK
     *     ok
	 * @apiErrorExample Error-Response
	 *     HTTP/1.1 404 Not Found
     *     {
     *         "errors": {
     *             "task": "Not exists task"
     *         }
     *     }
	 */
	public function destroy(Task $task)
	{		
		$task->delete();
		
		return response()->json('ok', 200);	
	}
}
