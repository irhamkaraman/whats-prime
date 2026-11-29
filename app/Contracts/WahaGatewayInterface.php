<?php

namespace App\Contracts;

use App\DTOs\SendMessageData;
use App\DTOs\WahaQrData;
use App\DTOs\WahaSendResultData;
use App\DTOs\WahaSessionData;

interface WahaGatewayInterface
{
    /**
     * @return array<int, WahaSessionData>
     */
    public function listSessions(): array;

    public function createSession(string $sessionName, ?string $webhookUrl = null, ?string $webhookSecret = null): WahaSessionData;

    public function getSession(string $sessionName): ?WahaSessionData;

    public function startSession(string $sessionName): WahaSessionData;

    public function stopSession(string $sessionName): WahaSessionData;

    public function logoutSession(string $sessionName): void;

    public function deleteSession(string $sessionName): void;

    public function getQrCode(string $sessionName): ?WahaQrData;

    public function requestPairingCode(string $sessionName, string $phoneNumber): ?string;

    public function sendText(string $sessionName, SendMessageData $message): WahaSendResultData;

    public function sendImage(string $sessionName, SendMessageData $message): WahaSendResultData;

    public function sendFile(string $sessionName, SendMessageData $message): WahaSendResultData;

    public function isServerReachable(): bool;
}
