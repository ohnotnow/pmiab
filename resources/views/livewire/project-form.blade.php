<div>
    <flux:heading size="xl" class="mb-6">{{ $isEditing ? 'Edit Project' : 'New Project' }}</flux:heading>

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <flux:input wire:model="name" label="Name" />

        <flux:input wire:model="code" label="Code" placeholder="e.g. PFX-001" />

        <flux:textarea wire:model="description" label="Description" rows="3" />

        <flux:select wire:model="owner_id" label="Owner" placeholder="Select owner...">
            @foreach ($users as $user)
                <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
            @endforeach
        </flux:select>

        @if ($isEditing)
            <flux:select wire:model="status" label="Status">
                @foreach ($statuses as $statusOption)
                    <flux:select.option :value="$statusOption->value">{{ $statusOption->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <flux:input type="date" wire:model="start_date" label="Start Date" />
            <flux:input type="date" wire:model="target_end_date" label="Target End Date" />
        </div>

        <flux:select wire:model="member_ids" label="Members" variant="listbox" multiple searchable placeholder="Select members...">
            @foreach ($users as $user)
                <flux:select.option :value="$user->id">{{ $user->forenames }} {{ $user->surname }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex gap-4">
            <flux:button type="submit" variant="primary">{{ $isEditing ? 'Update Project' : 'Create Project' }}</flux:button>
            <flux:button :href="route('projects.index')" wire:navigate>Cancel</flux:button>
        </div>
    </form>
</div>
