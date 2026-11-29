<?php

namespace App\Models;

use Database\Factories\UserQuotaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $max_devices
 * @property int $text_quota_total
 * @property int $text_quota_remaining
 * @property int $media_quota_total
 * @property int $media_quota_remaining
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id',
    'max_devices',
    'text_quota_total',
    'text_quota_remaining',
    'media_quota_total',
    'media_quota_remaining',
])]
class UserQuota extends Model
{
    /** @use HasFactory<UserQuotaFactory> */
    use HasFactory;

    protected $attributes = [
        'max_devices' => 1,
        'text_quota_total' => 1000,
        'text_quota_remaining' => 1000,
        'media_quota_total' => 800,
        'media_quota_remaining' => 800,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_devices' => 'integer',
            'text_quota_total' => 'integer',
            'text_quota_remaining' => 'integer',
            'media_quota_total' => 'integer',
            'media_quota_remaining' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
