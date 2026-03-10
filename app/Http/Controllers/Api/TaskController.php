<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;

use App\Http\Resources\TaskResource;


class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('user')->paginate(10);
        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());
        return response()->json($task, 201);
    }

    public function updateStatus(UpdateTaskStatusRequest $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'status' => $request->validated()['status']
        ]);

        return response()->json([
            'message' => 'Task status updated successfully',
            'task' => $task
        ]);
    }
    public function destroy(string $id)
    {
        $user = Task::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
}
