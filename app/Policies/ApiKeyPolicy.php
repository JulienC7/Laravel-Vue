<?php

namespace App\Policies;

use App\Models\ApiKey;
use App\Models\User;

class ApiKeyPolicy
{
    /**
     * Determine whether the user can update the API key.
     */
    public function update(User $user, ApiKey $apiKey): bool
    {
        return $apiKey->user()->is($user);
    }

    /**
     * Determine whether the user can delete the API key.
     */
    public function delete(User $user, ApiKey $apiKey): bool
    {
        return $apiKey->user()->is($user);
    }
}
