<?php

namespace App\DTOs;

use App\Enums\MessageType;

readonly class SendMessageData
{
    public function __construct(
        public string $chatId,
        public MessageType $type,
        public ?string $text = null,
        public ?string $mediaUrl = null,
        public ?string $mediaBase64 = null,
        public ?string $mediaMimeType = null,
        public ?string $mediaFilename = null,
        public ?string $replyTo = null,
    ) {}
}
