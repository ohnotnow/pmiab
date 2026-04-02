<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\TaskResource;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function overview(Request $request)
    {
        $projects = Project::forUser($request->user())
            ->with('owner')
            ->withCount(['members', 'tasks'])
            ->get();

        $ragCounts = $projects->groupBy(fn ($p) => $p->rag_status->value)->map->count();

        return response()->json([
            'total_projects' => $projects->count(),
            'rag_counts' => [
                'green' => $ragCounts->get('green', 0),
                'amber' => $ragCounts->get('amber', 0),
                'red' => $ragCounts->get('red', 0),
            ],
            'projects' => ProjectResource::collection($projects),
        ]);
    }

    public function atRisk(Request $request)
    {
        $projectIds = Project::forUser($request->user())->pluck('id');

        $redProjects = Project::whereIn('id', $projectIds)
            ->where('rag_status', 'red')
            ->with('owner')
            ->get();

        $overdueTasks = Task::whereIn('project_id', $projectIds)
            ->overdue()
            ->with(['project', 'assignee'])
            ->get();

        return response()->json([
            'red_projects' => ProjectResource::collection($redProjects),
            'overdue_tasks' => TaskResource::collection($overdueTasks),
        ]);
    }

    public function weeklyChanges(Request $request)
    {
        $projectIds = Project::forUser($request->user())->pluck('id');

        $activities = Activity::whereIn('project_id', $projectIds)
            ->where('created_at', '>=', now()->subWeek())
            ->with('causer')
            ->latest()
            ->get();

        return response()->json([
            'period' => [
                'from' => now()->subWeek()->toDateString(),
                'to' => now()->toDateString(),
            ],
            'total_changes' => $activities->count(),
            'activities' => ActivityResource::collection($activities),
        ]);
    }
}
