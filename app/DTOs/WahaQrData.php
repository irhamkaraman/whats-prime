<?php

namespace App\DTOs;

readonly class WahaQrData
{
    public function __construct(
        public string $mimeType,
        public string $base64Data,
        public ?string $rawValue = null,
    ) {}
}
