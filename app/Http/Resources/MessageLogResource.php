<?php

namespace App\Http\Resources;

use App\Models\MessageLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MessageLog
 */
class MessageLogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->public_id,
            'device_id' => $this->device?->public_id,
            'device_name' => $this->device?->is_shared ? 'WhatsApp Gateway' : $this->device?->name,
            'api_key_name' => $this->apiKey?->name,
            'direction' => $this->direction->value,
            'message_type' => $this->message_type->value,
            'chat_id' => $this->chat_id,
            'body' => $this->body,
            'media_url' => $this->media_url,
            'media_filename' => $this->media_filename,
            'waha_message_id' => $this->waha_message_id,
            'status' => $this->status->value,
            'quota_charged' => $this->quota_charged,
            'error_message' => $this->error_message,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
