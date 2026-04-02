<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    @if ($overview)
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

        @if ($overview['troubled_projects']->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                @foreach ($overview['troubled_projects'] as $project)
                    <flux:link :href="route('projects.show', $project)" wire:navigate class="block no-underline!">
                        <div class="rounded-lg p-5 {{ $project->rag_status === \App\Enums\RagStatus::Red ? 'bg-red-50 dark:bg-red-950/30' : 'bg-amber-50 dark:bg-amber-950/30' }}">
                            <div class="text-xl font-semibold">{{ $project->name }}</div>
                            <div class="text-lg mt-1">{{ $project->owner->forenames }} {{ $project->owner->surname }}</div>
                            <div class="mt-2 text-base opacity-75">
                                @if ($project->isOverdue())
                                    Overdue — was due {{ $project->target_end_date->format('d M Y') }}
                                @elseif ($project->target_end_date)
                                    Due {{ $project->target_end_date->format('d M Y') }}
                                @endif
                                @if ($project->overdue_task_count > 0 || $project->open_risk_count > 0)
                                    <span class="mx-1">&middot;</span>
                                    @if ($project->overdue_task_count > 0)
                                        {{ $project->overdue_task_count }} overdue {{ Str::plural('task', $project->overdue_task_count) }}
                                    @endif
                                    @if ($project->overdue_task_count > 0 && $project->open_risk_count > 0), @endif
                                    @if ($project->open_risk_count > 0)
                                        {{ $project->open_risk_count }} open {{ Str::plural('risk', $project->open_risk_count) }}
                                    @endif
                                @endif
                            </div>
                        </div>
                    </flux:link>
                @endforeach
            </div>
        @endif
    @endif

    @if ($myTasksByProject->isNotEmpty())
        <flux:separator class="my-8" />

        <flux:heading size="lg" class="mb-4">My Tasks</flux:heading>
        <div class="space-y-6">
            @foreach ($myTasksByProject as $projectId => $tasks)
                <div>
                    <flux:text variant="strong" class="mb-2">
                        <flux:link :href="route('projects.show', $tasks->first()->project)" wire:navigate>{{ $tasks->first()->project->name }}</flux:link>
                    </flux:text>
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
