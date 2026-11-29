<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserQuota>
 */
class UserQuotaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'max_devices' => 1,
            'text_quota_total' => 1000,
            'text_quota_remaining' => 1000,
            'media_quota_total' => 800,
            'media_quota_remaining' => 800,
        ];
    }
}
