<?php

namespace App\Actions\Message;

use App\Contracts\WahaGatewayInterface;
use App\DTOs\SendMessageData;
use App\DTOs\WahaSendResultData;
use App\Enums\MessageType;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\MessageLog;
use App\Models\User;
use App\Services\MessageDispatchService;
use InvalidArgumentException;

class SendMediaMessageAction
{
    public function __construct(
        private readonly MessageDispatchService $dispatchService,
        private readonly WahaGatewayInterface $wahaGateway,
    ) {}

    public function handle(
        User $actor,
        Device $device,
        string $recipient,
        MessageType $type,
        ?string $caption = null,
        ?string $mediaUrl = null,
        ?string $mediaBase64 = null,
        ?string $mediaMimeType = null,
        ?string $mediaFilename = null,
        ?string $replyTo = null,
        ?ApiKey $apiKey = null,
    ): MessageLog {
        if ($type === MessageType::Text) {
            throw new InvalidArgumentException('Media action only supports image or document message types.');
        }

        $payload = new SendMessageData(
            chatId: $recipient,
            type: $type,
            text: $caption,
            mediaUrl: $mediaUrl,
            mediaBase64: $mediaBase64,
            mediaMimeType: $mediaMimeType,
            mediaFilename: $mediaFilename,
            replyTo: $replyTo,
        );

        return $this->dispatchService->dispatch(
            $actor,
            $device,
            $payload,
            fn (string $session, SendMessageData $message): WahaSendResultData => $type === MessageType::Image
                ? $this->wahaGateway->sendImage($session, $message)
                : $this->wahaGateway->sendFile($session, $message),
            $apiKey,
        );
    }
}
