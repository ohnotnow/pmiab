<?php

namespace App\Livewire;

use App\Models\Project;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProjectShow extends Component
{
    public Project $project;

    #[Url]
    public $tab = 'overview';

    public function mount(Project $project): void
    {
        $this->authorize('view', $project);
        $this->project = $project;
    }

    public function delete(): mixed
    {
        $this->authorize('delete', $this->project);
        $this->project->delete();

        return $this->redirect(route('projects.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.project-show');
    }
}
