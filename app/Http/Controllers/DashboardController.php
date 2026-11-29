<?php

namespace App\Http\Controllers;

use App\Contracts\WahaGatewayInterface;
use App\Http\Resources\ApiKeyResource;
use App\Http\Resources\DeviceResource;
use App\Http\Resources\MessageLogResource;
use App\Models\Device;
use App\Models\MessageLog;
use App\Models\QuotaTransaction;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        QuotaService $quotaService,
        WahaGatewayInterface $wahaGateway,
    ): Response {
        $user = $request->user();
        $quotaSummary = $quotaService->getCachedSummary($user);

        $apiKeys = $user->apiKeys()
            ->latest('id')
            ->get();

        $sharedDevices = Device::query()
            ->sharedWorking()
            ->latest('id')
            ->get();

        $recentMessages = MessageLog::query()
            ->with(['device', 'apiKey'])
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->limit(8)
            ->get();

        $recentTransactions = QuotaTransaction::query()
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(static fn (QuotaTransaction $tx): array => [
                'id' => $tx->id,
                'quota_type' => $tx->quota_type->value,
                'transaction_type' => $tx->transaction_type->value,
                'amount' => $tx->amount,
                'balance_after' => $tx->balance_after,
                'description' => $tx->description,
                'created_at' => $tx->created_at?->toIso8601String(),
            ])
            ->values()
            ->all();

        $wahaReachable = (bool) Cache::remember(
            'waha:server:ping',
            15,
            static fn (): bool => $wahaGateway->isServerReachable(),
        );

        return Inertia::render('Dashboard', [
            'quotaSummary' => $quotaSummary,
            'apiKeys' => ApiKeyResource::collection($apiKeys)->resolve(),
            'sharedDevices' => DeviceResource::collection($sharedDevices)->resolve(),
            'recentMessages' => MessageLogResource::collection($recentMessages)->resolve(),
            'recentTransactions' => $recentTransactions,
            'wahaReachable' => $wahaReachable,
        ]);
    }
}
