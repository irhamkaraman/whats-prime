<?php

namespace Database\Factories;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $publicId = (string) Str::ulid();

        return [
            'public_id' => $publicId,
            'user_id' => User::factory(),
            'name' => 'Primary WhatsApp',
            'session_name' => 'wp_'.strtolower($publicId),
            'phone_number' => null,
            'status' => DeviceStatus::Stopped,
            'is_shared' => false,
            'api_token_hash' => null,
            'api_token_prefix' => null,
            'webhook_url' => null,
            'webhook_secret' => null,
        ];
    }

    public function working(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => DeviceStatus::Working,
            'phone_number' => '6281234567890',
            'last_connected_at' => now(),
        ]);
    }

    public function shared(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_shared' => true,
        ]);
    }

    public function withApiToken(string $plainToken): static
    {
        return $this->state(fn (array $attributes): array => [
            'api_token_hash' => hash('sha256', $plainToken),
            'api_token_prefix' => substr($plainToken, 0, 12),
        ]);
    }
}
