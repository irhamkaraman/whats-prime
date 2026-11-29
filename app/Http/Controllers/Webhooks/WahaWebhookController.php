<?php

namespace App\Http\Controllers\Webhooks;

use App\Actions\Webhook\HandleWahaWebhookAction;
use App\DTOs\IncomingWebhookData;
use App\Enums\DeviceStatus;
use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Services\WebhookSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WahaWebhookController extends Controller
{
    public function __invoke(
        Request $request,
        WebhookSecurityService $security,
        HandleWahaWebhookAction $action,
    ): JsonResponse {
        $rawBody = $request->getContent();
        $isValid = $security->verifyWahaRequest(
            providedHmac: $request->header('X-Webhook-Hmac'),
            providedToken: $request->header('X-Webhook-Token'),
            rawBody: $rawBody,
            algorithm: (string) $request->header('X-Webhook-Hmac-Algorithm', 'sha512'),
        );

        if (! $isValid) {
            return response()->json(['message' => 'Invalid webhook signature.'], Response::HTTP_UNAUTHORIZED);
        }

        $body = $request->json()->all();
        $event = (string) ($body['event'] ?? '');
        $sessionName = (string) ($body['session'] ?? '');

        if ($event === '' || $sessionName === '') {
            return response()->json(['message' => 'Ignored payload.'], Response::HTTP_ACCEPTED);
        }

        $payload = is_array($body['payload'] ?? null) ? $body['payload'] : [];
        $meId = is_array($body['me'] ?? null) ? ($body['me']['id'] ?? null) : null;
        $phoneNumber = is_string($meId) ? explode('@', $meId)[0] : null;

        $sessionStatus = isset($payload['status']) && is_string($payload['status'])
            ? DeviceStatus::fromWaha($payload['status'])
            : null;

        $media = is_array($payload['media'] ?? null) ? $payload['media'] : [];
        $mimeType = is_string($media['mimetype'] ?? null) ? strtolower($media['mimetype']) : '';
        $hasMedia = (bool) ($payload['hasMedia'] ?? false);

        $messageType = MessageType::Text;

        if ($hasMedia) {
            $messageType = str_starts_with($mimeType, 'image/')
                ? MessageType::Image
                : MessageType::Document;
        }

        $action->handle(new IncomingWebhookData(
            event: $event,
            sessionName: $sessionName,
            sessionStatus: $sessionStatus,
            phoneNumber: $phoneNumber !== '' ? $phoneNumber : null,
            messageId: isset($payload['id']) && is_string($payload['id']) ? $payload['id'] : null,
            chatId: isset($payload['from']) && is_string($payload['from']) ? $payload['from'] : null,
            body: isset($payload['body']) && is_string($payload['body']) ? $payload['body'] : null,
            fromMe: (bool) ($payload['fromMe'] ?? false),
            messageType: $messageType,
            mediaUrl: isset($media['url']) && is_string($media['url']) ? $media['url'] : null,
            rawPayload: $body,
        ));

        return response()->json(['ok' => true], Response::HTTP_OK);
    }
}
