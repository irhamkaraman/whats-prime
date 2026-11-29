<?php

namespace App\Models;

use App\Enums\QuotaTransactionType;
use App\Enums\QuotaType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $device_id
 * @property int|null $api_key_id
 * @property int|null $message_log_id
 * @property QuotaType $quota_type
 * @property QuotaTransactionType $transaction_type
 * @property int $amount
 * @property int $balance_after
 * @property string $description
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id',
    'device_id',
    'api_key_id',
    'message_log_id',
    'quota_type',
    'transaction_type',
    'amount',
    'balance_after',
    'description',
    'created_by',
])]
class QuotaTransaction extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quota_type' => QuotaType::class,
            'transaction_type' => QuotaTransactionType::class,
            'amount' => 'integer',
            'balance_after' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Device, $this>
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * @return BelongsTo<ApiKey, $this>
     */
    public function apiKey(): BelongsTo
    {
        return $this->belongsTo(ApiKey::class);
    }

    /**
     * @return BelongsTo<MessageLog, $this>
     */
    public function messageLog(): BelongsTo
    {
        return $this->belongsTo(MessageLog::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
