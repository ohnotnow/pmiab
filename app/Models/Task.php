<?php

namespace App\Models;

use App\Concerns\RecordsActivity;
use App\Enums\ActivityType;
use App\Enums\TaskStatus;
use App\Enums\TShirtSize;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['project_id', 'milestone_id', 'title', 'description', 'status', 'assignee_id', 'due_date', 't_shirt_size', 'sort_order'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory, RecordsActivity;

    protected static function booted(): void
    {
        static::updating(function (Task $task) {
            if ($task->isDirty('status')) {
                $oldRaw = $task->getOriginal('status');
                $old = $oldRaw instanceof TaskStatus ? $oldRaw : TaskStatus::from($oldRaw);
                $new = $task->status;
                $task->recordActivity(
                    ActivityType::StatusChange,
                    "Task status changed from {$old->label()} to {$new->label()}",
                    ['old_status' => $old->value, 'new_status' => $new->value]
                );
            }
        });
    }

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            't_shirt_size' => TShirtSize::class,
            'due_date' => 'date',
        ];
    }

    // Relationships

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function blockedBy(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'task_dependencies', 'task_id', 'blocked_by_id');
    }

    public function blocking(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'task_dependencies', 'blocked_by_id', 'task_id');
    }

    // Scopes

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->where('status', '!=', TaskStatus::Done->value);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('assignee_id', $user->id);
    }

    // Helpers

    public function isOverdue(): bool
    {
        if (! $this->due_date) {
            return false;
        }

        return $this->due_date->isPast() && $this->status !== TaskStatus::Done; // @phpstan-ignore notIdentical.alwaysTrue (enum cast)
    }

    public function isBlocked(): bool
    {
        return $this->blockedBy()->where('status', '!=', TaskStatus::Done->value)->exists();
    }
}
