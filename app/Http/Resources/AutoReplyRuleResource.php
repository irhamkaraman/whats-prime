<?php

namespace App\Http\Resources;

use App\Models\AutoReplyRule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AutoReplyRule
 */
class AutoReplyRuleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'device_id' => $this->device?->public_id,
            'device_name' => $this->device?->name,
            'keyword' => $this->keyword,
            'match_type' => $this->match_type->value,
            'reply_text' => $this->reply_text,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
