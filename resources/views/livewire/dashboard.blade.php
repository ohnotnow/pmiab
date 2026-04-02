<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    @if ($overview)
        {{-- RAG summary cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="rounded-lg bg-zinc-100 dark:bg-zinc-800 p-5">
                <flux:text variant="strong">Active</flux:text>
                <div class="text-4xl font-bold mt-1">{{ $overview['total_active'] }}</div>
                <flux:text size="sm" variant="subtle">of {{ $overview['total_projects'] }} total</flux:text>
            </div>

            <div class="rounded-lg bg-green-100 dark:bg-green-900/40 p-5">
                <flux:text variant="strong">On Track</flux:text>
                <div class="text-4xl font-bold mt-1">{{ $overview['green'] }}</div>
            </div>

            <div class="rounded-lg bg-amber-100 dark:bg-amber-900/40 p-5">
                <flux:text variant="strong">Needs Attention</flux:text>
                <div class="text-4xl font-bold mt-1">{{ $overview['amber'] }}</div>
            </div>

            <div class="rounded-lg bg-red-100 dark:bg-red-900/40 p-5">
                <flux:text variant="strong">At Risk</flux:text>
                <div class="text-4xl font-bold mt-1">{{ $overview['red'] }}</div>
            </div>
        </div>

        {{-- Red projects: what's on fire? --}}
        @if ($overview['red_projects']->count())
            <div class="mb-8">
                <flux:heading size="lg" class="mb-3">Projects At Risk</flux:heading>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Project</flux:table.column>
                        <flux:table.column>Owner</flux:table.column>
                        <flux:table.column>Target End</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($overview['red_projects'] as $project)
                            <flux:table.row :key="$project->id" class="bg-red-50 dark:bg-red-950/30">
                                <flux:table.cell variant="strong">
                                    <flux:link :href="route('projects.show', $project)" wire:navigate>{{ $project->name }}</flux:link>
                                </flux:table.cell>
                                <flux:table.cell>{{ $project->owner->forenames }} {{ $project->owner->surname }}</flux:table.cell>
                                <flux:table.cell>{{ $project->target_end_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        @endif

        {{-- Amber projects: what needs a nudge? --}}
        @if ($overview['amber_projects']->count())
            <div class="mb-8">
                <flux:heading size="lg" class="mb-3">Needs Attention</flux:heading>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Project</flux:table.column>
                        <flux:table.column>Owner</flux:table.column>
                        <flux:table.column>Target End</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($overview['amber_projects'] as $project)
                            <flux:table.row :key="$project->id">
                                <flux:table.cell variant="strong">
                                    <flux:link :href="route('projects.show', $project)" wire:navigate>{{ $project->name }}</flux:link>
                                </flux:table.cell>
                                <flux:table.cell>{{ $project->owner->forenames }} {{ $project->owner->surname }}</flux:table.cell>
                                <flux:table.cell>{{ $project->target_end_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        @endif

        {{-- Overdue tasks: whose problem is this? --}}
        @if ($overview['overdue_tasks']->count())
            <div class="mb-8">
                <flux:heading size="lg" class="mb-3">Overdue Tasks</flux:heading>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Task</flux:table.column>
                        <flux:table.column>Project</flux:table.column>
                        <flux:table.column>Assigned To</flux:table.column>
                        <flux:table.column>Due</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($overview['overdue_tasks'] as $task)
                            <flux:table.row :key="$task->id">
                                <flux:table.cell variant="strong">{{ $task->title }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:link :href="route('projects.show', $task->project)" wire:navigate>{{ $task->project->name }}</flux:link>
                                </flux:table.cell>
                                <flux:table.cell>{{ $task->assignee?->forenames }} {{ $task->assignee?->surname }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge size="sm" color="red" inset="top bottom">{{ $task->due_date->format('d M Y') }}</flux:badge>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        @endif

        {{-- Recent activity: what's been happening? --}}
        @if ($overview['recent_activity']->count())
            <div class="mb-8">
                <flux:heading size="lg" class="mb-3">Recent Activity</flux:heading>
                <div class="space-y-3">
                    @foreach ($overview['recent_activity'] as $activity)
                        <div class="flex items-start gap-3">
                            <flux:badge size="sm" :color="$activity->type->colour()">{{ $activity->type->label() }}</flux:badge>
                            <div>
                                <flux:text>
                                    <flux:link :href="route('projects.show', $activity->project)" wire:navigate>{{ $activity->project->name }}</flux:link>
                                    — {{ $activity->description }}
                                </flux:text>
                                <flux:text size="sm" variant="subtle">
                                    {{ $activity->causer?->forenames }} {{ $activity->causer?->surname }}
                                    &middot; {{ $activity->created_at->diffForHumans() }}
                                </flux:text>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    {{-- My tasks: personal work --}}
    @if ($myTasksByProject->isNotEmpty())
        <div class="mb-8">
            <flux:heading size="lg" class="mb-4">My Tasks</flux:heading>
            <div class="space-y-6">
                @foreach ($myTasksByProject as $projectId => $tasks)
                    <div>
                        <flux:heading size="lg" class="mb-2">
                            <flux:link :href="route('projects.show', $tasks->first()->project)" wire:navigate>{{ $tasks->first()->project->name }}</flux:link>
                        </flux:heading>
                        <flux:table>
                            <flux:table.columns>
                                <flux:table.column>Title</flux:table.column>
                                <flux:table.column>Status</flux:table.column>
                                <flux:table.column>Due</flux:table.column>
                            </flux:table.columns>
                            <flux:table.rows>
                                @foreach ($tasks as $task)
                                    <flux:table.row :key="$task->id">
                                        <flux:table.cell variant="strong">
                                            {{ $task->title }}
                                            @if ($task->isOverdue())
                                                <flux:badge size="sm" color="red" inset="top bottom">Overdue</flux:badge>
                                            @endif
                                        </flux:table.cell>
                                        <flux:table.cell>
                                            <flux:badge size="sm" :color="$task->status->colour()" inset="top bottom">{{ $task->status->label() }}</flux:badge>
                                        </flux:table.cell>
                                        <flux:table.cell>{{ $task->due_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                                    </flux:table.row>
                                @endforeach
                            </flux:table.rows>
                        </flux:table>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
