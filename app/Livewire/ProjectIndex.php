<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class ProjectIndex extends Component
{
    public array $createForm = [
        'name' => '',
        'description' => '',
        'code' => '',
        'owner_id' => '',
        'start_date' => '',
        'target_end_date' => '',
        'member_ids' => [],
    ];

    public function mount(): void
    {
        $this->createForm['owner_id'] = auth()->id();
    }

    public function createProject(): void
    {
        $validated = $this->validate([
            'createForm.name' => ['required', 'string', 'max:255'],
            'createForm.description' => ['nullable', 'string'],
            'createForm.code' => ['required', 'string', 'max:20', Rule::unique('projects', 'code')],
            'createForm.owner_id' => ['required', 'exists:users,id'],
            'createForm.start_date' => ['nullable', 'date'],
            'createForm.target_end_date' => ['nullable', 'date', 'after_or_equal:createForm.start_date'],
            'createForm.member_ids' => ['array'],
            'createForm.member_ids.*' => ['exists:users,id'],
        ]);

        $data = $validated['createForm'];
        $memberIds = $data['member_ids'] ?? [];
        unset($data['member_ids']);

        $project = Project::create($data);
        $project->members()->sync($memberIds);

        $this->resetCreateForm();
        $this->modal('create-project')->close();
        $this->redirect(route('projects.show', $project), navigate: true);
    }

    public function render(): View
    {
        $projects = Project::forUser(auth()->user())
            ->with('owner')
            ->orderBy('name')
            ->get();

        $users = User::orderBy('surname')->get();

        return view('livewire.project-index', [
            'projects' => $projects,
            'users' => $users,
        ]);
    }

    private function resetCreateForm(): void
    {
        $this->createForm = [
            'name' => '',
            'description' => '',
            'code' => '',
            'owner_id' => auth()->id(),
            'start_date' => '',
            'target_end_date' => '',
            'member_ids' => [],
        ];
    }
}
