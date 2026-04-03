<div class="space-y-2">
    <flux:input wire:model.live.debounce.300ms="search" placeholder="Search users..." icon="magnifying-glass" size="sm" />

    <flux:checkbox.group wire:model="selectedIds" variant="cards" label="Members" class="grid grid-cols-2 gap-2">
        @foreach($users as $user)
            <flux:checkbox :value="$user->id">
                <flux:checkbox.indicator />
                <div class="flex-1">
                    <flux:heading size="sm">{{ $user->forenames }} {{ $user->surname }}</flux:heading>
                    <div class="flex gap-1 mt-1">
                        <flux:badge size="sm" color="amber">{{ $user->ongoing_count }} Ongoing</flux:badge>
                        <flux:badge size="sm" color="sky">{{ $user->upcoming_count }} Upcoming</flux:badge>
                    </div>
                </div>
            </flux:checkbox>
        @endforeach
    </flux:checkbox.group>
</div>
