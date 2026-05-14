<?php

namespace App\Filters;

class ProjectFilter extends QueryFilter
{
    protected function allowed(): array
    {
        return ['search', 'status', 'client_id'];
    }

    protected function search(string $term): void
    {
        $this->builder->search($term);
    }

    protected function status(string $status): void
    {
        $this->builder->where('status', $status);
    }

    protected function client_id(string|int $clientId): void
    {
        $this->builder->where('client_id', (int) $clientId);
    }
}
