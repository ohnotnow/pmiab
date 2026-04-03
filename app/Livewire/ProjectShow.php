<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Enums\RiskStatus;
use App\Enums\RiskType;
use App\Enums\TaskStatus;
use App\Enums\TShirtSize;
use App\Models\Activity;
use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\On;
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

    public array $taskForm = [
        'title' => '',
        'description' => '',
        'status' => 'backlog',
        'assignee_id' => '',
        'milestone_id' => '',
        'due_date' => '',
        't_shirt_size' => '',
    ];

    public $editingTaskId = null;

    public string $activityNote = '';

    public string $activityType = 'note';

    public $dependencyProjectId = '';

    public $taskDependencyId = '';

    public array $editForm = [
        'name' => '',
        'description' => '',
        'code' => '',
        'status' => '',
        'owner_id' => '',
        'start_date' => '',
        'target_end_date' => '',
        'member_ids' => [],
    ];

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
        $this->modal('add-risk')->close();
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

        $this->modal('add-risk')->show();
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
        $this->modal('add-risk')->close();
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

    public function addTask(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'taskForm.title' => ['required', 'string', 'max:255'],
            'taskForm.description' => ['nullable', 'string'],
            'taskForm.status' => ['required', Rule::enum(TaskStatus::class)],
            'taskForm.assignee_id' => ['nullable', 'exists:users,id'],
            'taskForm.milestone_id' => ['nullable', 'exists:milestones,id'],
            'taskForm.due_date' => ['nullable', 'date'],
            'taskForm.t_shirt_size' => ['nullable', Rule::enum(TShirtSize::class)],
        ]);

        $data = $validated['taskForm'];
        $data['assignee_id'] = $data['assignee_id'] ?: null;
        $data['milestone_id'] = $data['milestone_id'] ?: null;
        $data['t_shirt_size'] = $data['t_shirt_size'] ?: null;

        $this->project->tasks()->create($data);

        $this->resetTaskForm();
        $this->modal('add-task')->close();
        $this->project->refresh();
    }

    public function editTask(int $id): void
    {
        $this->authorize('update', $this->project);

        $task = $this->project->tasks()->findOrFail($id);
        $this->editingTaskId = $task->id;
        $this->taskForm = [
            'title' => $task->title,
            'description' => $task->description ?? '',
            'status' => $task->status->value,
            'assignee_id' => $task->assignee_id ?? '',
            'milestone_id' => $task->milestone_id ?? '',
            'due_date' => $task->due_date?->format('Y-m-d') ?? '',
            't_shirt_size' => $task->t_shirt_size?->value ?? '',
        ];

        $this->modal('add-task')->show();
    }

    public function updateTask(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'taskForm.title' => ['required', 'string', 'max:255'],
            'taskForm.description' => ['nullable', 'string'],
            'taskForm.status' => ['required', Rule::enum(TaskStatus::class)],
            'taskForm.assignee_id' => ['nullable', 'exists:users,id'],
            'taskForm.milestone_id' => ['nullable', 'exists:milestones,id'],
            'taskForm.due_date' => ['nullable', 'date'],
            'taskForm.t_shirt_size' => ['nullable', Rule::enum(TShirtSize::class)],
        ]);

        $data = $validated['taskForm'];
        $data['assignee_id'] = $data['assignee_id'] ?: null;
        $data['milestone_id'] = $data['milestone_id'] ?: null;
        $data['t_shirt_size'] = $data['t_shirt_size'] ?: null;

        $task = $this->project->tasks()->findOrFail($this->editingTaskId);
        $task->update($data);

        $this->resetTaskForm();
        $this->modal('add-task')->close();
        $this->project->refresh();
    }

    public function updateTaskStatus(int $taskId, string $status): void
    {
        $this->authorize('update', $this->project);

        $task = $this->project->tasks()->findOrFail($taskId);
        $task->update(['status' => $status]);
        $this->project->refresh();
    }

    public function deleteTask(int $id): void
    {
        $this->authorize('update', $this->project);

        $this->project->tasks()->findOrFail($id)->delete();
        $this->project->refresh();
    }

    public function addActivityNote(): void
    {
        $this->authorize('update', $this->project);

        $this->validate([
            'activityNote' => ['required', 'string'],
            'activityType' => ['required', 'in:note,decision'],
        ]);

        $type = ActivityType::from($this->activityType);
        $this->project->recordActivity($type, $this->activityNote);

        $this->activityNote = '';
        $this->activityType = 'note';
        $this->modal('add-activity')->close();
        $this->project->refresh();
    }

    #[On('openEditForm')]
    public function openEditForm(): void
    {
        $this->authorize('update', $this->project);

        $this->editForm = [
            'name' => $this->project->name,
            'description' => $this->project->description ?? '',
            'code' => $this->project->code,
            'status' => $this->project->status->value,
            'owner_id' => $this->project->owner_id,
            'start_date' => $this->project->start_date?->format('Y-m-d') ?? '',
            'target_end_date' => $this->project->target_end_date?->format('Y-m-d') ?? '',
            'member_ids' => $this->project->members->pluck('id')->toArray(),
        ];

        $this->modal('edit-project')->show();
    }

    #[On('openAddTask')]
    public function openAddTask(): void
    {
        $this->authorize('update', $this->project);
        $this->resetTaskForm();
        $this->tab = 'tasks';
        $this->modal('add-task')->show();
    }

    #[On('openAddNote')]
    public function openAddNote(): void
    {
        $this->authorize('update', $this->project);
        $this->tab = 'activity';
        $this->modal('add-activity')->show();
    }

    #[On('openAddRisk')]
    public function openAddRisk(): void
    {
        $this->authorize('update', $this->project);
        $this->resetRiskForm();
        $this->tab = 'risks';
        $this->modal('add-risk')->show();
    }

    public function updateProject(): void
    {
        $this->authorize('update', $this->project);

        $validated = $this->validate([
            'editForm.name' => ['required', 'string', 'max:255'],
            'editForm.description' => ['nullable', 'string'],
            'editForm.code' => ['required', 'string', 'max:20', Rule::unique('projects', 'code')->ignore($this->project->id)],
            'editForm.status' => ['required', Rule::enum(ProjectStatus::class)],
            'editForm.owner_id' => ['required', 'exists:users,id'],
            'editForm.start_date' => ['nullable', 'date'],
            'editForm.target_end_date' => ['nullable', 'date', 'after_or_equal:editForm.start_date'],
            'editForm.member_ids' => ['array'],
            'editForm.member_ids.*' => ['exists:users,id'],
        ]);

        $data = $validated['editForm'];
        $memberIds = $data['member_ids'] ?? [];
        unset($data['member_ids']);

        $this->project->update($data);
        $this->project->members()->sync($memberIds);

        $this->modal('edit-project')->close();
        $this->project->refresh();
    }

    public function addDependency(): void
    {
        $this->authorize('update', $this->project);
        $this->validate(['dependencyProjectId' => ['required', 'exists:projects,id']]);

        $this->project->blockedBy()->syncWithoutDetaching([$this->dependencyProjectId]);
        $this->dependencyProjectId = '';
        $this->project->refresh();
    }

    public function addTaskDependencyFromForm(): void
    {
        $this->authorize('update', $this->project);
        $this->validate(['taskDependencyId' => ['required', 'exists:tasks,id']]);

        $task = $this->project->tasks()->findOrFail($this->editingTaskId);
        $task->blockedBy()->syncWithoutDetaching([$this->taskDependencyId]);
        $this->taskDependencyId = '';
        $this->project->refresh();
    }

    public function addTaskDependency(int $taskId, int $blockerTaskId): void
    {
        $this->authorize('update', $this->project);

        $task = $this->project->tasks()->findOrFail($taskId);
        $task->blockedBy()->syncWithoutDetaching([$blockerTaskId]);
        $this->project->refresh();
    }

    public function removeTaskDependency(int $taskId, int $blockerTaskId): void
    {
        $this->authorize('update', $this->project);

        $task = $this->project->tasks()->findOrFail($taskId);
        $task->blockedBy()->detach($blockerTaskId);
        $this->project->refresh();
    }

    public function removeDependency(int $projectId): void
    {
        $this->authorize('update', $this->project);
        $this->project->blockedBy()->detach($projectId);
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

        $activityFeed = Activity::where('project_id', $this->project->id)
            ->with('causer')
            ->latest()
            ->take(50)
            ->get();

        $tasksByStatus = collect(TaskStatus::cases())->mapWithKeys(function (TaskStatus $status) {
            return [$status->value => $this->project->tasks->where('status', $status)];
        })->filter(fn ($tasks) => $tasks->isNotEmpty());

        $availableProjects = Project::where('id', '!=', $this->project->id)
            ->whereNotIn('id', $this->project->blockedBy->pluck('id'))
            ->orderBy('name')
            ->get();

        $editingTask = $this->editingTaskId
            ? $this->project->tasks->find($this->editingTaskId)?->load('blockedBy')
            : null;

        $availableTasks = $editingTask
            ? $this->project->tasks
                ->where('id', '!=', $editingTask->id)
                ->whereNotIn('id', $editingTask->blockedBy->pluck('id'))
            : collect();

        return view('livewire.project-show', [
            'users' => $users,
            'projectStatuses' => ProjectStatus::cases(),
            'taskStatuses' => TaskStatus::cases(),
            'tasksByStatus' => $tasksByStatus,
            'tShirtSizes' => TShirtSize::cases(),
            'riskStatuses' => RiskStatus::cases(),
            'riskTypes' => RiskType::cases(),
            'activityFeed' => $activityFeed,
            'availableProjects' => $availableProjects,
            'editingTask' => $editingTask,
            'availableTasks' => $availableTasks,
        ]);
    }

    private function resetMilestoneForm(): void
    {
        $this->milestoneForm = ['name' => '', 'description' => '', 'target_date' => ''];
        $this->editingMilestoneId = null;
    }

    private function resetTaskForm(): void
    {
        $this->taskForm = ['title' => '', 'description' => '', 'status' => 'backlog', 'assignee_id' => '', 'milestone_id' => '', 'due_date' => '', 't_shirt_size' => ''];
        $this->editingTaskId = null;
    }

    private function resetRiskForm(): void
    {
        $this->riskForm = ['title' => '', 'description' => '', 'status' => 'open', 'type' => 'risk', 'owner_id' => ''];
        $this->editingRiskId = null;
    }
}
