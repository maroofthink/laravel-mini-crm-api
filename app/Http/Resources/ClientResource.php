<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'company_name' => $this->company_name,
            'address'      => $this->address,
            'status'       => $this->status,
            'notes'        => $this->notes,
            'created_by'   => new UserResource($this->whenLoaded('creator')),
            'projects'     => ProjectResource::collection($this->whenLoaded('projects')),
            'documents'    => ClientDocumentResource::collection($this->whenLoaded('documents')),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
