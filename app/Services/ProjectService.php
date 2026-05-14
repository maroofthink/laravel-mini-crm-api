<?php

namespace App\Services;

use App\Filters\ProjectFilter;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function __construct(private readonly ProjectFilter $filter)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Project::query()
            ->with(['client', 'creator'])
            ->withCount('tasks')
            ->tap(fn ($q) => $this->filter->apply($q))
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data, User $creator): Project
    {
        return Project::create(array_merge($data, ['created_by' => $creator->id]));
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);

        return $project->fresh(['client', 'creator']);
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }
}
