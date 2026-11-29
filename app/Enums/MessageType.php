<?php

namespace App\Enums;

enum MessageType: string
{
    case Text = 'text';
    case Image = 'image';
    case Document = 'document';

    public function quotaType(): QuotaType
    {
        return match ($this) {
            self::Text => QuotaType::Text,
            self::Image, self::Document => QuotaType::Media,
        };
    }
}
