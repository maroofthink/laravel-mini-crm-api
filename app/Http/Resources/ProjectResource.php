<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'client_id'   => $this->client_id,
            'client'      => new ClientResource($this->whenLoaded('client')),
            'title'       => $this->title,
            'description' => $this->description,
            'budget'      => $this->budget ? (float) $this->budget : null,
            'start_date'  => $this->start_date?->toDateString(),
            'due_date'    => $this->due_date?->toDateString(),
            'status'      => $this->status,
            'tasks_count' => $this->whenCounted('tasks'),
            'tasks'       => TaskResource::collection($this->whenLoaded('tasks')),
            'created_by'  => new UserResource($this->whenLoaded('creator')),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
