<?php

namespace App\Exceptions;

use RuntimeException;

class DeviceNotConnectedException extends RuntimeException
{
    public function __construct(string $message = 'WhatsApp device is not connected.')
    {
        parent::__construct($message);
    }
}
