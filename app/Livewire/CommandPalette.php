<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\Task;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CommandPalette extends Component
{
    public string $search = '';

    #[Computed]
    public function results(): array
    {
        if (strlen($this->search) < 2) {
            return ['projects' => collect(), 'tasks' => collect()];
        }

        $user = auth()->user();
        $term = "%{$this->search}%";

        $projects = Project::forUser($user)
            ->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('code', 'like', $term))
            ->take(5)
            ->get();

        $tasks = Task::whereIn('project_id', Project::forUser($user)->pluck('id'))
            ->where('title', 'like', $term)
            ->with('project')
            ->take(5)
            ->get();

        return ['projects' => $projects, 'tasks' => $tasks];
    }

    public function render(): View
    {
        return view('livewire.command-palette');
    }
}
