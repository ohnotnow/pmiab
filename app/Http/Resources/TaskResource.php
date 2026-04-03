<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Task */
class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'assignee' => new UserResource($this->whenLoaded('assignee')),
            'milestone' => $this->whenLoaded('milestone', fn () => $this->milestone?->name),
            'due_date' => $this->due_date?->toDateString(),
            't_shirt_size' => $this->t_shirt_size?->value,
            't_shirt_size_label' => $this->t_shirt_size?->label(),
            'is_overdue' => $this->isOverdue(),
            'is_blocked' => $this->isBlocked(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
