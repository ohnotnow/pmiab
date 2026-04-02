<?php

namespace App\Models;

use App\Concerns\RecordsActivity;
use App\Enums\ActivityType;
use App\Enums\RiskStatus;
use App\Enums\RiskType;
use Database\Factories\RiskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'title', 'description', 'owner_id', 'status', 'type'])]
class Risk extends Model
{
    /** @use HasFactory<RiskFactory> */
    use HasFactory, RecordsActivity;

    protected static function booted(): void
    {
        static::updating(function (Risk $risk) {
            if ($risk->isDirty('status')) {
                $oldRaw = $risk->getOriginal('status');
                $old = $oldRaw instanceof RiskStatus ? $oldRaw : RiskStatus::from($oldRaw);
                $new = $risk->status;
                $risk->recordActivity(
                    ActivityType::StatusChange,
                    "Risk status changed from {$old->label()} to {$new->label()}",
                    ['old_status' => $old->value, 'new_status' => $new->value]
                );
            }
        });
    }

    protected function casts(): array
    {
        return [
            'status' => RiskStatus::class,
            'type' => RiskType::class,
        ];
    }

    // Relationships

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
