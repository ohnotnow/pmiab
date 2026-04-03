<?php

namespace App\Concerns;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Project;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait RecordsActivity
{
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function recordActivity(ActivityType $type, string $description, ?array $metadata = null): Activity
    {
        /** @var Activity */
        return $this->activities()->create([
            'project_id' => $this->getProjectIdForActivity(),
            'causer_id' => auth()->id(),
            'type' => $type,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    protected function getProjectIdForActivity(): ?int
    {
        if ($this instanceof Project) {
            return $this->id;
        }

        return $this->project_id ?? null;
    }
}
