<div>
    <livewire:command-palette :project="$project" />

    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="flex items-center gap-3">
                <flux:heading size="xl">{{ $project->name }}</flux:heading>
                <flux:badge size="sm" :color="$project->rag_status->colour()">{{ $project->rag_status->label() }}</flux:badge>
                <flux:badge size="sm" :color="$project->status->colour()">{{ $project->status->label() }}</flux:badge>
            </div>
            <flux:text class="mt-1">{{ $project->code }}</flux:text>
        </div>
        <div class="flex gap-2">
            @can('update', $project)
                <flux:button icon="pencil" wire:click="openEditForm">Edit</flux:button>
            @endcan
            @can('delete', $project)
                <flux:modal.trigger name="delete-project">
                    <flux:button variant="danger" icon="trash">Delete</flux:button>
                </flux:modal.trigger>
            @endcan
        </div>
    </div>

    <flux:tab.group>
        <flux:tabs wire:model="tab">
            <flux:tab name="overview">Overview</flux:tab>
            <flux:tab name="milestones">Milestones</flux:tab>
            <flux:tab name="tasks">Tasks</flux:tab>
            <flux:tab name="risks">Risks</flux:tab>
            <flux:tab name="activity">Activity</flux:tab>
        </flux:tabs>

        <flux:tab.panel name="overview">
            <div class="space-y-4 mt-4">
                @if ($project->description)
                    <div>
                        <flux:text variant="strong">Description</flux:text>
                        <flux:text>{{ $project->description }}</flux:text>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <flux:text variant="strong">Owner</flux:text>
                        <flux:text>{{ $project->owner->forenames }} {{ $project->owner->surname }}</flux:text>
                    </div>
                    <div>
                        <flux:text variant="strong">Start Date</flux:text>
                        <flux:text>{{ $project->start_date?->format('d M Y') ?? '—' }}</flux:text>
                    </div>
                    <div>
                        <flux:text variant="strong">Target End Date</flux:text>
                        <flux:text>{{ $project->target_end_date?->format('d M Y') ?? '—' }}</flux:text>
                    </div>
                    @if ($project->actual_end_date)
                        <div>
                            <flux:text variant="strong">Actual End Date</flux:text>
                            <flux:text>{{ $project->actual_end_date->format('d M Y') }}</flux:text>
                        </div>
                    @endif
                </div>

                @if ($project->isOverdue())
                    <flux:badge color="red" icon="exclamation-triangle">This project is overdue</flux:badge>
                @endif

                @if ($project->members->count())
                    <div>
                        <flux:text variant="strong">Members</flux:text>
                        <div class="flex flex-wrap gap-2 mt-1">
                            @foreach ($project->members as $member)
                                <flux:badge size="sm" color="zinc">{{ $member->forenames }} {{ $member->surname }}</flux:badge>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($project->blockedBy->count() || $project->blocking->count() || auth()->user()->can('update', $project))
                    <div class="space-y-3">
                        <flux:text variant="strong">Dependencies</flux:text>

                        @if ($project->blockedBy->count())
                            <flux:text>Blocked by:</flux:text>
                            <div class="space-y-1">
                                @foreach ($project->blockedBy as $blocker)
                                    <div class="flex items-center justify-between">
                                        <flux:link :href="route('projects.show', $blocker)">
                                            {{ $blocker->name }}
                                            <flux:badge size="sm" :color="$blocker->statusBadgeColour()">{{ $blocker->status->label() }}</flux:badge>
                                        </flux:link>
                                        @can('update', $project)
                                            <flux:button size="xs" variant="subtle" icon="x-mark" wire:click="removeDependency({{ $blocker->id }})" />
                                        @endcan
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($project->blocking->count())
                            <flux:text>Blocking:</flux:text>
                            <div class="space-y-1">
                                @foreach ($project->blocking as $blocked)
                                    <flux:link :href="route('projects.show', $blocked)">
                                        {{ $blocked->name }}
                                        <flux:badge size="sm" :color="$blocked->statusBadgeColour()">{{ $blocked->status->label() }}</flux:badge>
                                    </flux:link>
                                @endforeach
                            </div>
                        @endif

                        @can('update', $project)
                            @if ($availableProjects->count())
                                <div class="flex gap-2 items-end">
                                    <flux:select wire:model="dependencyProjectId" placeholder="Select project..." size="sm">
                                        @foreach ($availableProjects as $ap)
                                            <flux:select.option :value="$ap->id">{{ $ap->name }}</flux:select.option>
                                        @endforeach
                                    </flux:select>
                                    <flux:button size="sm" wire:click="addDependency">Add blocker</flux:button>
                                </div>
                            @endif
                        @endcan
                    </div>
                @endif
            </div>
        </flux:tab.panel>

        <flux:tab.panel name="milestones">
            <div class="space-y-4 mt-4">
                @if ($project->milestones->count())
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Name</flux:table.column>
                            <flux:table.column>Target Date</flux:table.column>
                            <flux:table.column>Actual Date</flux:table.column>
                            <flux:table.column>Status</flux:table.column>
                            @can('update', $project)
                                <flux:table.column>Actions</flux:table.column>
                            @endcan
                        </flux:table.columns>
                        <flux:table.rows>
                            @foreach ($project->milestones as $milestone)
                                <flux:table.row :key="$milestone->id">
                                    <flux:table.cell variant="strong">{{ $milestone->name }}</flux:table.cell>
                                    <flux:table.cell>{{ $milestone->target_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                                    <flux:table.cell>{{ $milestone->actual_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                                    <flux:table.cell>
                                        @if ($milestone->actual_date)
                                            <flux:badge size="sm" color="green" inset="top bottom">Complete</flux:badge>
                                        @elseif ($milestone->isOverdue())
                                            <flux:badge size="sm" color="red" inset="top bottom">Overdue</flux:badge>
                                        @else
                                            <flux:badge size="sm" color="zinc" inset="top bottom">Pending</flux:badge>
                                        @endif
                                    </flux:table.cell>
                                    @can('update', $project)
                                        <flux:table.cell>
                                            <div class="flex gap-1">
                                                @unless ($milestone->actual_date)
                                                    <flux:button size="xs" wire:click="completeMilestone({{ $milestone->id }})">Complete</flux:button>
                                                @endunless
                                                <flux:button size="xs" wire:click="editMilestone({{ $milestone->id }})">Edit</flux:button>
                                                <flux:button size="xs" variant="danger" wire:click="deleteMilestone({{ $milestone->id }})" wire:confirm="Delete this milestone?">Delete</flux:button>
                                            </div>
                                        </flux:table.cell>
                                    @endcan
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    <flux:text>No milestones yet.</flux:text>
                @endif

                @can('update', $project)
                    <div class="max-w-lg space-y-4">
                        <flux:heading size="lg">{{ $editingMilestoneId ? 'Edit Milestone' : 'Add Milestone' }}</flux:heading>

                        <flux:input wire:model="milestoneForm.name" label="Name" />
                        <flux:textarea wire:model="milestoneForm.description" label="Description" rows="2" />
                        <flux:input type="date" wire:model="milestoneForm.target_date" label="Target Date" />

                        <div class="flex gap-2">
                            @if ($editingMilestoneId)
                                <flux:button variant="primary" wire:click="updateMilestone">Update Milestone</flux:button>
                                <flux:button wire:click="$set('editingMilestoneId', null)">Cancel</flux:button>
                            @else
                                <flux:button variant="primary" wire:click="addMilestone">Add Milestone</flux:button>
                            @endif
                        </div>
                    </div>
                @endcan
            </div>
        </flux:tab.panel>

        <flux:tab.panel name="tasks">
            <div class="space-y-4 mt-4">
                @can('update', $project)
                    <div class="flex justify-end">
                        <flux:modal.trigger name="add-task">
                            <flux:button variant="primary" icon="plus" size="sm">Add Task</flux:button>
                        </flux:modal.trigger>
                    </div>
                @endcan

                @if ($project->tasks->count())
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Title</flux:table.column>
                            <flux:table.column>Assignee</flux:table.column>
                            <flux:table.column>Status</flux:table.column>
                            <flux:table.column>Due</flux:table.column>
                            <flux:table.column>Size</flux:table.column>
                            @can('update', $project)
                                <flux:table.column>Actions</flux:table.column>
                            @endcan
                        </flux:table.columns>
                        <flux:table.rows>
                            @foreach ($tasksByStatus as $statusValue => $tasksInStatus)
                                @foreach ($tasksInStatus as $task)
                                    <flux:table.row :key="$task->id">
                                        <flux:table.cell variant="strong">
                                            {{ $task->title }}
                                            @if ($task->isOverdue())
                                                <flux:badge size="sm" color="red" inset="top bottom">Overdue</flux:badge>
                                            @endif
                                            @if ($task->isBlocked())
                                                <flux:dropdown position="bottom" align="start">
                                                    <flux:badge as="button" size="sm" color="red" inset="top bottom">Blocked</flux:badge>
                                                    <flux:popover>
                                                        <div class="space-y-3">
                                                            @foreach ($task->blockedBy as $blocker)
                                                                <div>
                                                                    <flux:heading size="xl">
                                                                        <flux:link :href="route('projects.show', $blocker->project_id) . '?tab=tasks'">{{ $blocker->project->name }}</flux:link>
                                                                    </flux:heading>
                                                                    <flux:text>{{ $blocker->title }}</flux:text>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </flux:popover>
                                                </flux:dropdown>
                                            @endif
                                        </flux:table.cell>
                                        <flux:table.cell>{{ $task->assignee?->forenames }} {{ $task->assignee?->surname }}</flux:table.cell>
                                        <flux:table.cell>
                                            <flux:badge size="sm" :color="$task->status->colour()" inset="top bottom">{{ $task->status->label() }}</flux:badge>
                                        </flux:table.cell>
                                        <flux:table.cell>{{ $task->due_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                                        <flux:table.cell>
                                            @if ($task->t_shirt_size)
                                                <flux:badge size="sm" :color="$task->t_shirt_size->colour()" inset="top bottom">{{ $task->t_shirt_size->label() }}</flux:badge>
                                            @else
                                                —
                                            @endif
                                        </flux:table.cell>
                                        @can('update', $project)
                                            <flux:table.cell>
                                                <div class="flex gap-1">
                                                    <flux:button size="xs" wire:click="editTask({{ $task->id }})">Edit</flux:button>
                                                    <flux:button size="xs" variant="danger" wire:click="deleteTask({{ $task->id }})" wire:confirm="Delete this task?">Delete</flux:button>
                                                </div>
                                            </flux:table.cell>
                                        @endcan
                                    </flux:table.row>
                                @endforeach
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    <flux:text>No tasks yet.</flux:text>
                @endif
            </div>

            @can('update', $project)
                <flux:modal name="add-task" flyout class="md:w-lg">
                    <div class="space-y-6">
                        <flux:heading size="lg">{{ $editingTaskId ? 'Edit Task' : 'Add Task' }}</flux:heading>

                        <flux:input wire:model="taskForm.title" label="Title" autofocus />
                        <flux:textarea wire:model="taskForm.description" label="Description" rows="2" />

                        <div class="grid grid-cols-2 gap-4">
                            <flux:select wire:model="taskForm.status" label="Status">
                                @foreach ($taskStatuses as $taskStatusOption)
                                    <flux:select.option :value="$taskStatusOption->value">{{ $taskStatusOption->label() }}</flux:select.option>
                                @endforeach
                            </flux:select>

                            <flux:select wire:model="taskForm.t_shirt_size" label="Size" placeholder="Select size...">
                                @foreach ($tShirtSizes as $size)
                                    <flux:select.option :value="$size->value">{{ $size->label() }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>

                        <flux:select wire:model="taskForm.assignee_id" label="Assignee" placeholder="Select assignee...">
                            @foreach ($users as $user)
                                <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:select wire:model="taskForm.milestone_id" label="Milestone" placeholder="No milestone">
                            @foreach ($project->milestones as $milestone)
                                <flux:select.option :value="$milestone->id">{{ $milestone->name }}</flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:input type="date" wire:model="taskForm.due_date" label="Due Date" />

                        @if ($editingTask)
                            <div class="space-y-2">
                                <flux:text variant="strong">Blocked by</flux:text>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($editingTask->blockedBy as $blocker)
                                        <flux:badge color="red" size="sm">
                                            {{ $blocker->title }}
                                            <flux:badge.close wire:click="removeTaskDependency({{ $editingTask->id }}, {{ $blocker->id }})" />
                                        </flux:badge>
                                    @endforeach
                                </div>
                                @if ($availableTasks->count())
                                    <div class="flex gap-2 items-end">
                                        <flux:select wire:model="taskDependencyId" placeholder="Select task..." size="sm">
                                            @foreach ($availableTasks as $at)
                                                <flux:select.option :value="$at->id">{{ $at->title }}</flux:select.option>
                                            @endforeach
                                        </flux:select>
                                        <flux:button size="sm" wire:click="addTaskDependencyFromForm">Add blocker</flux:button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="flex">
                            <flux:spacer />
                            @if ($editingTaskId)
                                <flux:button variant="primary" wire:click="updateTask">Update Task</flux:button>
                            @else
                                <flux:button variant="primary" wire:click="addTask">Add Task</flux:button>
                            @endif
                        </div>
                    </div>
                </flux:modal>
            @endcan
        </flux:tab.panel>

        <flux:tab.panel name="risks">
            <div class="space-y-4 mt-4">
                @can('update', $project)
                    <div class="flex justify-end">
                        <flux:modal.trigger name="add-risk">
                            <flux:button variant="primary" icon="plus" size="sm">Add Risk / Issue</flux:button>
                        </flux:modal.trigger>
                    </div>
                @endcan

                @if ($project->risks->count())
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Title</flux:table.column>
                            <flux:table.column>Type</flux:table.column>
                            <flux:table.column>Status</flux:table.column>
                            <flux:table.column>Owner</flux:table.column>
                            @can('update', $project)
                                <flux:table.column>Actions</flux:table.column>
                            @endcan
                        </flux:table.columns>
                        <flux:table.rows>
                            @foreach ($project->risks as $risk)
                                <flux:table.row :key="$risk->id">
                                    <flux:table.cell variant="strong">{{ $risk->title }}</flux:table.cell>
                                    <flux:table.cell>
                                        <flux:badge size="sm" :color="$risk->type->colour()" inset="top bottom">{{ $risk->type->label() }}</flux:badge>
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        <flux:badge size="sm" :color="$risk->status->colour()" inset="top bottom">{{ $risk->status->label() }}</flux:badge>
                                    </flux:table.cell>
                                    <flux:table.cell>{{ $risk->owner?->forenames }} {{ $risk->owner?->surname }}</flux:table.cell>
                                    @can('update', $project)
                                        <flux:table.cell>
                                            <div class="flex gap-1">
                                                <flux:button size="xs" wire:click="editRisk({{ $risk->id }})">Edit</flux:button>
                                                <flux:button size="xs" variant="danger" wire:click="deleteRisk({{ $risk->id }})" wire:confirm="Delete this risk?">Delete</flux:button>
                                            </div>
                                        </flux:table.cell>
                                    @endcan
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    <flux:text>No risks or issues yet.</flux:text>
                @endif

            </div>
        </flux:tab.panel>

        <flux:tab.panel name="activity">
            <div class="space-y-4 mt-4">
                @can('update', $project)
                    <div class="flex justify-end">
                        <flux:modal.trigger name="add-activity">
                            <flux:button variant="primary" icon="plus" size="sm">Add Note</flux:button>
                        </flux:modal.trigger>
                    </div>
                @endcan

                @if ($activityFeed->count())
                    <flux:timeline>
                        @foreach ($activityFeed as $activity)
                            <flux:timeline.item>
                                <flux:timeline.indicator :color="$activity->type->colour()" />
                                <flux:timeline.content>
                                    <div class="flex items-center gap-2">
                                        <flux:badge size="sm" :color="$activity->type->colour()">{{ $activity->type->label() }}</flux:badge>
                                        <flux:text size="sm" variant="subtle">
                                            {{ $activity->causer?->forenames }} {{ $activity->causer?->surname }}
                                            &middot;
                                            {{ $activity->created_at->diffForHumans() }}
                                        </flux:text>
                                    </div>
                                    <flux:text class="mt-1">{{ $activity->description }}</flux:text>
                                </flux:timeline.content>
                            </flux:timeline.item>
                        @endforeach
                    </flux:timeline>
                @else
                    <flux:text>No activity yet.</flux:text>
                @endif
            </div>
        </flux:tab.panel>
    </flux:tab.group>

    @can('update', $project)
        <flux:modal name="edit-project" flyout class="md:w-lg">
            <div class="space-y-6">
                <flux:heading size="lg">Edit Project</flux:heading>

                <flux:input wire:model="editForm.name" label="Name" autofocus />
                <flux:input wire:model="editForm.code" label="Code" />
                <flux:textarea wire:model="editForm.description" label="Description" rows="3" />

                <flux:select wire:model="editForm.status" label="Status">
                    @foreach ($projectStatuses as $statusOption)
                        <flux:select.option :value="$statusOption->value">{{ $statusOption->label() }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="editForm.owner_id" label="Owner" placeholder="Select owner...">
                    @foreach ($users as $user)
                        <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
                    @endforeach
                </flux:select>

                <div class="grid grid-cols-2 gap-4">
                    <flux:input type="date" wire:model="editForm.start_date" label="Start Date" />
                    <flux:input type="date" wire:model="editForm.target_end_date" label="Target End Date" />
                </div>

                <livewire:member-picker wire:model="editForm.member_ids" />

                <div class="flex">
                    <flux:spacer />
                    <flux:button variant="primary" wire:click="updateProject">Update Project</flux:button>
                </div>
            </div>
        </flux:modal>
    @endcan

    @can('update', $project)
        <flux:modal name="add-risk" flyout class="md:w-lg">
            <div class="space-y-6">
                <flux:heading size="lg">{{ $editingRiskId ? 'Edit Risk / Issue' : 'Add Risk / Issue' }}</flux:heading>

                <flux:input wire:model="riskForm.title" label="Title" autofocus />
                <flux:textarea wire:model="riskForm.description" label="Description" rows="2" />

                <div class="grid grid-cols-2 gap-4">
                    <flux:select wire:model="riskForm.type" label="Type">
                        @foreach ($riskTypes as $riskType)
                            <flux:select.option :value="$riskType->value">{{ $riskType->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="riskForm.status" label="Status">
                        @foreach ($riskStatuses as $riskStatusOption)
                            <flux:select.option :value="$riskStatusOption->value">{{ $riskStatusOption->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <flux:select wire:model="riskForm.owner_id" label="Owner" placeholder="Select owner...">
                    @foreach ($users as $user)
                        <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
                    @endforeach
                </flux:select>

                <div class="flex">
                    <flux:spacer />
                    @if ($editingRiskId)
                        <flux:button variant="primary" wire:click="updateRisk">Update</flux:button>
                    @else
                        <flux:button variant="primary" wire:click="addRisk">Add Risk / Issue</flux:button>
                    @endif
                </div>
            </div>
        </flux:modal>
    @endcan

    @can('update', $project)
        <flux:modal name="add-activity" flyout class="md:w-lg">
            <div class="space-y-6">
                <flux:heading size="lg">Add Note or Decision</flux:heading>

                <flux:textarea wire:model="activityNote" label="Description" rows="3" autofocus />

                <flux:select wire:model="activityType" label="Type">
                    <flux:select.option value="note">Note</flux:select.option>
                    <flux:select.option value="decision">Decision</flux:select.option>
                </flux:select>

                <div class="flex">
                    <flux:spacer />
                    <flux:button variant="primary" wire:click="addActivityNote">Add</flux:button>
                </div>
            </div>
        </flux:modal>
    @endcan

    @can('delete', $project)
        <flux:modal name="delete-project" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Delete project?</flux:heading>
                    <flux:text class="mt-2">
                        You're about to delete "{{ $project->name }}".<br>
                        This action cannot be reversed.
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button wire:click="delete" variant="danger">Delete project</flux:button>
                </div>
            </div>
        </flux:modal>
    @endcan
</div>
