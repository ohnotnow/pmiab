<div>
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
                <flux:button icon="pencil" :href="route('projects.edit', $project)" wire:navigate>Edit</flux:button>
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
            <flux:text class="mt-4">Tasks will appear here.</flux:text>
        </flux:tab.panel>

        <flux:tab.panel name="risks">
            <div class="space-y-4 mt-4">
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

                @can('update', $project)
                    <div class="max-w-lg space-y-4">
                        <flux:heading size="lg">{{ $editingRiskId ? 'Edit Risk / Issue' : 'Add Risk / Issue' }}</flux:heading>

                        <flux:input wire:model="riskForm.title" label="Title" />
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

                        <div class="flex gap-2">
                            @if ($editingRiskId)
                                <flux:button variant="primary" wire:click="updateRisk">Update</flux:button>
                                <flux:button wire:click="$set('editingRiskId', null)">Cancel</flux:button>
                            @else
                                <flux:button variant="primary" wire:click="addRisk">Add Risk / Issue</flux:button>
                            @endif
                        </div>
                    </div>
                @endcan
            </div>
        </flux:tab.panel>

        <flux:tab.panel name="activity">
            <flux:text class="mt-4">Activity will appear here.</flux:text>
        </flux:tab.panel>
    </flux:tab.group>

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
