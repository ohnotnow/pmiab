<?php

use App\Http\Controllers\Api\V1\ActivityController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\RiskController;
use App\Http\Controllers\Api\V1\SummaryController;
use App\Http\Controllers\Api\V1\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::get('/projects/{project}/tasks', [TaskController::class, 'index']);
    Route::get('/projects/{project}/risks', [RiskController::class, 'index']);
    Route::get('/projects/{project}/activity', [ActivityController::class, 'index']);

    Route::patch('/projects/{project}/rag-status', [ProjectController::class, 'updateRagStatus']);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::post('/projects/{project}/activity', [ActivityController::class, 'store']);

    Route::get('/summary/overview', [SummaryController::class, 'overview']);
    Route::get('/summary/at-risk', [SummaryController::class, 'atRisk']);
    Route::get('/summary/weekly-changes', [SummaryController::class, 'weeklyChanges']);
});
