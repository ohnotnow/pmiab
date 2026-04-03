<div>
    <flux:modal.trigger name="command-palette" shortcut="cmd.k">
    </flux:modal.trigger>

    <flux:modal name="command-palette" class="md:w-lg" @close="$wire.search = ''">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search projects and tasks..." icon="magnifying-glass" autofocus />

        <div class="mt-4 space-y-4">
            @if (count($this->projectCommands))
                <div>
                    <flux:text variant="strong" size="sm">{{ $project->name }}</flux:text>
                    <div class="mt-1 space-y-1">
                        @foreach ($this->projectCommands as $command)
                            @if ($command['action'] === 'changeStatus')
                                <flux:dropdown position="right">
                                    <button type="button" class="flex items-center gap-2 w-full px-2 py-1 rounded-md text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700">
                                        <flux:icon :name="$command['icon']" variant="mini" class="text-zinc-400" />
                                        <span>{{ $command['name'] }}</span>
                                        <flux:badge size="sm" :color="$project->status->colour()" class="ml-auto">{{ $project->status->label() }}</flux:badge>
                                    </button>
                                    <flux:menu>
                                        @foreach (\App\Enums\ProjectStatus::cases() as $status)
                                            <flux:menu.item wire:click="changeProjectStatus('{{ $status->value }}')">
                                                {{ $status->label() }}
                                            </flux:menu.item>
                                        @endforeach
                                    </flux:menu>
                                </flux:dropdown>
                            @else
                                <button type="button" wire:click="executeCommand('{{ $command['action'] }}')" class="flex items-center gap-2 w-full px-2 py-1 rounded-md text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700">
                                    <flux:icon :name="$command['icon']" variant="mini" class="text-zinc-400" />
                                    <span>{{ $command['name'] }}</span>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if (strlen($search) >= 2)
                @if ($this->results['projects']->count())
                    <div>
                        <flux:text variant="strong" size="sm">Projects</flux:text>
                        <div class="mt-1 space-y-1">
                            @foreach ($this->results['projects'] as $resultProject)
                                <flux:link :href="route('projects.show', $resultProject)" wire:navigate class="block">
                                    <div class="flex items-center gap-2">
                                        <flux:badge size="sm" :color="$resultProject->rag_status->colour()">{{ $resultProject->rag_status->label() }}</flux:badge>
                                        <span>{{ $resultProject->name }}</span>
                                        <flux:text size="sm" variant="subtle">{{ $resultProject->code }}</flux:text>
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

                @if ($this->results['pages']->count())
                    <div>
                        <flux:text variant="strong" size="sm">Pages</flux:text>
                        <div class="mt-1 space-y-1">
                            @foreach ($this->results['pages'] as $page)
                                <flux:link :href="route($page['route'])" wire:navigate class="block">
                                    <div class="flex items-center gap-2">
                                        <flux:icon :name="$page['icon']" variant="mini" class="text-zinc-400" />
                                        <span>{{ $page['name'] }}</span>
                                    </div>
                                </flux:link>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($this->results['projects']->isEmpty() && $this->results['tasks']->isEmpty() && $this->results['pages']->isEmpty() && ! count($this->projectCommands))
                    <flux:text variant="subtle">No results found.</flux:text>
                @endif
            @endif
        </div>
    </flux:modal>
</div>
