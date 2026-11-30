<?php

namespace App\Gateways\Waha;

use App\Contracts\WahaGatewayInterface;
use App\DTOs\SendMessageData;
use App\DTOs\WahaQrData;
use App\DTOs\WahaSendResultData;
use App\DTOs\WahaSessionData;
use App\Enums\DeviceStatus;
use App\Exceptions\WahaGatewayException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WahaHttpGateway implements WahaGatewayInterface
{
    /**
     * @return array<int, WahaSessionData>
     */
    public function listSessions(): array
    {
        $response = $this->client()->get('/api/sessions', ['all' => 'true']);

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to list WAHA sessions.'), $response->status());
        }

        $items = $response->json();

        if (! is_array($items)) {
            return [];
        }

        $sessions = [];

        foreach ($items as $item) {
            if (is_array($item) && isset($item['name'])) {
                $sessions[] = $this->mapSession($item);
            }
        }

        return $sessions;
    }

    public function createSession(string $sessionName, ?string $webhookUrl = null, ?string $webhookSecret = null): WahaSessionData
    {
        $config = [
            'metadata' => ['source' => 'whats-prime'],
        ];

        if ($webhookUrl !== null && $webhookUrl !== '') {
            $webhook = [
                'url' => $webhookUrl,
                'events' => ['message', 'session.status'],
                'retries' => [
                    'delaySeconds' => 2,
                    'attempts' => 5,
                    'policy' => 'exponential',
                ],
            ];

            if ($webhookSecret !== null && $webhookSecret !== '') {
                $webhook['hmac'] = ['key' => $webhookSecret];
            }

            $config['webhooks'] = [$webhook];
        }

        $response = $this->client()->post('/api/sessions', [
            'name' => $sessionName,
            'start' => true,
            'config' => $config,
        ]);

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to create WAHA session.'), $response->status());
        }

        return $this->mapSession($response->json());
    }

    public function getSession(string $sessionName): ?WahaSessionData
    {
        $response = $this->client()->get("/api/sessions/{$sessionName}");

        if ($response->notFound()) {
            return null;
        }

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to fetch WAHA session.'), $response->status());
        }

        return $this->mapSession($response->json());
    }

    public function startSession(string $sessionName): WahaSessionData
    {
        $response = $this->client()->post("/api/sessions/{$sessionName}/start");

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to start WAHA session.'), $response->status());
        }

        return $this->mapSession($response->json());
    }

    public function stopSession(string $sessionName): WahaSessionData
    {
        $response = $this->client()->post("/api/sessions/{$sessionName}/stop");

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to stop WAHA session.'), $response->status());
        }

        return $this->mapSession($response->json());
    }

    public function logoutSession(string $sessionName): void
    {
        $response = $this->client()->post("/api/sessions/{$sessionName}/logout");

        if (! $response->successful() && ! $response->notFound()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to logout WAHA session.'), $response->status());
        }
    }

    public function deleteSession(string $sessionName): void
    {
        $response = $this->client()->delete("/api/sessions/{$sessionName}");

        if (! $response->successful() && ! $response->notFound()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to delete WAHA session.'), $response->status());
        }
    }

    public function getQrCode(string $sessionName): ?WahaQrData
    {
        $response = $this->client()
            ->acceptJson()
            ->get("/api/{$sessionName}/auth/qr", ['format' => 'image']);

        if ($response->notFound() || $response->status() === 422) {
            return null;
        }

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to retrieve QR code.'), $response->status());
        }

        $contentType = strtolower((string) $response->header('Content-Type'));

        if (str_contains($contentType, 'application/json')) {
            $payload = $response->json();

            if (! is_array($payload) || empty($payload['data'])) {
                return null;
            }

            return new WahaQrData(
                mimeType: (string) ($payload['mimetype'] ?? 'image/png'),
                base64Data: (string) $payload['data'],
                rawValue: isset($payload['value']) ? (string) $payload['value'] : null,
            );
        }

        return new WahaQrData(
            mimeType: 'image/png',
            base64Data: base64_encode($response->body()),
        );
    }

    public function requestPairingCode(string $sessionName, string $phoneNumber): ?string
    {
        $response = $this->client()->post("/api/{$sessionName}/auth/request-code", [
            'phoneNumber' => $phoneNumber,
        ]);

        if (! $response->successful()) {
            throw new WahaGatewayException($this->extractError($response, 'Failed to request pairing code.'), $response->status());
        }

        $payload = $response->json();

        return is_array($payload) && isset($payload['code']) ? (string) $payload['code'] : null;
    }

    public function sendText(string $sessionName, SendMessageData $message): WahaSendResultData
    {
        $payload = [
            'session' => $sessionName,
            'chatId' => $message->chatId,
            'text' => $message->text ?? '',
        ];

        if ($message->replyTo !== null && $message->replyTo !== '') {
            $payload['reply_to'] = $message->replyTo;
        }

        return $this->dispatchSend('/api/sendText', $payload);
    }

    public function sendImage(string $sessionName, SendMessageData $message): WahaSendResultData
    {
        $payload = [
            'session' => $sessionName,
            'chatId' => $message->chatId,
            'file' => $this->buildFilePayload($message),
            'caption' => $message->text ?? '',
        ];

        if ($message->replyTo !== null && $message->replyTo !== '') {
            $payload['reply_to'] = $message->replyTo;
        }

        return $this->dispatchSend('/api/sendImage', $payload);
    }

    public function sendFile(string $sessionName, SendMessageData $message): WahaSendResultData
    {
        $payload = [
            'session' => $sessionName,
            'chatId' => $message->chatId,
            'file' => $this->buildFilePayload($message),
            'caption' => $message->text ?? '',
        ];

        if ($message->replyTo !== null && $message->replyTo !== '') {
            $payload['reply_to'] = $message->replyTo;
        }

        return $this->dispatchSend('/api/sendFile', $payload);
    }

    public function isServerReachable(): bool
    {
        try {
            return $this->client()->timeout(3)->get('/ping')->successful();
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function dispatchSend(string $endpoint, array $payload): WahaSendResultData
    {
        try {
            $response = $this->client()->post($endpoint, $payload);
        } catch (Throwable $exception) {
            Log::warning('WAHA dispatch connection failed', [
                'endpoint' => $endpoint,
                'error' => $exception->getMessage(),
            ]);

            return new WahaSendResultData(
                success: false,
                errorMessage: 'WhatsApp gateway is temporarily unreachable.',
            );
        }

        if (! $response->successful()) {
            return new WahaSendResultData(
                success: false,
                errorMessage: $this->extractError($response, 'WAHA rejected the message request.'),
            );
        }

        $data = $response->json();
        $messageId = is_array($data) ? ($data['id'] ?? $data['_data']['id']['_serialized'] ?? null) : null;

        return new WahaSendResultData(
            success: true,
            messageId: is_string($messageId) ? $messageId : null,
        );
    }

    /**
     * @return array<string, string>
     */
    private function buildFilePayload(SendMessageData $message): array
    {
        if ($message->mediaBase64 !== null && $message->mediaBase64 !== '') {
            return array_filter([
                'data' => $message->mediaBase64,
                'mimetype' => $message->mediaMimeType ?? 'application/octet-stream',
                'filename' => $message->mediaFilename ?? 'attachment',
            ]);
        }

        return array_filter([
            'url' => $message->mediaUrl ?? '',
            'mimetype' => $message->mediaMimeType,
            'filename' => $message->mediaFilename,
        ], static fn (?string $value): bool => $value !== null && $value !== '');
    }

    private function client(): PendingRequest
    {
        $baseUrl = (string) config('services.waha.base_url');
        $apiKey = (string) config('services.waha.api_key');

        return Http::baseUrl($baseUrl)
            ->connectTimeout((int) config('services.waha.connect_timeout', 5))
            ->timeout((int) config('services.waha.timeout', 15))
            ->withHeaders([
                'X-Api-Key' => $apiKey,
            ]);
    }

    private function mapSession(mixed $payload): WahaSessionData
    {
        $data = is_array($payload) ? $payload : [];
        $me = is_array($data['me'] ?? null) ? $data['me'] : [];
        $meId = $me['id'] ?? null;
        $pushName = $me['pushName'] ?? null;
        $phone = is_string($meId) ? explode('@', $meId)[0] : null;

        return new WahaSessionData(
            name: (string) ($data['name'] ?? ''),
            status: DeviceStatus::fromWaha((string) ($data['status'] ?? 'STOPPED')),
            phoneNumber: $phone !== '' ? $phone : null,
            pushName: is_string($pushName) && $pushName !== '' ? $pushName : null,
        );
    }

    private function extractError(Response $response, string $fallback): string
    {
        $json = $response->json();

        if (is_array($json) && isset($json['message']) && is_string($json['message'])) {
            $clean = trim(strip_tags($json['message']));

            if ($clean !== '' && ! str_contains($clean, '://') && ! preg_match('/\b\d{1,3}(?:\.\d{1,3}){3}\b/', $clean)) {
                return mb_substr($clean, 0, 200);
            }
        }

        return $fallback;
    }
}
