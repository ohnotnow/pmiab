<?php

namespace App\Livewire;

use App\Enums\RiskStatus;
use App\Enums\RiskType;
use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProjectShow extends Component
{
    public Project $project;

    #[Url]
    public $tab = 'overview';

    public array $milestoneForm = [
        'name' => '',
        'description' => '',
        'target_date' => '',
    ];

    public $editingMilestoneId = null;

    public array $riskForm = [
        'title' => '',
        'description' => '',
        'status' => 'open',
        'type' => 'risk',
        'owner_id' => '',
    ];

    public $editingRiskId = null;

    public function mount(Project $project): void
    {
        $this->authorize('view', $project);
        $this->project = $project;
    }

    public function addMilestone(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'milestoneForm.name' => ['required', 'string', 'max:255'],
            'milestoneForm.description' => ['nullable', 'string'],
            'milestoneForm.target_date' => ['nullable', 'date'],
        ]);

        $nextOrder = $this->project->milestones()->max('sort_order') + 1;

        $this->project->milestones()->create([
            ...$validated['milestoneForm'],
            'sort_order' => $nextOrder,
        ]);

        $this->resetMilestoneForm();
        $this->project->refresh();
    }

    public function editMilestone(int $id): void
    {
        $this->authorize('update', $this->project);

        $milestone = $this->project->milestones()->findOrFail($id);
        $this->editingMilestoneId = $milestone->id;
        $this->milestoneForm = [
            'name' => $milestone->name,
            'description' => $milestone->description ?? '',
            'target_date' => $milestone->target_date?->format('Y-m-d') ?? '',
        ];
    }

    public function updateMilestone(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'milestoneForm.name' => ['required', 'string', 'max:255'],
            'milestoneForm.description' => ['nullable', 'string'],
            'milestoneForm.target_date' => ['nullable', 'date'],
        ]);

        $milestone = $this->project->milestones()->findOrFail($this->editingMilestoneId);
        $milestone->update($validated['milestoneForm']);

        $this->resetMilestoneForm();
        $this->project->refresh();
    }

    public function completeMilestone(int $id): void
    {
        $this->authorize('update', $this->project);

        $milestone = $this->project->milestones()->findOrFail($id);
        $milestone->update(['actual_date' => now()]);
        $this->project->refresh();
    }

    public function deleteMilestone(int $id): void
    {
        $this->authorize('update', $this->project);

        $this->project->milestones()->findOrFail($id)->delete();
        $this->project->refresh();
    }

    public function addRisk(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'riskForm.title' => ['required', 'string', 'max:255'],
            'riskForm.description' => ['nullable', 'string'],
            'riskForm.status' => ['required', Rule::enum(RiskStatus::class)],
            'riskForm.type' => ['required', Rule::enum(RiskType::class)],
            'riskForm.owner_id' => ['nullable', 'exists:users,id'],
        ]);

        $this->project->risks()->create($validated['riskForm']);

        $this->resetRiskForm();
        $this->project->refresh();
    }

    public function editRisk(int $id): void
    {
        $this->authorize('update', $this->project);

        $risk = $this->project->risks()->findOrFail($id);
        $this->editingRiskId = $risk->id;
        $this->riskForm = [
            'title' => $risk->title,
            'description' => $risk->description ?? '',
            'status' => $risk->status->value,
            'type' => $risk->type->value,
            'owner_id' => $risk->owner_id ?? '',
        ];
    }

    public function updateRisk(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'riskForm.title' => ['required', 'string', 'max:255'],
            'riskForm.description' => ['nullable', 'string'],
            'riskForm.status' => ['required', Rule::enum(RiskStatus::class)],
            'riskForm.type' => ['required', Rule::enum(RiskType::class)],
            'riskForm.owner_id' => ['nullable', 'exists:users,id'],
        ]);

        $risk = $this->project->risks()->findOrFail($this->editingRiskId);
        $risk->update($validated['riskForm']);

        $this->resetRiskForm();
        $this->project->refresh();
    }

    public function updateRiskStatus(int $riskId, string $status): void
    {
        $this->authorize('update', $this->project);

        $risk = $this->project->risks()->findOrFail($riskId);
        $risk->update(['status' => $status]);
        $this->project->refresh();
    }

    public function deleteRisk(int $id): void
    {
        $this->authorize('update', $this->project);

        $this->project->risks()->findOrFail($id)->delete();
        $this->project->refresh();
    }

    public function delete(): mixed
    {
        $this->authorize('delete', $this->project);
        $this->project->delete();

        return $this->redirect(route('projects.index'), navigate: true);
    }

    public function render(): View
    {
        $users = User::orderBy('surname')->get();

        return view('livewire.project-show', [
            'users' => $users,
            'riskStatuses' => RiskStatus::cases(),
            'riskTypes' => RiskType::cases(),
        ]);
    }

    private function resetMilestoneForm(): void
    {
        $this->milestoneForm = ['name' => '', 'description' => '', 'target_date' => ''];
        $this->editingMilestoneId = null;
    }

    private function resetRiskForm(): void
    {
        $this->riskForm = ['title' => '', 'description' => '', 'status' => 'open', 'type' => 'risk', 'owner_id' => ''];
        $this->editingRiskId = null;
    }
}
