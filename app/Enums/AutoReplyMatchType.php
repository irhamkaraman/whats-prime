<?php

namespace App\Enums;

enum AutoReplyMatchType: string
{
    case Exact = 'exact';
    case Contains = 'contains';
}
