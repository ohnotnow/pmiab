<?php

use App\Livewire\Dashboard;
use App\Livewire\ProjectIndex;
use App\Livewire\ProjectShow;
use App\Livewire\UserIndex;
use App\Livewire\UserSettings;
use Illuminate\Support\Facades\Route;

require __DIR__.'/sso-auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('home');

    Route::get('/projects', ProjectIndex::class)->name('projects.index');
    Route::get('/projects/{project}', ProjectShow::class)->name('projects.show');

    Route::get('/settings', UserSettings::class)->name('settings');

    Route::get('/admin/users', UserIndex::class)->name('admin.users.index');
});
