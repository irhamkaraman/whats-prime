<?php

namespace App\DTOs;

readonly class WahaSendResultData
{
    public function __construct(
        public bool $success,
        public ?string $messageId = null,
        public ?string $errorMessage = null,
    ) {}
}
