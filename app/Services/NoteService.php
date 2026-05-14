<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class NoteService
{
    private array $notableMap = [
        'client' => Client::class,
        'task'   => Task::class,
    ];

    public function resolveNotable(string $type, int $id): Model
    {
        $modelClass = $this->notableMap[$type] ?? null;

        if (! $modelClass) {
            throw new InvalidArgumentException("Invalid notable type: {$type}");
        }

        return $modelClass::findOrFail($id);
    }

    public function create(array $data, User $creator): Note
    {
        $notable = $this->resolveNotable($data['notable_type'], (int) $data['notable_id']);

        return Note::create([
            'created_by'   => $creator->id,
            'notable_type' => get_class($notable),
            'notable_id'   => $notable->id,
            'title'        => $data['title'] ?? null,
            'body'         => $data['body'],
        ]);
    }

    public function update(Note $note, array $data): Note
    {
        $note->update(array_filter([
            'title' => $data['title'] ?? $note->title,
            'body'  => $data['body']  ?? $note->body,
        ], fn ($v) => ! is_null($v)));

        return $note->fresh('creator');
    }

    public function delete(Note $note): void
    {
        $note->delete();
    }
}
