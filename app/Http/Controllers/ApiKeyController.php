<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiKey\StoreApiKeyRequest;
use App\Http\Requests\ApiKey\UpdateApiKeyRequest;
use App\Http\Resources\ApiKeyResource;
use App\Http\Resources\DeviceResource;
use App\Models\ApiKey;
use App\Models\Device;
use App\Services\ApiKeyService;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request, QuotaService $quotaService): Response
    {
        $user = $request->user();
        $apiKeys = $user->apiKeys()->latest('id')->get();
        $sharedDevices = Device::query()->sharedWorking()->latest('id')->get();

        return Inertia::render('api-keys/Index', [
            'apiKeys' => ApiKeyResource::collection($apiKeys)->resolve(),
            'sharedDevices' => DeviceResource::collection($sharedDevices)->resolve(),
            'quotaSummary' => $quotaService->getCachedSummary($user),
            'revealedApiKey' => $request->session()->get('revealed_api_key'),
        ]);
    }

    public function store(StoreApiKeyRequest $request, ApiKeyService $apiKeyService): RedirectResponse
    {
        $result = $apiKeyService->create(
            user: $request->user(),
            name: $request->string('name')->toString(),
            textQuotaLimit: $request->filled('text_quota_limit') ? $request->integer('text_quota_limit') : null,
            mediaQuotaLimit: $request->filled('media_quota_limit') ? $request->integer('media_quota_limit') : null,
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => 'API Key created. Save your key now before leaving.']);

        return to_route('api-keys.index')->with('revealed_api_key', [
            'id' => $result['api_key']->public_id,
            'name' => $result['api_key']->name,
            'token' => $result['plain_token'],
        ]);
    }

    public function update(UpdateApiKeyRequest $request, ApiKey $apiKey): RedirectResponse
    {
        $apiKey->update([
            'name' => $request->string('name')->trim()->toString(),
            'text_quota_limit' => $request->filled('text_quota_limit') ? $request->integer('text_quota_limit') : null,
            'media_quota_limit' => $request->filled('media_quota_limit') ? $request->integer('media_quota_limit') : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'API Key settings updated.']);

        return back();
    }

    public function rotate(ApiKey $apiKey, ApiKeyService $apiKeyService): RedirectResponse
    {
        Gate::authorize('update', $apiKey);

        $plainToken = $apiKeyService->rotate($apiKey);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'API Key rotated. Copy the new token now.']);

        return to_route('api-keys.index')->with('revealed_api_key', [
            'id' => $apiKey->public_id,
            'name' => $apiKey->name,
            'token' => $plainToken,
        ]);
    }

    public function destroy(ApiKey $apiKey): RedirectResponse
    {
        Gate::authorize('delete', $apiKey);

        $apiKey->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'API Key deleted.']);

        return back();
    }
}
