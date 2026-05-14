<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Requests\Task\UpdateTaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Tasks', description: 'Manage project tasks and update their statuses')]
class TaskController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly TaskService $taskService)
    {
    }

    #[OA\Get(
        path: '/api/tasks',
        summary: 'List all tasks (paginated)',
        security: [['sanctum' => []]],
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'search',      in: 'query', description: 'Search by title or description', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'status',      in: 'query', description: 'Filter by status', schema: new OA\Schema(type: 'string', enum: ['todo', 'in_progress', 'review', 'completed'])),
            new OA\Parameter(name: 'priority',    in: 'query', description: 'Filter by priority', schema: new OA\Schema(type: 'string', enum: ['low', 'medium', 'high', 'urgent'])),
            new OA\Parameter(name: 'project_id',  in: 'query', description: 'Filter by project ID', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'assigned_to', in: 'query', description: 'Filter by assignee user ID', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page',    in: 'query', description: 'Results per page', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of tasks'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->taskService->paginate(request()->integer('per_page', 15));

        return $this->success(TaskResource::collection($tasks)->response()->getData(true));
    }

    #[OA\Post(
        path: '/api/tasks',
        summary: 'Create a new task',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['project_id', 'title'],
                properties: [
                    new OA\Property(property: 'project_id',  type: 'integer', example: 1),
                    new OA\Property(property: 'assigned_to', type: 'integer', example: 3),
                    new OA\Property(property: 'title',       type: 'string',  example: 'Build REST API endpoints'),
                    new OA\Property(property: 'description', type: 'string',  example: 'Implement all CRUD endpoints with validation.'),
                    new OA\Property(property: 'priority',    type: 'string',  enum: ['low', 'medium', 'high', 'urgent'], example: 'high'),
                    new OA\Property(property: 'status',      type: 'string',  enum: ['todo', 'in_progress', 'review', 'completed'], example: 'todo'),
                    new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-07-15'),
                ]
            )
        ),
        tags: ['Tasks'],
        responses: [
            new OA\Response(response: 201, description: 'Task created successfully'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
        ]
    )]
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->create($request->validated(), $request->user());

        return $this->created(new TaskResource($task->load(['project.client', 'assignee', 'creator'])), 'Task created successfully.');
    }

    #[OA\Get(
        path: '/api/tasks/{task}',
        summary: 'Get a single task',
        security: [['sanctum' => []]],
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, description: 'Task ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task details'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->loadMissing(['project.client', 'assignee', 'creator']);

        return $this->success(new TaskResource($task));
    }

    #[OA\Put(
        path: '/api/tasks/{task}',
        summary: 'Update a task',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: 'title',       type: 'string',  example: 'Updated task title'),
                new OA\Property(property: 'assigned_to', type: 'integer', example: 4),
                new OA\Property(property: 'priority',    type: 'string',  enum: ['low', 'medium', 'high', 'urgent']),
                new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-08-01'),
            ])
        ),
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, description: 'Task ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task updated successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $updated = $this->taskService->update($task, $request->validated());

        return $this->success(new TaskResource($updated), 'Task updated successfully.');
    }

    #[OA\Patch(
        path: '/api/tasks/{task}/status',
        summary: 'Update task status only',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['status'],
                properties: [
                    new OA\Property(property: 'status', type: 'string', enum: ['todo', 'in_progress', 'review', 'completed'], example: 'in_progress'),
                ]
            )
        ),
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, description: 'Task ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task status updated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): JsonResponse
    {
        $this->authorize('updateStatus', $task);

        $updated = $this->taskService->updateStatus($task, $request->validated('status'));

        return $this->success(new TaskResource($updated), 'Task status updated.');
    }

    #[OA\Delete(
        path: '/api/tasks/{task}',
        summary: 'Soft-delete a task',
        security: [['sanctum' => []]],
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'task', in: 'path', required: true, description: 'Task ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task deleted successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return $this->noContent('Task deleted successfully.');
    }
}
