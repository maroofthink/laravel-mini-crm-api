<?php

namespace App\Policies;

use App\Models\ClientDocument;
use App\Models\User;

class ClientDocumentPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ClientDocument $document): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'manager']);
    }

    public function delete(User $user, ClientDocument $document): bool
    {
        if ($user->isManager()) {
            return $document->uploaded_by === $user->id;
        }

        return false;
    }
}
