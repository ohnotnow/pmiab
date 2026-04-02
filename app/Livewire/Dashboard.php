<?php

namespace App\Livewire;

use App\Enums\ProjectStatus;
use App\Enums\RagStatus;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();

        $myTasks = Task::forUser($user)
            ->with(['project'])
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->get();

        $myTasksByProject = $myTasks->groupBy('project_id');

        $overview = null;
        if ($user->is_admin) {
            $activeProjects = Project::where('status', ProjectStatus::Active)
                ->with('owner')
                ->get();

            $redProjects = $activeProjects->where('rag_status', RagStatus::Red);
            $amberProjects = $activeProjects->where('rag_status', RagStatus::Amber);

            $overdueTasks = Task::overdue()
                ->with(['project', 'assignee'])
                ->orderBy('due_date')
                ->take(10)
                ->get();

            $recentActivity = Activity::with(['causer', 'project'])
                ->whereNotNull('project_id')
                ->latest()
                ->take(8)
                ->get();

            $overview = [
                'total_active' => $activeProjects->count(),
                'green' => $activeProjects->where('rag_status', RagStatus::Green)->count(),
                'amber' => $amberProjects->count(),
                'red' => $redProjects->count(),
                'red_projects' => $redProjects,
                'amber_projects' => $amberProjects,
                'overdue_tasks' => $overdueTasks,
                'recent_activity' => $recentActivity,
                'total_projects' => Project::count(),
            ];
        }

        return view('livewire.dashboard', [
            'myTasksByProject' => $myTasksByProject,
            'overview' => $overview,
        ]);
    }
}
