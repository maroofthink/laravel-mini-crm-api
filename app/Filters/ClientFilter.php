<?php

namespace App\Filters;

class ClientFilter extends QueryFilter
{
    protected function allowed(): array
    {
        return ['search', 'status', 'company'];
    }

    protected function search(string $term): void
    {
        $this->builder->search($term);
    }

    protected function status(string $status): void
    {
        $this->builder->where('status', $status);
    }

    protected function company(string $term): void
    {
        $this->builder->where('company_name', 'like', "%{$term}%");
    }
}
