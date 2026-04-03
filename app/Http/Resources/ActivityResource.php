<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Activity */
class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'description' => $this->description,
            'metadata' => $this->metadata,
            'causer' => new UserResource($this->whenLoaded('causer')),
            'subject_type' => class_basename($this->subject_type),
            'subject_id' => $this->subject_id,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
