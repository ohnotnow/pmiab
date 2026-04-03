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
                ->withCount(['tasks as overdue_task_count' => fn ($q) => $q->overdue()])
                ->withCount(['risks as open_risk_count' => fn ($q) => $q->where('status', 'open')])
                ->get();

            $troubledProjects = $activeProjects
                ->filter(fn ($p) => in_array($p->rag_status, [RagStatus::Red, RagStatus::Amber])) // @phpstan-ignore function.impossibleType (enum cast lost in collection closure)
                ->sortBy(fn ($p) => $p->rag_status === RagStatus::Red ? 0 : 1); // @phpstan-ignore identical.alwaysFalse (enum cast lost in collection closure)

            $overview = [
                'total_active' => $activeProjects->count(),
                'green' => $activeProjects->where('rag_status', RagStatus::Green)->count(),
                'amber' => $activeProjects->where('rag_status', RagStatus::Amber)->count(),
                'red' => $activeProjects->where('rag_status', RagStatus::Red)->count(),
                'total_projects' => Project::count(),
                'troubled_projects' => $troubledProjects,
            ];
        }

        return view('livewire.dashboard', [
            'myTasksByProject' => $myTasksByProject,
            'overview' => $overview,
        ]);
    }
}
