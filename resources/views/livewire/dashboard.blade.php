<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    @if ($overview)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="rounded-lg bg-zinc-100 dark:bg-zinc-800 p-5">
                <flux:text variant="strong">Active</flux:text>
                <div class="text-4xl font-bold mt-1">{{ $overview['total_active'] }}</div>
                <flux:text size="sm" variant="subtle">of {{ $overview['total_projects'] }} {{ Str::plural('project', $overview['total_projects']) }}</flux:text>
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

        @if ($overview['overdue_tasks'] > 0)
            <flux:callout variant="danger" icon="exclamation-triangle" class="mb-8">
                <flux:callout.heading>{{ $overview['overdue_tasks'] }} overdue {{ Str::plural('task', $overview['overdue_tasks']) }} across all projects</flux:callout.heading>
                <flux:callout.text>
                    <flux:link :href="route('projects.index')" wire:navigate>View projects</flux:link>
                </flux:callout.text>
            </flux:callout>
        @endif

        @if ($overview['completed'] > 0)
            <flux:text size="sm" variant="subtle" class="mb-8">{{ $overview['completed'] }} {{ Str::plural('project', $overview['completed']) }} completed</flux:text>
        @endif
    @endif

    <flux:heading size="lg" class="mb-4">My Tasks</flux:heading>

    @if ($tasksByProject->isEmpty())
        <flux:text>No tasks assigned to you.</flux:text>
    @else
        <div class="space-y-6">
            @foreach ($tasksByProject as $projectId => $tasks)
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
    @endif
</div>
