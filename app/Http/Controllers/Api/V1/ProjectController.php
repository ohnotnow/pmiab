<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ActivityType;
use App\Enums\RagStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $projects = Project::forUser($request->user())
            ->with('owner')
            ->withCount(['members', 'tasks'])
            ->orderBy('name')
            ->get();

        return ProjectResource::collection($projects);
    }

    public function show(Request $request, Project $project): ProjectResource
    {
        Gate::authorize('view', $project);

        $project->load('owner', 'members');
        $project->loadCount(['members', 'tasks']);

        return new ProjectResource($project);
    }

    public function updateRagStatus(Request $request, Project $project)
    {
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'rag_status' => ['required', Rule::enum(RagStatus::class)],
            'reason' => ['nullable', 'string'],
        ]);

        $oldRag = $project->rag_status;
        $project->update(['rag_status' => $validated['rag_status']]);

        $project->recordActivity(
            ActivityType::StatusChange,
            "RAG status changed from {$oldRag->label()} to {$project->rag_status->label()}",
            [
                'old_rag_status' => $oldRag->value,
                'new_rag_status' => $project->rag_status->value,
                'reason' => $validated['reason'] ?? null,
            ]
        );

        return new ProjectResource($project);
    }
}
