<?php

namespace Database\Factories;

use App\Enums\AutoReplyMatchType;
use App\Models\AutoReplyRule;
use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AutoReplyRule>
 */
class AutoReplyRuleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'keyword' => 'halo',
            'match_type' => AutoReplyMatchType::Contains,
            'reply_text' => 'Halo, ada yang bisa dibantu?',
            'is_active' => true,
        ];
    }
}
