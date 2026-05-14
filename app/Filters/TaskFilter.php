<?php

namespace App\Filters;

class TaskFilter extends QueryFilter
{
    protected function allowed(): array
    {
        return ['search', 'status', 'priority', 'project_id', 'assigned_to'];
    }

    protected function search(string $term): void
    {
        $this->builder->search($term);
    }

    protected function status(string $status): void
    {
        $this->builder->where('status', $status);
    }

    protected function priority(string $priority): void
    {
        $this->builder->where('priority', $priority);
    }

    protected function project_id(string|int $projectId): void
    {
        $this->builder->where('project_id', (int) $projectId);
    }

    protected function assigned_to(string|int $userId): void
    {
        $this->builder->where('assigned_to', (int) $userId);
    }
}
