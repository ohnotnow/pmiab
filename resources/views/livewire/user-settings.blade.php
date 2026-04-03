<div>
    <flux:heading size="xl" class="mb-6">Settings</flux:heading>

    <div class="space-y-8">
        <div class="space-y-4">
            <flux:heading size="lg">API Tokens</flux:heading>
            <flux:text>Create tokens to authenticate with the API. Tokens inherit your account permissions.</flux:text>

            @if ($newToken)
                <flux:callout color="amber" icon="key">
                    <flux:callout.heading>New token created</flux:callout.heading>
                    <flux:callout.text>
                        Copy this token now — it won't be shown again.
                        <code class="text-sm break-all select-all block mt-2">{{ $newToken }}</code>
                    </flux:callout.text>
                </flux:callout>
            @endif

            <div class="flex gap-2 items-end">
                <flux:input wire:model="tokenName" label="Token name" placeholder="e.g. PowerBI, Claude Agent" />
                <flux:button wire:click="createToken" variant="primary">Create token</flux:button>
            </div>

            @if ($tokens->count())
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Name</flux:table.column>
                        <flux:table.column>Created</flux:table.column>
                        <flux:table.column>Last used</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($tokens as $token)
                            <flux:table.row :key="$token->id">
                                <flux:table.cell variant="strong">{{ $token->name }}</flux:table.cell>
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
    </div>
</div>
