<?php

namespace App\DTOs;

use App\Enums\DeviceStatus;

readonly class WahaSessionData
{
    public function __construct(
        public string $name,
        public DeviceStatus $status,
        public ?string $phoneNumber = null,
        public ?string $pushName = null,
    ) {}
}
