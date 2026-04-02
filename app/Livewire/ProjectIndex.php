<?php

namespace App\Livewire;

use App\Models\Project;
use Illuminate\View\View;
use Livewire\Component;

class ProjectIndex extends Component
{
    public function render(): View
    {
        $projects = Project::forUser(auth()->user())
            ->with('owner')
            ->orderBy('name')
            ->get();

        return view('livewire.project-index', [
            'projects' => $projects,
        ]);
    }
}
