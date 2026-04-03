<?php

namespace App\Models;

use App\Concerns\RecordsActivity;
use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Enums\RagStatus;
use App\Mail\ProjectEndedMail;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Mail;

#[Fillable(['name', 'description', 'code', 'rag_status', 'status', 'owner_id', 'start_date', 'target_end_date', 'actual_end_date'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, RecordsActivity;

    protected static function booted(): void
    {
        static::updating(function (Project $project) {
            if ($project->isDirty('status')) {
                $oldRaw = $project->getOriginal('status');
                $old = $oldRaw instanceof ProjectStatus ? $oldRaw : ProjectStatus::from($oldRaw);
                $new = $project->status;
                $project->recordActivity(
                    ActivityType::StatusChange,
                    "Status changed from {$old->label()} to {$new->label()}",
                    ['old_status' => $old->value, 'new_status' => $new->value]
                );

                if (in_array($new, [ProjectStatus::Completed, ProjectStatus::Cancelled])) { // @phpstan-ignore function.impossibleType (enum cast)
                    if (! $project->actual_end_date) {
                        $project->actual_end_date = now();
                    }

                    $recipients = $project->members->merge(collect([$project->owner]));
                    Mail::to($recipients)->queue(new ProjectEndedMail($project));
                }
            }
        });
    }

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'rag_status' => RagStatus::class,
            'start_date' => 'date',
            'target_end_date' => 'date',
            'actual_end_date' => 'date',
        ];
    }

    // Relationships

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class)->orderBy('sort_order');
    }

    public function risks(): HasMany
    {
        return $this->hasMany(Risk::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function projectActivities(): HasMany
    {
        return $this->hasMany(Activity::class)->latest();
    }

    public function blockedBy(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'project_dependencies', 'project_id', 'blocked_by_id');
    }

    public function blocking(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'project_dependencies', 'blocked_by_id', 'project_id');
    }

    // Scopes

    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->is_admin) {
            return $query;
        }

        return $query->where('owner_id', $user->id)
            ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $user->id));
    }

    // Helpers

    public function isBlocked(): bool
    {
        return $this->blockedBy()
            ->whereNotIn('status', [ProjectStatus::Completed->value, ProjectStatus::Cancelled->value])
            ->exists();
    }

    public function isOverdue(): bool
    {
        if (! $this->target_end_date) {
            return false;
        }

        if (in_array($this->status, [ProjectStatus::Completed, ProjectStatus::Cancelled])) { // @phpstan-ignore function.impossibleType (enum cast)
            return false;
        }

        return $this->target_end_date->isPast();
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function hasMember(User $user): bool
    {
        return $this->members()->where('users.id', $user->id)->exists();
    }

    public function statusBadgeColour(): string
    {
        if ($this->status === ProjectStatus::Active) { // @phpstan-ignore identical.alwaysFalse (enum cast)
            return $this->rag_status->colour();
        }

        return $this->status->colour();
    }
}
