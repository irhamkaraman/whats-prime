<?php

namespace App\Services;

use App\DTOs\SendMessageData;
use App\DTOs\WahaSendResultData;
use App\Enums\MessageDirection;
use App\Enums\MessageStatus;
use App\Exceptions\DeviceNotConnectedException;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\MessageLog;
use App\Models\User;

class MessageDispatchService
{
    public function __construct(
        private readonly QuotaService $quotaService,
        private readonly PhoneNumberNormalizerService $phoneNormalizer,
    ) {}

    /**
     * @param  callable(string, SendMessageData): WahaSendResultData  $sender
     */
    public function dispatch(
        User $actor,
        Device $device,
        SendMessageData $message,
        callable $sender,
        ?ApiKey $apiKey = null,
    ): MessageLog {
        if (! $device->status->canSendMessages()) {
            throw new DeviceNotConnectedException('Active WhatsApp gateway session is not connected.');
        }

        $quotaType = $message->type->quotaType();
        $normalizedChatId = $this->phoneNormalizer->toChatId($message->chatId);

        $log = MessageLog::query()->create([
            'user_id' => $actor->id,
            'device_id' => $device->id,
            'api_key_id' => $apiKey?->id,
            'direction' => MessageDirection::Outbound,
            'message_type' => $message->type,
            'chat_id' => $normalizedChatId,
            'body' => $message->text,
            'media_url' => $message->mediaUrl,
            'media_filename' => $message->mediaFilename,
            'status' => MessageStatus::Queued,
            'quota_charged' => 1,
        ]);

        try {
            $this->quotaService->consume(
                user: $actor,
                quotaType: $quotaType,
                amount: 1,
                deviceId: $device->id,
                messageLogId: $log->id,
                description: "Outbound {$message->type->value} message to {$normalizedChatId}",
                apiKeyId: $apiKey?->id,
            );
        } catch (\Throwable $exception) {
            $log->update([
                'status' => MessageStatus::Failed,
                'quota_charged' => 0,
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }

        $normalizedMessage = new SendMessageData(
            chatId: $normalizedChatId,
            type: $message->type,
            text: $message->text,
            mediaUrl: $message->mediaUrl,
            mediaBase64: $message->mediaBase64,
            mediaMimeType: $message->mediaMimeType,
            mediaFilename: $message->mediaFilename,
            replyTo: $message->replyTo,
        );

        $result = $sender($device->session_name, $normalizedMessage);

        if (! $result->success) {
            $this->quotaService->refund(
                user: $actor,
                quotaType: $quotaType,
                amount: 1,
                deviceId: $device->id,
                messageLogId: $log->id,
                description: "Refund for failed {$message->type->value} message",
                apiKeyId: $apiKey?->id,
            );

            $log->update([
                'status' => MessageStatus::Failed,
                'quota_charged' => 0,
                'error_message' => $result->errorMessage ?? 'Delivery failed on WAHA gateway.',
            ]);

            return $log->fresh() ?? $log;
        }

        $log->update([
            'status' => MessageStatus::Sent,
            'waha_message_id' => $result->messageId,
        ]);

        return $log->fresh() ?? $log;
    }
}
