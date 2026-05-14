<?php

namespace App\Services;

use App\Filters\TaskFilter;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(private readonly TaskFilter $filter)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Task::query()
            ->with(['project.client', 'assignee', 'creator'])
            ->tap(fn ($q) => $this->filter->apply($q))
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data, User $creator): Task
    {
        return Task::create(array_merge($data, ['created_by' => $creator->id]));
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);

        return $task->fresh(['project.client', 'assignee', 'creator']);
    }

    public function updateStatus(Task $task, string $status): Task
    {
        $task->update(['status' => $status]);

        return $task->fresh(['project', 'assignee', 'creator']);
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
