<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CommandPalette extends Component
{
    public string $search = '';

    public ?Project $project = null;

    #[Computed]
    public function results(): array
    {
        if (strlen($this->search) < 2) {
            return ['projects' => collect(), 'tasks' => collect(), 'pages' => collect()];
        }

        $user = auth()->user();
        $term = '%'.mb_strtolower($this->search).'%';

        $projects = Project::forUser($user)
            ->where(fn ($q) => $q
                ->whereRaw('LOWER(name) LIKE ?', [$term])
                ->orWhereRaw('LOWER(code) LIKE ?', [$term])
            )
            ->take(5)
            ->get();

        $tasks = Task::whereIn('project_id', Project::forUser($user)->pluck('id'))
            ->whereRaw('LOWER(title) LIKE ?', [$term])
            ->with('project')
            ->take(5)
            ->get();

        $pages = $this->matchingPages($this->search, $user);

        return ['projects' => $projects, 'tasks' => $tasks, 'pages' => $pages];
    }

    #[Computed]
    public function projectCommands(): array
    {
        if (! $this->project) {
            return [];
        }

        if (! auth()->user()->can('update', $this->project)) {
            return [];
        }

        $commands = [
            ['name' => 'Change status', 'action' => 'changeStatus', 'icon' => 'arrow-path'],
            ['name' => 'Edit project', 'action' => 'editProject', 'icon' => 'pencil'],
            ['name' => 'Add task', 'action' => 'addTask', 'icon' => 'plus'],
            ['name' => 'Add note', 'action' => 'addNote', 'icon' => 'chat-bubble-left'],
            ['name' => 'Add risk / issue', 'action' => 'addRisk', 'icon' => 'exclamation-triangle'],
        ];

        if (strlen($this->search) >= 2) {
            $term = strtolower($this->search);
            $commands = array_filter($commands, fn ($cmd) => str_contains(strtolower($cmd['name']), $term));
        }

        return array_values($commands);
    }

    public function executeCommand(string $action): void
    {
        match ($action) {
            'editProject' => $this->dispatch('openEditForm'),
            'addTask' => $this->dispatch('openAddTask'),
            'addNote' => $this->dispatch('openAddNote'),
            'addRisk' => $this->dispatch('openAddRisk'),
            default => null,
        };

        $this->search = '';
        $this->modal('command-palette')->close();
    }

    public function changeProjectStatus(string $status): void
    {
        $this->authorize('update', $this->project);
        $this->project->update(['status' => $status]);
        $this->dispatch('$refresh')->to(ProjectShow::class);
        $this->search = '';
        $this->modal('command-palette')->close();
    }

    private function matchingPages(string $search, $user): Collection
    {
        $pages = collect([
            ['name' => 'Dashboard', 'route' => 'home', 'icon' => 'home'],
            ['name' => 'Projects', 'route' => 'projects.index', 'icon' => 'rectangle-stack'],
            ['name' => 'Settings', 'route' => 'settings', 'icon' => 'cog-6-tooth'],
        ]);

        if ($user->is_admin) {
            $pages->push(['name' => 'Users', 'route' => 'admin.users.index', 'icon' => 'users']);
        }

        $term = strtolower($search);

        return $pages->filter(fn ($page) => str_contains(strtolower($page['name']), $term));
    }

    public function render(): View
    {
        return view('livewire.command-palette');
    }
}
