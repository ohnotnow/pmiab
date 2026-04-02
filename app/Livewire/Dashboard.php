<?php

namespace App\Livewire;

use App\Models\Task;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $tasks = Task::forUser(auth()->user())
            ->with(['project', 'assignee'])
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->get();

        $tasksByProject = $tasks->groupBy('project_id');

        return view('livewire.dashboard', [
            'tasksByProject' => $tasksByProject,
        ]);
    }
}
