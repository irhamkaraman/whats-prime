<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class UserTokenService
{
    public function rotate(User $user): string
    {
        $plainToken = 'wp_user_'.Str::random(40);

        $user->forceFill([
            'api_token_hash' => $this->hash($plainToken),
            'api_token_prefix' => substr($plainToken, 0, 14),
        ])->save();

        return $plainToken;
    }

    public function findActiveUser(string $plainToken): ?User
    {
        if ($plainToken === '') {
            return null;
        }

        $hash = $this->hash($plainToken);
        $user = User::query()
            ->where('api_token_hash', $hash)
            ->first();

        if ($user === null || $user->api_token_hash === null) {
            return null;
        }

        return hash_equals($user->api_token_hash, $hash) ? $user : null;
    }

    public function hash(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }
}
