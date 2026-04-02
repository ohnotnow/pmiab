<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ActivityType;
use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ActivityController extends Controller
{
    public function index(Request $request, Project $project): AnonymousResourceCollection
    {
        Gate::authorize('view', $project);

        $activities = Activity::where('project_id', $project->id)
            ->with('causer')
            ->latest()
            ->take(50)
            ->get();

        return ActivityResource::collection($activities);
    }

    public function store(Request $request, Project $project): ActivityResource
    {
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'type' => ['required', 'in:note,decision'],
            'description' => ['required', 'string'],
        ]);

        $activity = $project->recordActivity(
            ActivityType::from($validated['type']),
            $validated['description']
        );

        return new ActivityResource($activity->load('causer'));
    }
}
