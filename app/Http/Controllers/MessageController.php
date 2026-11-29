<?php

namespace App\Http\Controllers;

use App\Actions\Message\SendMediaMessageAction;
use App\Actions\Message\SendTextMessageAction;
use App\Enums\MessageDirection;
use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Exceptions\DeviceNotConnectedException;
use App\Exceptions\InsufficientQuotaException;
use App\Http\Requests\Message\SendMediaMessageRequest;
use App\Http\Requests\Message\SendTextMessageRequest;
use App\Http\Resources\ApiKeyResource;
use App\Http\Resources\DeviceResource;
use App\Http\Resources\MessageLogResource;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\MessageLog;
use App\Services\QuotaService;
use App\Services\SendingDeviceResolverService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(Request $request, QuotaService $quotaService): Response
    {
        $user = $request->user();
        $direction = $request->string('direction')->toString();
        $type = $request->string('type')->toString();

        $query = MessageLog::query()
            ->with(['device', 'apiKey'])
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id');

        if (in_array($direction, [MessageDirection::Inbound->value, MessageDirection::Outbound->value], true)) {
            $query->where('direction', $direction);
        }

        if (in_array($type, [MessageType::Text->value, MessageType::Image->value, MessageType::Document->value], true)) {
            $query->where('message_type', $type);
        }

        $messages = $query->paginate(15)->withQueryString();

        $sharedDevices = Device::query()
            ->sharedWorking()
            ->latest('id')
            ->get();

        $apiKeys = $user->apiKeys()
            ->where('is_active', true)
            ->latest('id')
            ->get();

        return Inertia::render('messages/Index', [
            'messages' => [
                'data' => MessageLogResource::collection($messages->getCollection())->resolve(),
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'total' => $messages->total(),
            ],
            'filters' => [
                'direction' => $direction,
                'type' => $type,
            ],
            'sharedDevices' => DeviceResource::collection($sharedDevices)->resolve(),
            'apiKeys' => ApiKeyResource::collection($apiKeys)->resolve(),
            'quotaSummary' => $quotaService->getCachedSummary($user),
        ]);
    }

    public function sendText(
        SendTextMessageRequest $request,
        SendTextMessageAction $action,
        SendingDeviceResolverService $deviceResolver,
    ): RedirectResponse {
        $user = $request->user();
        $apiKey = $this->resolveUserApiKey($user->id, $request->input('api_key_id'));

        try {
            $device = $deviceResolver->resolveForUser($user, $request->input('device_id'));
            $log = $action->handle(
                actor: $user,
                device: $device,
                recipient: $request->string('to')->toString(),
                text: $request->string('text')->toString(),
                replyTo: $request->input('reply_to'),
                apiKey: $apiKey,
            );
        } catch (DeviceNotConnectedException|InsufficientQuotaException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back()->withErrors(['to' => $exception->getMessage()]);
        }

        if ($log->status === MessageStatus::Failed) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $log->error_message ?? 'Failed to send message.']);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Text message sent.']);

        return back();
    }

    public function sendMedia(
        SendMediaMessageRequest $request,
        SendMediaMessageAction $action,
        SendingDeviceResolverService $deviceResolver,
    ): RedirectResponse {
        $user = $request->user();
        $apiKey = $this->resolveUserApiKey($user->id, $request->input('api_key_id'));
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
            $device = $deviceResolver->resolveForUser($user, $request->input('device_id'));
            $log = $action->handle(
                actor: $user,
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
        } catch (DeviceNotConnectedException|InsufficientQuotaException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back()->withErrors(['to' => $exception->getMessage()]);
        }

        if ($log->status === MessageStatus::Failed) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $log->error_message ?? 'Failed to send media.']);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Media message sent.']);

        return back();
    }

    private function resolveUserApiKey(int $userId, mixed $publicId): ?ApiKey
    {
        if (! is_string($publicId) || $publicId === '') {
            return null;
        }

        return ApiKey::query()
            ->where('user_id', $userId)
            ->where('public_id', $publicId)
            ->where('is_active', true)
            ->first();
    }
}
