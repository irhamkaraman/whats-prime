<?php

namespace App\Models;

use App\Enums\DeviceStatus;
use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $public_id
 * @property int $user_id
 * @property string $name
 * @property string $session_name
 * @property string|null $phone_number
 * @property DeviceStatus $status
 * @property bool $is_shared
 * @property string|null $api_token_hash
 * @property string|null $api_token_prefix
 * @property Carbon|null $api_token_last_used_at
 * @property string|null $webhook_url
 * @property string|null $webhook_secret
 * @property Carbon|null $last_connected_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id',
    'name',
    'session_name',
    'phone_number',
    'status',
    'is_shared',
    'api_token_hash',
    'api_token_prefix',
    'api_token_last_used_at',
    'webhook_url',
    'webhook_secret',
    'last_connected_at',
])]
#[Hidden(['api_token_hash', 'webhook_secret'])]
class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'stopped',
        'is_shared' => false,
    ];

    protected static function booted(): void
    {
        static::creating(function (self $device): void {
            if (! $device->public_id) {
                $device->public_id = (string) Str::ulid();
            }

            if (! $device->session_name) {
                $device->session_name = 'wp_'.strtolower($device->public_id);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => DeviceStatus::class,
            'is_shared' => 'boolean',
            'api_token_last_used_at' => 'datetime',
            'last_connected_at' => 'datetime',
            'webhook_secret' => 'encrypted',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSharedWorking(Builder $query): Builder
    {
        return $query
            ->where('is_shared', true)
            ->where('status', DeviceStatus::Working);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<MessageLog, $this>
     */
    public function messageLogs(): HasMany
    {
        return $this->hasMany(MessageLog::class);
    }

    /**
     * @return HasMany<AutoReplyRule, $this>
     */
    public function autoReplyRules(): HasMany
    {
        return $this->hasMany(AutoReplyRule::class);
    }
}
