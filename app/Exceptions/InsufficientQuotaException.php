<?php

namespace App\Exceptions;

use App\Enums\QuotaType;
use RuntimeException;

class InsufficientQuotaException extends RuntimeException
{
    public function __construct(public readonly QuotaType $quotaType)
    {
        parent::__construct("Insufficient {$quotaType->value} quota remaining.");
    }
}
