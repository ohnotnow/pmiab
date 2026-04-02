<?php

use App\Livewire\HomePage;
use App\Livewire\ProjectForm;
use App\Livewire\ProjectIndex;
use App\Livewire\ProjectShow;
use Illuminate\Support\Facades\Route;

require __DIR__.'/sso-auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/', HomePage::class)->name('home');

    Route::get('/projects', ProjectIndex::class)->name('projects.index');
    Route::get('/projects/create', ProjectForm::class)->name('projects.create');
    Route::get('/projects/{project}', ProjectShow::class)->name('projects.show');
    Route::get('/projects/{project}/edit', ProjectForm::class)->name('projects.edit');
});
