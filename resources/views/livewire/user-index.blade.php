<div>
    <livewire:command-palette />

    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Users</flux:heading>
        <flux:modal.trigger name="create-user">
            <flux:button variant="primary" icon="plus">Add User</flux:button>
        </flux:modal.trigger>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Username</flux:table.column>
            <flux:table.column>Email</flux:table.column>
            <flux:table.column>Role</flux:table.column>
            <flux:table.column>Actions</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($users as $user)
                <flux:table.row :key="$user->id">
                    <flux:table.cell variant="strong">{{ $user->forenames }} {{ $user->surname }}</flux:table.cell>
                    <flux:table.cell>{{ $user->username }}</flux:table.cell>
                    <flux:table.cell>{{ $user->email }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($user->is_admin)
                            <flux:badge size="sm" color="violet" inset="top bottom">Admin</flux:badge>
                        @elseif ($user->is_staff)
                            <flux:badge size="sm" color="sky" inset="top bottom">Staff</flux:badge>
                        @else
                            <flux:badge size="sm" color="zinc" inset="top bottom">Student</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="xs" wire:click="editUser({{ $user->id }})">Edit</flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="create-user" flyout class="md:w-lg">
        <div class="space-y-6">
            <flux:heading size="lg">{{ $editingUserId ? 'Edit User' : 'Add User' }}</flux:heading>

            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="userForm.forenames" label="Forenames" />
                <flux:input wire:model="userForm.surname" label="Surname" />
            </div>

            <flux:input wire:model="userForm.username" label="Username" />
            <flux:input wire:model="userForm.email" label="Email" type="email" />
            <flux:input wire:model="userForm.password" label="{{ $editingUserId ? 'Password (leave blank to keep current)' : 'Password' }}" type="password" />

            <div class="flex gap-6">
                <flux:switch wire:model="userForm.is_staff" label="Staff" />
                <flux:switch wire:model="userForm.is_admin" label="Admin" />
            </div>

            <div class="flex">
                <flux:spacer />
                @if ($editingUserId)
                    <flux:button variant="primary" wire:click="updateUser">Update User</flux:button>
                @else
                    <flux:button variant="primary" wire:click="createUser">Add User</flux:button>
                @endif
            </div>
        </div>
    </flux:modal>
</div>
