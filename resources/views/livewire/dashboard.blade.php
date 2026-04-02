<div>
    <flux:heading size="xl" class="mb-6">My Tasks</flux:heading>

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
