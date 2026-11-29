<?php

namespace App\Policies;

use App\Models\ApiKey;
use App\Models\User;

class ApiKeyPolicy
{
    public function view(User $user, ApiKey $apiKey): bool
    {
        return $apiKey->user_id === $user->id || $user->isAdmin();
    }

    public function update(User $user, ApiKey $apiKey): bool
    {
        return $apiKey->user_id === $user->id || $user->isAdmin();
    }

    public function delete(User $user, ApiKey $apiKey): bool
    {
        return $apiKey->user_id === $user->id || $user->isAdmin();
    }
}
