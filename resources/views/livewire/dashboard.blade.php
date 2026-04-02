<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    @if ($overview)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <flux:card>
                <flux:text variant="strong" size="sm">Active Projects</flux:text>
                <flux:heading size="xl" class="mt-1">{{ $overview['total_active'] }}</flux:heading>
                <flux:text size="sm" variant="subtle">of {{ $overview['total_projects'] }} total</flux:text>
            </flux:card>

            <flux:card class="{{ $overview['green'] > 0 ? 'border-l-4 border-l-green-500' : '' }}">
                <flux:text variant="strong" size="sm">Green</flux:text>
                <flux:heading size="xl" class="mt-1">{{ $overview['green'] }}</flux:heading>
                <flux:text size="sm" variant="subtle">on track</flux:text>
            </flux:card>

            <flux:card class="{{ $overview['amber'] > 0 ? 'border-l-4 border-l-amber-500' : '' }}">
                <flux:text variant="strong" size="sm">Amber</flux:text>
                <flux:heading size="xl" class="mt-1">{{ $overview['amber'] }}</flux:heading>
                <flux:text size="sm" variant="subtle">needs attention</flux:text>
            </flux:card>

            <flux:card class="{{ $overview['red'] > 0 ? 'border-l-4 border-l-red-500' : '' }}">
                <flux:text variant="strong" size="sm">Red</flux:text>
                <flux:heading size="xl" class="mt-1">{{ $overview['red'] }}</flux:heading>
                <flux:text size="sm" variant="subtle">at risk</flux:text>
            </flux:card>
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
