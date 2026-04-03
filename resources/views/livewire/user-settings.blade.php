<div>
    <livewire:command-palette />

    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Settings</flux:heading>
        <flux:modal.trigger name="create-token">
            <flux:button variant="primary" icon="plus" size="sm">Create token</flux:button>
        </flux:modal.trigger>
    </div>

    <div class="space-y-4">
        <flux:heading size="lg">API Tokens</flux:heading>
        <flux:text>Tokens authenticate with the API and inherit account permissions.</flux:text>

        @if ($newToken)
            <flux:callout color="amber" icon="key">
                <flux:callout.heading>New token created</flux:callout.heading>
                <flux:callout.text>
                    Copy this token now — it won't be shown again.
                    <code class="text-sm break-all select-all block mt-2">{{ $newToken }}</code>
                </flux:callout.text>
            </flux:callout>
        @endif

        @if ($tokens->count())
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    @if (auth()->user()->is_admin)
                        <flux:table.column>Owner</flux:table.column>
                    @endif
                    <flux:table.column>Created</flux:table.column>
                    <flux:table.column>Last used</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($tokens as $token)
                        <flux:table.row :key="$token->id">
                            <flux:table.cell variant="strong">{{ $token->name }}</flux:table.cell>
                            @if (auth()->user()->is_admin)
                                <flux:table.cell>{{ $token->tokenable->forenames }} {{ $token->tokenable->surname }}</flux:table.cell>
                            @endif
                            <flux:table.cell>{{ $token->created_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $token->last_used_at?->format('d M Y H:i') ?? 'Never' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:button size="xs" variant="danger" wire:click="revokeToken({{ $token->id }})" wire:confirm="Revoke this token? Any integrations using it will stop working.">Revoke</flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @else
            <flux:text>No API tokens yet.</flux:text>
        @endif
    </div>

    <flux:modal name="create-token" flyout class="md:w-lg">
        <div class="space-y-6">
            <flux:heading size="lg">Create API Token</flux:heading>
            <flux:text>Give the token a descriptive name so you can identify it later.</flux:text>

            <flux:input wire:model="tokenName" label="Token name" placeholder="e.g. PowerBI, Claude Agent" />

            <div class="flex">
                <flux:spacer />
                <flux:button wire:click="createToken" variant="primary">Create token</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
