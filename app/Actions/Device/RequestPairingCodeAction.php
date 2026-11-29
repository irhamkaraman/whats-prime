<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\Models\Device;
use App\Services\PhoneNumberNormalizerService;

class RequestPairingCodeAction
{
    public function __construct(
        private readonly WahaGatewayInterface $wahaGateway,
        private readonly PhoneNumberNormalizerService $phoneNormalizer,
    ) {}

    public function handle(Device $device, string $phoneNumber): ?string
    {
        $normalized = $this->phoneNormalizer->toDigits($phoneNumber);

        return $this->wahaGateway->requestPairingCode($device->session_name, $normalized);
    }
}
