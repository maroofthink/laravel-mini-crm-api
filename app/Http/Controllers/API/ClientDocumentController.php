<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientDocument\StoreClientDocumentRequest;
use App\Http\Resources\ClientDocumentResource;
use App\Models\Client;
use App\Models\ClientDocument;
use App\Services\ClientDocumentService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[OA\Tag(name: 'Client Documents', description: 'Upload, download, and delete documents attached to clients')]
class ClientDocumentController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ClientDocumentService $documentService)
    {
    }

    #[OA\Get(
        path: '/api/clients/{client}/documents',
        summary: 'List all documents for a client',
        security: [['sanctum' => []]],
        tags: ['Client Documents'],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, description: 'Client ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'List of client documents'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function index(Client $client): JsonResponse
    {
        $this->authorize('viewAny', ClientDocument::class);

        $documents = $client->documents()->with('uploader')->latest()->get();

        return $this->success(ClientDocumentResource::collection($documents));
    }

    #[OA\Post(
        path: '/api/clients/{client}/documents',
        summary: 'Upload a document for a client',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['document'],
                    properties: [
                        new OA\Property(property: 'document', type: 'string', format: 'binary', description: 'File to upload (max 20 MB)'),
                        new OA\Property(property: 'label',    type: 'string', example: 'Signed Contract'),
                    ]
                )
            )
        ),
        tags: ['Client Documents'],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, description: 'Client ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 201, description: 'Document uploaded successfully'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
        ]
    )]
    public function store(StoreClientDocumentRequest $request, Client $client): JsonResponse
    {
        $this->authorize('create', ClientDocument::class);

        $document = $this->documentService->store(
            $client,
            $request->file('document'),
            $request->user(),
            $request->input('label')
        );

        return $this->created(new ClientDocumentResource($document->load('uploader')), 'Document uploaded successfully.');
    }

    #[OA\Get(
        path: '/api/clients/{client}/documents/{document}/download',
        summary: 'Download a client document',
        security: [['sanctum' => []]],
        tags: ['Client Documents'],
        parameters: [
            new OA\Parameter(name: 'client',   in: 'path', required: true, description: 'Client ID',   schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'document', in: 'path', required: true, description: 'Document ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Binary file download'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function download(Client $client, ClientDocument $document): BinaryFileResponse
    {
        $this->authorize('view', $document);

        abort_if($document->client_id !== $client->id, 404);

        $file = $this->documentService->download($document);

        return response()->download($file['path'], $file['filename'], [
            'Content-Type' => $file['mime'],
        ]);
    }

    #[OA\Delete(
        path: '/api/clients/{client}/documents/{document}',
        summary: 'Delete a client document',
        security: [['sanctum' => []]],
        tags: ['Client Documents'],
        parameters: [
            new OA\Parameter(name: 'client',   in: 'path', required: true, description: 'Client ID',   schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'document', in: 'path', required: true, description: 'Document ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Document deleted successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function destroy(Client $client, ClientDocument $document): JsonResponse
    {
        $this->authorize('delete', $document);

        abort_if($document->client_id !== $client->id, 404);

        $this->documentService->delete($document);

        return $this->noContent('Document deleted successfully.');
    }
}
