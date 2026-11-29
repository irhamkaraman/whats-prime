<?php

namespace App\Actions\Webhook;

use App\Actions\Message\SendTextMessageAction;
use App\DTOs\IncomingWebhookData;
use App\Enums\DeviceStatus;
use App\Enums\MessageDirection;
use App\Enums\MessageStatus;
use App\Jobs\ForwardClientWebhookJob;
use App\Models\Device;
use App\Models\MessageLog;
use App\Services\AutoReplyMatcherService;
use Illuminate\Support\Facades\Cache;
use Throwable;

class HandleWahaWebhookAction
{
    public function __construct(
        private readonly AutoReplyMatcherService $autoReplyMatcher,
        private readonly SendTextMessageAction $sendTextAction,
    ) {}

    public function handle(IncomingWebhookData $data): void
    {
        $device = Device::query()
            ->with('user')
            ->where('session_name', $data->sessionName)
            ->first();

        if ($device === null) {
            return;
        }

        if ($data->event === 'session.status' && $data->sessionStatus !== null) {
            $this->handleSessionStatus($device, $data);

            return;
        }

        if ($data->event === 'message' && ! $data->fromMe && $data->chatId !== null) {
            $this->handleInboundMessage($device, $data);
        }
    }

    private function handleSessionStatus(Device $device, IncomingWebhookData $data): void
    {
        $status = $data->sessionStatus ?? DeviceStatus::Stopped;

        $device->update([
            'status' => $status,
            'phone_number' => $data->phoneNumber ?? $device->phone_number,
            'last_connected_at' => $status === DeviceStatus::Working ? now() : $device->last_connected_at,
        ]);

        Cache::forget("waha:session:{$device->session_name}");

        if ($device->webhook_url !== null && $device->webhook_url !== '') {
            ForwardClientWebhookJob::dispatch($device->id, [
                'event' => 'session.status',
                'device_id' => $device->public_id,
                'status' => $status->value,
                'phone_number' => $device->phone_number,
                'timestamp' => now()->toIso8601String(),
            ]);
        }
    }

    private function handleInboundMessage(Device $device, IncomingWebhookData $data): void
    {
        $log = MessageLog::query()->create([
            'user_id' => $device->user_id,
            'device_id' => $device->id,
            'direction' => MessageDirection::Inbound,
            'message_type' => $data->messageType,
            'chat_id' => $data->chatId,
            'body' => $data->body,
            'media_url' => $data->mediaUrl,
            'waha_message_id' => $data->messageId,
            'status' => MessageStatus::Received,
            'quota_charged' => 0,
        ]);

        if ($device->webhook_url !== null && $device->webhook_url !== '') {
            ForwardClientWebhookJob::dispatch($device->id, [
                'event' => 'message.inbound',
                'device_id' => $device->public_id,
                'message' => [
                    'id' => $log->public_id,
                    'waha_message_id' => $log->waha_message_id,
                    'type' => $log->message_type->value,
                    'chat_id' => $log->chat_id,
                    'body' => $log->body,
                    'media_url' => $log->media_url,
                    'received_at' => $log->created_at?->toIso8601String(),
                ],
            ]);
        }

        $matchedRule = $this->autoReplyMatcher->findMatchingRule($device, $data->body);

        if ($matchedRule !== null && $data->chatId !== null) {
            try {
                $this->sendTextAction->handle(
                    actor: $device->user,
                    device: $device,
                    recipient: $data->chatId,
                    text: $matchedRule->reply_text,
                    replyTo: $data->messageId,
                );
            } catch (Throwable) {
                return;
            }
        }
    }
}
