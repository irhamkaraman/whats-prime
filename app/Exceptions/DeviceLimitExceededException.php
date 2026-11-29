<?php

namespace App\Exceptions;

use RuntimeException;

class DeviceLimitExceededException extends RuntimeException
{
    public function __construct(public readonly int $maxDevices)
    {
        parent::__construct("Device limit reached. Maximum allowed devices: {$maxDevices}.");
    }
}
