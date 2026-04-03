<?php

namespace App\Livewire;

use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;
use Livewire\Component;

class UserSettings extends Component
{
    public string $tokenName = '';

    public ?string $newToken = null;

    public function createToken(): void
    {
        $this->validate([
            'tokenName' => ['required', 'string', 'max:255'],
        ]);

        $token = auth()->user()->createToken($this->tokenName);

        $this->newToken = $token->plainTextToken;
        $this->tokenName = '';
        $this->modal('create-token')->close();
    }

    public function revokeToken(int $tokenId): void
    {
        $query = auth()->user()->is_admin
            ? PersonalAccessToken::where('id', $tokenId)
            : auth()->user()->tokens()->where('id', $tokenId);

        $query->delete();
    }

    public function render(): View
    {
        $tokens = auth()->user()->is_admin
            ? PersonalAccessToken::with('tokenable')->orderBy('created_at', 'desc')->get()
            : auth()->user()->tokens()->orderBy('created_at', 'desc')->get();

        return view('livewire.user-settings', [
            'tokens' => $tokens,
        ]);
    }
}
