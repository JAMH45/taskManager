<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTasksResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user' => $this->name,

            'total_tasks' => $this->tasks->count(),

            'completed_tasks' => $this->tasks
                ->where('status', 'completed')
                ->count(),

            'tasks' => $this->tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'status' => $task->status,
                    //'created_at' => $task->created_at
                ];
            }),
        ];
    }
}
