<?php

namespace App\Livewire;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class ProjectForm extends Component
{
    public ?Project $project = null;

    public string $name = '';

    public string $description = '';

    public string $code = '';

    public string $status = '';

    public $owner_id = '';

    public $start_date = '';

    public $target_end_date = '';

    public array $member_ids = [];

    public function mount(?Project $project = null): void
    {
        if ($project?->exists) {
            $this->authorize('update', $project);
            $this->project = $project;
            $this->name = $project->name;
            $this->description = $project->description ?? '';
            $this->code = $project->code;
            $this->status = $project->status->value;
            $this->owner_id = $project->owner_id;
            $this->start_date = $project->start_date?->format('Y-m-d') ?? '';
            $this->target_end_date = $project->target_end_date?->format('Y-m-d') ?? '';
            $this->member_ids = $project->members->pluck('id')->toArray();
        } else {
            $this->authorize('create', Project::class);
            $this->owner_id = auth()->id();
            $this->status = ProjectStatus::Draft->value;
        }
    }

    public function save(): mixed
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('projects', 'code')->ignore($this->project?->id),
            ],
            'owner_id' => ['required', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'member_ids' => ['array'],
            'member_ids.*' => ['exists:users,id'],
        ];

        if ($this->project) {
            $rules['status'] = ['required', Rule::enum(ProjectStatus::class)];
        }

        $validated = $this->validate($rules);

        if ($this->project) {
            $this->project->update($validated);
            $project = $this->project;
        } else {
            $project = Project::create($validated);
        }

        $project->members()->sync($this->member_ids);

        return $this->redirect(route('projects.show', $project), navigate: true);
    }

    public function render(): View
    {
        $users = User::orderBy('surname')->get();

        return view('livewire.project-form', [
            'users' => $users,
            'statuses' => ProjectStatus::cases(),
            'isEditing' => $this->project?->exists ?? false,
        ]);
    }
}
