<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Projects', description: 'Manage client projects')]
class ProjectController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ProjectService $projectService)
    {
    }

    #[OA\Get(
        path: '/api/projects',
        summary: 'List all projects (paginated)',
        security: [['sanctum' => []]],
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'search',    in: 'query', description: 'Search by title or description', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'status',    in: 'query', description: 'Filter by status', schema: new OA\Schema(type: 'string', enum: ['planned', 'active', 'on_hold', 'completed', 'cancelled'])),
            new OA\Parameter(name: 'client_id', in: 'query', description: 'Filter by client ID', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page',  in: 'query', description: 'Results per page', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of projects'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Project::class);

        $projects = $this->projectService->paginate(request()->integer('per_page', 15));

        return $this->success(ProjectResource::collection($projects)->response()->getData(true));
    }

    #[OA\Post(
        path: '/api/projects',
        summary: 'Create a new project',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['client_id', 'title'],
                properties: [
                    new OA\Property(property: 'client_id',   type: 'integer', example: 1),
                    new OA\Property(property: 'title',       type: 'string',  example: 'Website Redesign'),
                    new OA\Property(property: 'description', type: 'string',  example: 'Full redesign of the corporate website.'),
                    new OA\Property(property: 'budget',      type: 'number',  format: 'float', example: 18500.00),
                    new OA\Property(property: 'start_date',  type: 'string',  format: 'date', example: '2026-06-01'),
                    new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-09-30'),
                    new OA\Property(property: 'status',      type: 'string',  enum: ['planned', 'active', 'on_hold', 'completed', 'cancelled'], example: 'planned'),
                ]
            )
        ),
        tags: ['Projects'],
        responses: [
            new OA\Response(response: 201, description: 'Project created successfully'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
        ]
    )]
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $project = $this->projectService->create($request->validated(), $request->user());

        return $this->created(new ProjectResource($project->load(['client', 'creator'])), 'Project created successfully.');
    }

    #[OA\Get(
        path: '/api/projects/{project}',
        summary: 'Get a single project',
        security: [['sanctum' => []]],
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'project', in: 'path', required: true, description: 'Project ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Project details'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $project->loadMissing(['client', 'creator', 'tasks.assignee']);

        return $this->success(new ProjectResource($project));
    }

    #[OA\Put(
        path: '/api/projects/{project}',
        summary: 'Update a project',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: 'title',       type: 'string',  example: 'Website Redesign v2'),
                new OA\Property(property: 'status',      type: 'string',  enum: ['planned', 'active', 'on_hold', 'completed', 'cancelled']),
                new OA\Property(property: 'budget',      type: 'number',  example: 22000.00),
                new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-10-31'),
            ])
        ),
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'project', in: 'path', required: true, description: 'Project ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Project updated successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $updated = $this->projectService->update($project, $request->validated());

        return $this->success(new ProjectResource($updated), 'Project updated successfully.');
    }

    #[OA\Delete(
        path: '/api/projects/{project}',
        summary: 'Soft-delete a project',
        security: [['sanctum' => []]],
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'project', in: 'path', required: true, description: 'Project ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Project deleted successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $this->projectService->delete($project);

        return $this->noContent('Project deleted successfully.');
    }
}
