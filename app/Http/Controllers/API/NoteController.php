<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Note\StoreNoteRequest;
use App\Http\Requests\Note\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use App\Services\NoteService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Notes', description: 'Attach notes to clients and tasks')]
class NoteController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly NoteService $noteService)
    {
    }

    #[OA\Post(
        path: '/api/notes',
        summary: 'Create a note on a client or task',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['notable_type', 'notable_id', 'body'],
                properties: [
                    new OA\Property(property: 'notable_type', type: 'string',  enum: ['client', 'task'], example: 'client'),
                    new OA\Property(property: 'notable_id',   type: 'integer', example: 1),
                    new OA\Property(property: 'title',        type: 'string',  example: 'Follow-up meeting notes'),
                    new OA\Property(property: 'body',         type: 'string',  example: 'Discussed Q3 roadmap and budget approval process.'),
                ]
            )
        ),
        tags: ['Notes'],
        responses: [
            new OA\Response(response: 201, description: 'Note created successfully'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
        ]
    )]
    public function store(StoreNoteRequest $request): JsonResponse
    {
        $this->authorize('create', Note::class);

        $note = $this->noteService->create($request->validated(), $request->user());

        return $this->created(new NoteResource($note->load('creator')), 'Note added successfully.');
    }

    #[OA\Get(
        path: '/api/notes/{note}',
        summary: 'Get a single note',
        security: [['sanctum' => []]],
        tags: ['Notes'],
        parameters: [
            new OA\Parameter(name: 'note', in: 'path', required: true, description: 'Note ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Note details'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function show(Note $note): JsonResponse
    {
        $this->authorize('view', $note);

        return $this->success(new NoteResource($note->load('creator')));
    }

    #[OA\Put(
        path: '/api/notes/{note}',
        summary: 'Update a note',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Updated note title'),
                new OA\Property(property: 'body',  type: 'string', example: 'Updated note content.'),
            ])
        ),
        tags: ['Notes'],
        parameters: [
            new OA\Parameter(name: 'note', in: 'path', required: true, description: 'Note ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Note updated successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function update(UpdateNoteRequest $request, Note $note): JsonResponse
    {
        $this->authorize('update', $note);

        $updated = $this->noteService->update($note, $request->validated());

        return $this->success(new NoteResource($updated), 'Note updated successfully.');
    }

    #[OA\Delete(
        path: '/api/notes/{note}',
        summary: 'Delete a note',
        security: [['sanctum' => []]],
        tags: ['Notes'],
        parameters: [
            new OA\Parameter(name: 'note', in: 'path', required: true, description: 'Note ID', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Note deleted successfully'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
        ]
    )]
    public function destroy(Note $note): JsonResponse
    {
        $this->authorize('delete', $note);

        $this->noteService->delete($note);

        return $this->noContent('Note deleted successfully.');
    }
}
