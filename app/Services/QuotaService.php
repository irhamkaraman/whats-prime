<?php

namespace App\Services;

use App\Enums\QuotaTransactionType;
use App\Enums\QuotaType;
use App\Exceptions\InsufficientQuotaException;
use App\Models\ApiKey;
use App\Models\QuotaTransaction;
use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuotaService
{
    public const int FREE_MAX_DEVICES = 1;

    public const int FREE_TEXT_QUOTA = 1000;

    public const int FREE_MEDIA_QUOTA = 800;

    public function getOrCreateQuota(User $user): UserQuota
    {
        $quota = UserQuota::query()->where('user_id', $user->id)->first();

        if ($quota !== null) {
            return $quota;
        }

        return DB::transaction(function () use ($user): UserQuota {
            $locked = UserQuota::query()->where('user_id', $user->id)->lockForUpdate()->first();

            if ($locked !== null) {
                return $locked;
            }

            $created = UserQuota::query()->create([
                'user_id' => $user->id,
                'max_devices' => self::FREE_MAX_DEVICES,
                'text_quota_total' => self::FREE_TEXT_QUOTA,
                'text_quota_remaining' => self::FREE_TEXT_QUOTA,
                'media_quota_total' => self::FREE_MEDIA_QUOTA,
                'media_quota_remaining' => self::FREE_MEDIA_QUOTA,
            ]);

            QuotaTransaction::query()->create([
                'user_id' => $user->id,
                'quota_type' => QuotaType::Text,
                'transaction_type' => QuotaTransactionType::InitialGrant,
                'amount' => self::FREE_TEXT_QUOTA,
                'balance_after' => self::FREE_TEXT_QUOTA,
                'description' => 'Initial free tier text message quota',
            ]);

            QuotaTransaction::query()->create([
                'user_id' => $user->id,
                'quota_type' => QuotaType::Media,
                'transaction_type' => QuotaTransactionType::InitialGrant,
                'amount' => self::FREE_MEDIA_QUOTA,
                'balance_after' => self::FREE_MEDIA_QUOTA,
                'description' => 'Initial free tier media message quota',
            ]);

            $this->invalidateCache($user->id);

            return $created;
        });
    }

    /**
     * @return array{max_devices: int, text_total: int, text_remaining: int, text_used: int, media_total: int, media_remaining: int, media_used: int}
     */
    public function getCachedSummary(User $user): array
    {
        return Cache::remember(
            $this->cacheKey($user->id),
            300,
            function () use ($user): array {
                $quota = $this->getOrCreateQuota($user);

                return [
                    'max_devices' => $quota->max_devices,
                    'text_total' => $quota->text_quota_total,
                    'text_remaining' => $quota->text_quota_remaining,
                    'text_used' => max(0, $quota->text_quota_total - $quota->text_quota_remaining),
                    'media_total' => $quota->media_quota_total,
                    'media_remaining' => $quota->media_quota_remaining,
                    'media_used' => max(0, $quota->media_quota_total - $quota->media_quota_remaining),
                ];
            }
        );
    }

    public function consume(
        User $user,
        QuotaType $quotaType,
        int $amount = 1,
        ?int $deviceId = null,
        ?int $messageLogId = null,
        string $description = 'Message outbound usage',
        ?int $apiKeyId = null,
    ): QuotaTransaction {
        $this->getOrCreateQuota($user);

        return Cache::lock("quota:user:{$user->id}", 10)->block(5, function () use (
            $user,
            $quotaType,
            $amount,
            $deviceId,
            $messageLogId,
            $description,
            $apiKeyId
        ): QuotaTransaction {
            return DB::transaction(function () use (
                $user,
                $quotaType,
                $amount,
                $deviceId,
                $messageLogId,
                $description,
                $apiKeyId
            ): QuotaTransaction {
                if ($apiKeyId !== null) {
                    $apiKey = ApiKey::query()->where('id', $apiKeyId)->lockForUpdate()->firstOrFail();
                    $limitCol = $quotaType === QuotaType::Text ? 'text_quota_limit' : 'media_quota_limit';
                    $usedCol = $quotaType === QuotaType::Text ? 'text_quota_used' : 'media_quota_used';
                    $limit = $apiKey->{$limitCol};

                    if ($limit !== null && ($apiKey->{$usedCol} + $amount) > $limit) {
                        throw new InsufficientQuotaException($quotaType);
                    }

                    $apiKey->update([$usedCol => $apiKey->{$usedCol} + $amount]);
                }

                $quota = UserQuota::query()->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
                $column = $this->remainingColumn($quotaType);

                if ($quota->{$column} < $amount) {
                    throw new InsufficientQuotaException($quotaType);
                }

                $newBalance = $quota->{$column} - $amount;
                $quota->update([$column => $newBalance]);

                $transaction = QuotaTransaction::query()->create([
                    'user_id' => $user->id,
                    'device_id' => $deviceId,
                    'api_key_id' => $apiKeyId,
                    'message_log_id' => $messageLogId,
                    'quota_type' => $quotaType,
                    'transaction_type' => QuotaTransactionType::Usage,
                    'amount' => -$amount,
                    'balance_after' => $newBalance,
                    'description' => $description,
                ]);

                $this->invalidateCache($user->id);

                return $transaction;
            });
        });
    }

    public function refund(
        User $user,
        QuotaType $quotaType,
        int $amount = 1,
        ?int $deviceId = null,
        ?int $messageLogId = null,
        string $description = 'Refund for failed message delivery',
        ?int $apiKeyId = null,
    ): QuotaTransaction {
        $this->getOrCreateQuota($user);

        return Cache::lock("quota:user:{$user->id}", 10)->block(5, function () use (
            $user,
            $quotaType,
            $amount,
            $deviceId,
            $messageLogId,
            $description,
            $apiKeyId
        ): QuotaTransaction {
            return DB::transaction(function () use (
                $user,
                $quotaType,
                $amount,
                $deviceId,
                $messageLogId,
                $description,
                $apiKeyId
            ): QuotaTransaction {
                if ($apiKeyId !== null) {
                    $apiKey = ApiKey::query()->where('id', $apiKeyId)->lockForUpdate()->first();

                    if ($apiKey !== null) {
                        $usedCol = $quotaType === QuotaType::Text ? 'text_quota_used' : 'media_quota_used';
                        $apiKey->update([$usedCol => max(0, $apiKey->{$usedCol} - $amount)]);
                    }
                }

                $quota = UserQuota::query()->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
                $column = $this->remainingColumn($quotaType);
                $newBalance = $quota->{$column} + $amount;

                $quota->update([$column => $newBalance]);

                $transaction = QuotaTransaction::query()->create([
                    'user_id' => $user->id,
                    'device_id' => $deviceId,
                    'api_key_id' => $apiKeyId,
                    'message_log_id' => $messageLogId,
                    'quota_type' => $quotaType,
                    'transaction_type' => QuotaTransactionType::Refund,
                    'amount' => $amount,
                    'balance_after' => $newBalance,
                    'description' => $description,
                ]);

                $this->invalidateCache($user->id);

                return $transaction;
            });
        });
    }

    public function adjustByAdmin(
        User $targetUser,
        User $admin,
        QuotaType $quotaType,
        int $delta,
        string $reason,
        ?int $maxDevices = null
    ): UserQuota {
        $this->getOrCreateQuota($targetUser);

        return Cache::lock("quota:user:{$targetUser->id}", 10)->block(5, function () use (
            $targetUser,
            $admin,
            $quotaType,
            $delta,
            $reason,
            $maxDevices
        ): UserQuota {
            return DB::transaction(function () use (
                $targetUser,
                $admin,
                $quotaType,
                $delta,
                $reason,
                $maxDevices
            ): UserQuota {
                $quota = UserQuota::query()->where('user_id', $targetUser->id)->lockForUpdate()->firstOrFail();
                $remainingColumn = $this->remainingColumn($quotaType);
                $totalColumn = $this->totalColumn($quotaType);

                $newRemaining = max(0, $quota->{$remainingColumn} + $delta);
                $newTotal = max($newRemaining, $quota->{$totalColumn} + max(0, $delta));

                $updates = [
                    $remainingColumn => $newRemaining,
                    $totalColumn => $newTotal,
                ];

                if ($maxDevices !== null) {
                    $updates['max_devices'] = max(1, $maxDevices);
                }

                $quota->update($updates);

                if ($delta !== 0) {
                    QuotaTransaction::query()->create([
                        'user_id' => $targetUser->id,
                        'quota_type' => $quotaType,
                        'transaction_type' => QuotaTransactionType::AdminAdjustment,
                        'amount' => $delta,
                        'balance_after' => $newRemaining,
                        'description' => $reason,
                        'created_by' => $admin->id,
                    ]);
                }

                $this->invalidateCache($targetUser->id);

                return $quota->fresh() ?? $quota;
            });
        });
    }

    public function invalidateCache(int $userId): void
    {
        Cache::forget($this->cacheKey($userId));
    }

    private function cacheKey(int $userId): string
    {
        return "quota:summary:user:{$userId}";
    }

    private function remainingColumn(QuotaType $quotaType): string
    {
        return match ($quotaType) {
            QuotaType::Text => 'text_quota_remaining',
            QuotaType::Media => 'media_quota_remaining',
        };
    }

    private function totalColumn(QuotaType $quotaType): string
    {
        return match ($quotaType) {
            QuotaType::Text => 'text_quota_total',
            QuotaType::Media => 'media_quota_total',
        };
    }
}
