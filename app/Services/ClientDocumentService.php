<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientDocumentService
{
    public function store(Client $client, UploadedFile $file, User $uploader, ?string $label = null): ClientDocument
    {
        $storedFilename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path           = $file->storeAs("clients/{$client->id}/documents", $storedFilename, 'local');

        return ClientDocument::create([
            'client_id'         => $client->id,
            'uploaded_by'       => $uploader->id,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename'   => $storedFilename,
            'mime_type'         => $file->getMimeType(),
            'file_size'         => $file->getSize(),
            'path'              => $path,
            'label'             => $label,
        ]);
    }

    public function download(ClientDocument $document): array
    {
        if (! Storage::disk('local')->exists($document->path)) {
            abort(404, 'Document file not found on storage.');
        }

        return [
            'path'     => Storage::disk('local')->path($document->path),
            'filename' => $document->original_filename,
            'mime'     => $document->mime_type,
        ];
    }

    public function delete(ClientDocument $document): void
    {
        Storage::disk('local')->delete($document->path);
        $document->delete();
    }
}
