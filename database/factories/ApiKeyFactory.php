<?php

namespace Database\Factories;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ApiKey>
 */
class ApiKeyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $plain = 'wp_key_'.Str::random(36);

        return [
            'public_id' => (string) Str::ulid(),
            'user_id' => User::factory(),
            'name' => 'Default API Key',
            'token_hash' => hash('sha256', $plain),
            'token_prefix' => substr($plain, 0, 14),
            'text_quota_limit' => null,
            'text_quota_used' => 0,
            'media_quota_limit' => null,
            'media_quota_used' => 0,
            'is_active' => true,
        ];
    }

    public function withToken(string $plainToken): static
    {
        return $this->state(fn (array $attributes): array => [
            'token_hash' => hash('sha256', $plainToken),
            'token_prefix' => substr($plainToken, 0, 14),
        ]);
    }
}
