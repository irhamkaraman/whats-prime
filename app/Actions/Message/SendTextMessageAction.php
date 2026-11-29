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

class SendTextMessageAction
{
    public function __construct(
        private readonly MessageDispatchService $dispatchService,
        private readonly WahaGatewayInterface $wahaGateway,
    ) {}

    public function handle(
        User $actor,
        Device $device,
        string $recipient,
        string $text,
        ?string $replyTo = null,
        ?ApiKey $apiKey = null,
    ): MessageLog {
        $payload = new SendMessageData(
            chatId: $recipient,
            type: MessageType::Text,
            text: $text,
            replyTo: $replyTo,
        );

        return $this->dispatchService->dispatch(
            $actor,
            $device,
            $payload,
            fn (string $session, SendMessageData $message): WahaSendResultData => $this->wahaGateway->sendText($session, $message),
            $apiKey,
        );
    }
}
