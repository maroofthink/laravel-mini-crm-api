<?php

namespace App\Services;

use App\Filters\ClientFilter;
use App\Models\Client;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientService
{
    public function __construct(private readonly ClientFilter $filter)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Client::query()
            ->with('creator')
            ->withCount('projects')
            ->tap(fn ($q) => $this->filter->apply($q))
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data, User $creator): Client
    {
        return Client::create(array_merge($data, ['created_by' => $creator->id]));
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);

        return $client->fresh('creator');
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }
}
