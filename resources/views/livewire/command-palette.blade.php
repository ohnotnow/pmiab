<div>
    <flux:modal name="command-palette" class="md:w-lg">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search projects and tasks..." icon="magnifying-glass" autofocus />

        @if (strlen($search) >= 2)
            <div class="mt-4 space-y-4">
                @if ($this->results['projects']->count())
                    <div>
                        <flux:text variant="strong" size="sm">Projects</flux:text>
                        <div class="mt-1 space-y-1">
                            @foreach ($this->results['projects'] as $project)
                                <flux:link :href="route('projects.show', $project)" wire:navigate class="block">
                                    <div class="flex items-center gap-2">
                                        <flux:badge size="sm" :color="$project->rag_status->colour()">{{ $project->rag_status->label() }}</flux:badge>
                                        <span>{{ $project->name }}</span>
                                        <flux:text size="sm" variant="subtle">{{ $project->code }}</flux:text>
                                    </div>
                                </flux:link>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($this->results['tasks']->count())
                    <div>
                        <flux:text variant="strong" size="sm">Tasks</flux:text>
                        <div class="mt-1 space-y-1">
                            @foreach ($this->results['tasks'] as $task)
                                <flux:link :href="route('projects.show', $task->project) . '?tab=tasks'" wire:navigate class="block">
                                    <div class="flex items-center gap-2">
                                        <flux:badge size="sm" :color="$task->status->colour()">{{ $task->status->label() }}</flux:badge>
                                        <span>{{ $task->title }}</span>
                                        <flux:text size="sm" variant="subtle">{{ $task->project->name }}</flux:text>
                                    </div>
                                </flux:link>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($this->results['projects']->isEmpty() && $this->results['tasks']->isEmpty())
                    <flux:text variant="subtle">No results found.</flux:text>
                @endif
            </div>
        @endif
    </flux:modal>
</div>
