<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request, Project $project): AnonymousResourceCollection
    {
        Gate::authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['assignee', 'milestone'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('assignee_id'), fn ($q, $id) => $q->where('assignee_id', $id))
            ->orderBy('sort_order')
            ->get();

        return TaskResource::collection($tasks);
    }

    public function updateStatus(Request $request, Task $task)
    {
        $project = $task->project;
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(TaskStatus::class)],
        ]);

        $task->update(['status' => $validated['status']]);

        return new TaskResource($task->load('assignee', 'milestone'));
    }
}
