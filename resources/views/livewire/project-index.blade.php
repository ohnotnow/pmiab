<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Projects</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('projects.create')" wire:navigate>New Project</flux:button>
    </div>

    @if ($projects->isEmpty())
        <flux:text>No projects yet.</flux:text>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Code</flux:table.column>
                <flux:table.column>RAG</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Owner</flux:table.column>
                <flux:table.column>Target End</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($projects as $project)
                    <flux:table.row :key="$project->id">
                        <flux:table.cell variant="strong">
                            <flux:link :href="route('projects.show', $project)" wire:navigate>{{ $project->name }}</flux:link>
                        </flux:table.cell>
                        <flux:table.cell>{{ $project->code }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$project->rag_status->colour()" inset="top bottom">{{ $project->rag_status->label() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$project->status->colour()" inset="top bottom">{{ $project->status->label() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $project->owner->forenames }} {{ $project->owner->surname }}</flux:table.cell>
                        <flux:table.cell>{{ $project->target_end_date?->format('d M Y') ?? '—' }}</flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</div>
