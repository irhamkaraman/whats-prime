<?php

namespace App\Http\Resources;

use App\Models\UserQuota;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin UserQuota
 */
class QuotaSummaryResource extends JsonResource
{
    /**
     * @return array<string, int>
     */
    public function toArray(Request $request): array
    {
        return [
            'max_devices' => $this->max_devices,
            'text_total' => $this->text_quota_total,
            'text_remaining' => $this->text_quota_remaining,
            'text_used' => max(0, $this->text_quota_total - $this->text_quota_remaining),
            'media_total' => $this->media_quota_total,
            'media_remaining' => $this->media_quota_remaining,
            'media_used' => max(0, $this->media_quota_total - $this->media_quota_remaining),
        ];
    }
}
