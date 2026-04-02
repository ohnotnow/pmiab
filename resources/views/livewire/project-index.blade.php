<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Projects</flux:heading>
        <flux:modal.trigger name="create-project">
            <flux:button variant="primary" icon="plus">New Project</flux:button>
        </flux:modal.trigger>
    </div>

    @if ($projects->isEmpty())
        <flux:text>No projects yet.</flux:text>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Code</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Owner</flux:table.column>
                <flux:table.column>Target End</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($projects as $project)
                    <flux:table.row :key="$project->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-2">
                                @if ($project->status === \App\Enums\ProjectStatus::Active && $project->rag_status === \App\Enums\RagStatus::Red)
                                    <span class="shrink-0 size-2.5 rounded-full bg-red-500 animate-pulse" title="At risk"></span>
                                @elseif ($project->status === \App\Enums\ProjectStatus::Active && $project->rag_status === \App\Enums\RagStatus::Amber)
                                    <span class="shrink-0 size-2.5 rounded-full bg-amber-500" title="Needs attention"></span>
                                @endif
                                <flux:link :href="route('projects.show', $project)" wire:navigate>{{ $project->name }}</flux:link>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>{{ $project->code }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$project->statusBadgeColour()" inset="top bottom">{{ $project->status->label() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $project->owner->forenames }} {{ $project->owner->surname }}</flux:table.cell>
                        <flux:table.cell>{{ $project->target_end_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif

    <flux:modal name="create-project" flyout class="md:w-lg">
        <div class="space-y-6">
            <flux:heading size="lg">New Project</flux:heading>

            <flux:input wire:model="createForm.name" label="Name" />
            <flux:input wire:model="createForm.code" label="Code" placeholder="e.g. PFX-001" />
            <flux:textarea wire:model="createForm.description" label="Description" rows="3" />

            <flux:select wire:model="createForm.owner_id" label="Owner" placeholder="Select owner...">
                @foreach ($users as $user)
                    <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid grid-cols-2 gap-4">
                <flux:input type="date" wire:model="createForm.start_date" label="Start Date" />
                <flux:input type="date" wire:model="createForm.target_end_date" label="Target End Date" />
            </div>

            <flux:select wire:model="createForm.member_ids" label="Members" variant="listbox" multiple searchable placeholder="Select members...">
                @foreach ($users as $user)
                    <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="createProject">Create Project</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
