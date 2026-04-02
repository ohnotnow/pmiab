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
            <flux:text class="mt-4">Milestones will appear here.</flux:text>
        </flux:tab.panel>

        <flux:tab.panel name="tasks">
            <flux:text class="mt-4">Tasks will appear here.</flux:text>
        </flux:tab.panel>

        <flux:tab.panel name="risks">
            <flux:text class="mt-4">Risks will appear here.</flux:text>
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
