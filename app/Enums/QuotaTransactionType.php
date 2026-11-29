<?php

namespace App\Enums;

enum QuotaTransactionType: string
{
    case InitialGrant = 'initial_grant';
    case Usage = 'usage';
    case Refund = 'refund';
    case AdminAdjustment = 'admin_adjustment';
}
