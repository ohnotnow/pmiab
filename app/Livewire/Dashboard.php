<?php

namespace App\Livewire;

use App\Enums\ProjectStatus;
use App\Enums\RagStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();

        $tasks = Task::forUser($user)
            ->with(['project', 'assignee'])
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->get();

        $tasksByProject = $tasks->groupBy('project_id');

        $overview = null;
        if ($user->is_admin) {
            $activeProjects = Project::where('status', ProjectStatus::Active)->get();
            $overview = [
                'total_active' => $activeProjects->count(),
                'green' => $activeProjects->where('rag_status', RagStatus::Green)->count(),
                'amber' => $activeProjects->where('rag_status', RagStatus::Amber)->count(),
                'red' => $activeProjects->where('rag_status', RagStatus::Red)->count(),
                'overdue_tasks' => Task::overdue()->count(),
                'total_projects' => Project::count(),
                'completed' => Project::where('status', ProjectStatus::Completed)->count(),
            ];
        }

        return view('livewire.dashboard', [
            'tasksByProject' => $tasksByProject,
            'overview' => $overview,
        ]);
    }
}
