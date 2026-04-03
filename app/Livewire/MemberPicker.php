<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class MemberPicker extends Component
{
    #[Modelable]
    public array $selectedIds = [];

    public string $search = '';

    public function render(): View
    {
        $term = '%'.mb_strtolower($this->search).'%';

        $users = User::query()
            ->when($this->search, fn ($q) => $q->where(fn ($q) => $q
                ->whereRaw('LOWER(forenames) LIKE ?', [$term])
                ->orWhereRaw('LOWER(surname) LIKE ?', [$term])
            ))
            ->withCount([
                'assignedTasks as ongoing_count' => fn ($q) => $q->where('status', 'in_progress'),
                'assignedTasks as upcoming_count' => fn ($q) => $q->whereIn('status', ['backlog', 'todo']),
            ])
            ->orderBy('surname')
            ->get();

        return view('livewire.member-picker', ['users' => $users]);
    }
}
