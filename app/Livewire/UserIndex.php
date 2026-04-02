<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\View\View;
use Livewire\Component;

class UserIndex extends Component
{
    public array $userForm = [
        'username' => '',
        'forenames' => '',
        'surname' => '',
        'email' => '',
        'is_staff' => true,
        'is_admin' => false,
        'password' => '',
    ];

    public $editingUserId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()->is_admin, 403);
    }

    public function createUser(): void
    {
        $validated = $this->validate([
            'userForm.username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'userForm.forenames' => ['required', 'string', 'max:255'],
            'userForm.surname' => ['required', 'string', 'max:255'],
            'userForm.email' => ['required', 'email', 'unique:users,email'],
            'userForm.is_staff' => ['boolean'],
            'userForm.is_admin' => ['boolean'],
            'userForm.password' => ['required', 'string', 'min:8'],
        ]);

        $data = $validated['userForm'];
        $data['password'] = bcrypt($data['password']);

        User::create($data);

        $this->resetUserForm();
        $this->modal('create-user')->close();
    }

    public function editUser(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingUserId = $user->id;
        $this->userForm = [
            'username' => $user->username,
            'forenames' => $user->forenames,
            'surname' => $user->surname,
            'email' => $user->email,
            'is_staff' => $user->is_staff,
            'is_admin' => $user->is_admin,
            'password' => '',
        ];

        $this->modal('create-user')->show();
    }

    public function updateUser(): void
    {
        $user = User::findOrFail($this->editingUserId);

        $rules = [
            'userForm.username' => ['required', 'string', 'max:255', "unique:users,username,{$user->id}"],
            'userForm.forenames' => ['required', 'string', 'max:255'],
            'userForm.surname' => ['required', 'string', 'max:255'],
            'userForm.email' => ['required', 'email', "unique:users,email,{$user->id}"],
            'userForm.is_staff' => ['boolean'],
            'userForm.is_admin' => ['boolean'],
            'userForm.password' => ['nullable', 'string', 'min:8'],
        ];

        $validated = $this->validate($rules);

        $data = $validated['userForm'];
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $user->update($data);

        $this->resetUserForm();
        $this->modal('create-user')->close();
    }

    public function render(): View
    {
        $users = User::orderBy('surname')->orderBy('forenames')->get();

        return view('livewire.user-index', ['users' => $users]);
    }

    private function resetUserForm(): void
    {
        $this->userForm = ['username' => '', 'forenames' => '', 'surname' => '', 'email' => '', 'is_staff' => true, 'is_admin' => false, 'password' => ''];
        $this->editingUserId = null;
    }
}
