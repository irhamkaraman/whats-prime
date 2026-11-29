<?php

namespace Database\Factories;

use App\Enums\MessageDirection;
use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Models\Device;
use App\Models\MessageLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MessageLog>
 */
class MessageLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'public_id' => (string) Str::ulid(),
            'user_id' => User::factory(),
            'device_id' => Device::factory(),
            'direction' => MessageDirection::Outbound,
            'message_type' => MessageType::Text,
            'chat_id' => '6281234567890@c.us',
            'body' => fake()->sentence(),
            'media_url' => null,
            'media_filename' => null,
            'waha_message_id' => 'true_6281234567890@c.us_'.Str::upper(Str::random(12)),
            'status' => MessageStatus::Sent,
            'quota_charged' => 1,
            'error_message' => null,
        ];
    }
}
