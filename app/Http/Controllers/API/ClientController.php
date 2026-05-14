<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Services\ClientService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Clients', description: 'Create and manage CRM clients')]
class ClientController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ClientService $clientService)
    {
    }

    #[OA\Get(
        path: '/api/clients',
        summary: 'List all clients (paginated)',
        security: [['sanctum' => []]],
        tags: ['Clients'],
        parameters: [
            new OA\Parameter(name: 'search',   in: 'query', description: 'Search by name, email, phone, or company', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'status',   in: 'query', description: 'Filter by status', schema: new OA\Schema(type: 'string', enum: ['active', 'inactive', 'archived'])),
            new OA\Parameter(name: 'company',  in: 'query', description: 'Filter by company name', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Results per page (default 15)', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of clients'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Client::class);

        $clients = $this->clientService->paginate(request()->integer('per_page', 15));

        return $this->success(ClientResource::collection($clients)->response()->getData(true));
    }

    #[OA\Post(
        path: '/api/clients',
        summary: 'Create a new client',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email'],
                properties: [
                    new OA\Property(property: 'name',         type: 'string',  example: 'Sarah Johnson'),
                    new OA\Property(property: 'email',        type: 'string',  format: 'email', example: 'sarah@acme.com'),
                    new OA\Property(property: 'phone',        type: 'string',  example: '+1-415-555-0199'),
                    new OA\Property(property: 'company_name', type: 'string',  example: 'Acme Corporation'),
                    new OA\Property(property: 'address',      type: 'string',  example: '123 Main St, San Francisco, CA 94105'),
                    new OA\Property(property: 'status',       type: 'string',  enum: ['active', 'inactive', 'archived'], example: 'active'),
                    new OA\Property(property: 'notes',        type: 'string',  example: 'Enterprise client, requires weekly sync.'),
                ]
            )
        ),
        tags: ['Clients'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Client created successfully',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: true),
                    new OA\Property(property: 'message', type: 'string',  example: 'Client created successfully.'),
                    new OA\Property(property: 'data',    ref: '#/components/schemas/Client'),
                ])
            ),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
        ]
    )]
    public function store(StoreClientRequest $request): JsonResponse
    {
        $this->authorize('create', Client::class);

        $client = $this->clientService->create($request->validated(), $request->user());

        return $this->created(new ClientResource($client->load('creator')), 'Client created successfully.');
    }

    #[OA\Get(
        path: '/api/clients/{client}',
        summary: 'Get a single client',
        security: [['sanctum' => []]],
        tags: ['Clients'],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, description: 'Client ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Client details', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'success', type: 'boolean', example: true),
                new OA\Property(property: 'data',    ref: '#/components/schemas/Client'),
            ])),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        $client->loadMissing(['creator', 'projects', 'documents.uploader']);

        return $this->success(new ClientResource($client));
    }

    #[OA\Put(
        path: '/api/clients/{client}',
        summary: 'Update a client',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: 'name',         type: 'string',  example: 'Sarah Johnson'),
                new OA\Property(property: 'email',        type: 'string',  format: 'email', example: 'sarah@acme.com'),
                new OA\Property(property: 'phone',        type: 'string',  example: '+1-415-555-0199'),
                new OA\Property(property: 'company_name', type: 'string',  example: 'Acme Corporation'),
                new OA\Property(property: 'address',      type: 'string',  example: '123 Main St, San Francisco, CA'),
                new OA\Property(property: 'status',       type: 'string',  enum: ['active', 'inactive', 'archived']),
                new OA\Property(property: 'notes',        type: 'string',  example: 'Updated notes.'),
            ])
        ),
        tags: ['Clients'],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, description: 'Client ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Client updated successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $this->authorize('update', $client);

        $updated = $this->clientService->update($client, $request->validated());

        return $this->success(new ClientResource($updated), 'Client updated successfully.');
    }

    #[OA\Delete(
        path: '/api/clients/{client}',
        summary: 'Soft-delete a client',
        security: [['sanctum' => []]],
        tags: ['Clients'],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, description: 'Client ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Client deleted successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function destroy(Client $client): JsonResponse
    {
        $this->authorize('delete', $client);

        $this->clientService->delete($client);

        return $this->noContent('Client deleted successfully.');
    }
}
