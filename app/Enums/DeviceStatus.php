<?php

namespace App\Enums;

enum DeviceStatus: string
{
    case Stopped = 'stopped';
    case Starting = 'starting';
    case ScanQrCode = 'scan_qr_code';
    case Working = 'working';
    case Failed = 'failed';

    public static function fromWaha(string $status): self
    {
        return match (strtoupper(trim($status))) {
            'STARTING' => self::Starting,
            'SCAN_QR_CODE' => self::ScanQrCode,
            'WORKING' => self::Working,
            'FAILED' => self::Failed,
            default => self::Stopped,
        };
    }

    public function canSendMessages(): bool
    {
        return $this === self::Working;
    }
}
