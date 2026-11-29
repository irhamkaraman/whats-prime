<?php

namespace App\DTOs;

use App\Enums\DeviceStatus;
use App\Enums\MessageType;

readonly class IncomingWebhookData
{
    /**
     * @param  array<string, mixed>  $rawPayload
     */
    public function __construct(
        public string $event,
        public string $sessionName,
        public ?DeviceStatus $sessionStatus = null,
        public ?string $phoneNumber = null,
        public ?string $messageId = null,
        public ?string $chatId = null,
        public ?string $body = null,
        public bool $fromMe = false,
        public MessageType $messageType = MessageType::Text,
        public ?string $mediaUrl = null,
        public array $rawPayload = [],
    ) {}
}
