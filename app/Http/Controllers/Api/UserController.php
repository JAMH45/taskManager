<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

use App\Http\Requests\StoreUserRequest;

use App\Http\Resources\UserTasksResource;

class UserController extends Controller
{
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());

        return response()->json($user, 201);
    }

    public function tasksUser($id)
    {
        $user = User::with('tasks')->findOrFail($id);
        return new UserTasksResource($user);
    }
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
}
