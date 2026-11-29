<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Message\SendMediaMessageAction;
use App\Actions\Message\SendTextMessageAction;
use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Exceptions\DeviceNotConnectedException;
use App\Exceptions\InsufficientQuotaException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Message\SendMediaMessageRequest;
use App\Http\Requests\Message\SendTextMessageRequest;
use App\Http\Resources\ApiKeyResource;
use App\Http\Resources\MessageLogResource;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MessageApiController extends Controller
{
    public function sendText(
        SendTextMessageRequest $request,
        SendTextMessageAction $action,
        QuotaService $quotaService,
    ): JsonResponse {
        /** @var User $actor */
        $actor = $request->attributes->get('api_user');
        /** @var Device $device */
        $device = $request->attributes->get('api_device');
        /** @var ApiKey|null $apiKey */
        $apiKey = $request->attributes->get('api_key');

        try {
            $log = $action->handle(
                actor: $actor,
                device: $device,
                recipient: $request->string('to')->toString(),
                text: $request->string('text')->toString(),
                replyTo: $request->input('reply_to'),
                apiKey: $apiKey,
            );
        } catch (DeviceNotConnectedException $exception) {
            return response()->json(['message' => $exception->getMessage()], Response::HTTP_CONFLICT);
        } catch (InsufficientQuotaException $exception) {
            return response()->json(['message' => $exception->getMessage()], Response::HTTP_PAYMENT_REQUIRED);
        }

        $statusCode = $log->status === MessageStatus::Failed
            ? Response::HTTP_BAD_GATEWAY
            : Response::HTTP_CREATED;

        return response()->json([
            'data' => (new MessageLogResource($log))->resolve(),
            'api_key' => $apiKey !== null ? (new ApiKeyResource($apiKey->fresh() ?? $apiKey))->resolve() : null,
            'quota' => $quotaService->getCachedSummary($actor),
        ], $statusCode);
    }

    public function sendMedia(
        SendMediaMessageRequest $request,
        SendMediaMessageAction $action,
        QuotaService $quotaService,
    ): JsonResponse {
        /** @var User $actor */
        $actor = $request->attributes->get('api_user');
        /** @var Device $device */
        $device = $request->attributes->get('api_device');
        /** @var ApiKey|null $apiKey */
        $apiKey = $request->attributes->get('api_key');

        $file = $request->file('file');
        $mediaBase64 = null;
        $mediaMimeType = null;
        $mediaFilename = $request->input('filename');

        if ($file !== null) {
            $raw = file_get_contents($file->getRealPath());
            $mediaBase64 = $raw !== false ? base64_encode($raw) : null;
            $mediaMimeType = $file->getMimeType();
            $mediaFilename = $mediaFilename ?: $file->getClientOriginalName();
        }

        try {
            $log = $action->handle(
                actor: $actor,
                device: $device,
                recipient: $request->string('to')->toString(),
                type: MessageType::from($request->string('type')->toString()),
                caption: $request->input('caption'),
                mediaUrl: $request->input('media_url'),
                mediaBase64: $mediaBase64,
                mediaMimeType: $mediaMimeType,
                mediaFilename: is_string($mediaFilename) ? $mediaFilename : null,
                replyTo: $request->input('reply_to'),
                apiKey: $apiKey,
            );
        } catch (DeviceNotConnectedException $exception) {
            return response()->json(['message' => $exception->getMessage()], Response::HTTP_CONFLICT);
        } catch (InsufficientQuotaException $exception) {
            return response()->json(['message' => $exception->getMessage()], Response::HTTP_PAYMENT_REQUIRED);
        }

        $statusCode = $log->status === MessageStatus::Failed
            ? Response::HTTP_BAD_GATEWAY
            : Response::HTTP_CREATED;

        return response()->json([
            'data' => (new MessageLogResource($log))->resolve(),
            'api_key' => $apiKey !== null ? (new ApiKeyResource($apiKey->fresh() ?? $apiKey))->resolve() : null,
            'quota' => $quotaService->getCachedSummary($actor),
        ], $statusCode);
    }
}
