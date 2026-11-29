<?php

namespace App\Services;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Support\Str;

class ApiKeyService
{
    /**
     * @return array{api_key: ApiKey, plain_token: string}
     */
    public function create(
        User $user,
        string $name,
        ?int $textQuotaLimit = null,
        ?int $mediaQuotaLimit = null,
    ): array {
        $plainToken = 'wp_key_'.Str::random(40);

        $apiKey = new ApiKey([
            'user_id' => $user->id,
            'name' => trim($name),
            'text_quota_limit' => $textQuotaLimit,
            'media_quota_limit' => $mediaQuotaLimit,
            'is_active' => true,
        ]);

        $apiKey->token_hash = $this->hash($plainToken);
        $apiKey->token_prefix = substr($plainToken, 0, 14);
        $apiKey->save();

        return [
            'api_key' => $apiKey,
            'plain_token' => $plainToken,
        ];
    }

    public function rotate(ApiKey $apiKey): string
    {
        $plainToken = 'wp_key_'.Str::random(40);

        $apiKey->forceFill([
            'token_hash' => $this->hash($plainToken),
            'token_prefix' => substr($plainToken, 0, 14),
        ])->save();

        return $plainToken;
    }

    public function findActiveKey(string $plainToken): ?ApiKey
    {
        if ($plainToken === '') {
            return null;
        }

        $hash = $this->hash($plainToken);
        $apiKey = ApiKey::query()
            ->with('user')
            ->where('token_hash', $hash)
            ->where('is_active', true)
            ->first();

        if ($apiKey === null) {
            return null;
        }

        return hash_equals($apiKey->token_hash, $hash) ? $apiKey : null;
    }

    public function hash(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }
}
