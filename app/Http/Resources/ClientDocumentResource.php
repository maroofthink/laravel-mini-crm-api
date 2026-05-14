<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'client_id'         => $this->client_id,
            'original_filename' => $this->original_filename,
            'mime_type'         => $this->mime_type,
            'file_size'         => $this->file_size,
            'file_size_human'   => $this->formatted_file_size,
            'label'             => $this->label,
            'download_url'      => url("api/clients/{$this->client_id}/documents/{$this->id}/download"),
            'uploaded_by'       => new UserResource($this->whenLoaded('uploader')),
            'created_at'        => $this->created_at?->toIso8601String(),
        ];
    }
}
