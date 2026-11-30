<?php

namespace App\Http\Resources;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Device
 */
class DeviceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $viewer = $request->user() ?? $request->attributes->get('api_user');
        $isOwner = ! $request->is('api/*') && $viewer !== null && $viewer->id === $this->user_id;

        return [
            'id' => $this->public_id,
            'name' => $isOwner ? $this->name : 'WhatsApp Gateway',
            'session_name' => $isOwner ? $this->session_name : null,
            'phone_number' => $isOwner ? $this->phone_number : null,
            'status' => $this->status->value,
            'is_shared' => $this->is_shared,
            'is_owner' => $isOwner,
            'api_token_prefix' => $isOwner ? $this->api_token_prefix : null,
            'api_token_last_used_at' => $isOwner ? $this->api_token_last_used_at?->toIso8601String() : null,
            'webhook_url' => $isOwner ? $this->webhook_url : null,
            'has_webhook_secret' => $isOwner && $this->webhook_secret !== null && $this->webhook_secret !== '',
            'last_connected_at' => $this->last_connected_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
