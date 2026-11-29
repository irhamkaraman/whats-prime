<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\ListWahaSessionsAction;
use App\Contracts\WahaGatewayInterface;
use App\Enums\QuotaType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustUserQuotaRequest;
use App\Models\QuotaTransaction;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class QuotaManagementController extends Controller
{
    public function index(
        Request $request,
        QuotaService $quotaService,
        WahaGatewayInterface $wahaGateway,
        ListWahaSessionsAction $listWahaSessions,
    ): Response {
        $users = User::query()
            ->with(['quota'])
            ->withCount(['devices', 'messageLogs'])
            ->latest('id')
            ->get()
            ->map(function (User $user) use ($quotaService): array {
                $quota = $user->quota ?? $quotaService->getOrCreateQuota($user);

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->value,
                    'devices_count' => $user->devices_count,
                    'messages_count' => $user->message_logs_count,
                    'max_devices' => $quota->max_devices,
                    'text_quota_total' => $quota->text_quota_total,
                    'text_quota_remaining' => $quota->text_quota_remaining,
                    'media_quota_total' => $quota->media_quota_total,
                    'media_quota_remaining' => $quota->media_quota_remaining,
                ];
            })
            ->values()
            ->all();

        $transactions = QuotaTransaction::query()
            ->with(['user', 'actor'])
            ->latest('created_at')
            ->latest('id')
            ->limit(25)
            ->get()
            ->map(static fn (QuotaTransaction $tx): array => [
                'id' => $tx->id,
                'user_email' => $tx->user?->email,
                'actor_email' => $tx->actor?->email,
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

        return Inertia::render('admin/Quotas', [
            'users' => $users,
            'transactions' => $transactions,
            'wahaReachable' => $wahaReachable,
            'wahaBaseUrl' => (string) config('services.waha.base_url'),
            'wahaSessions' => $wahaReachable ? $listWahaSessions->handle() : [],
        ]);
    }

    public function adjust(
        AdjustUserQuotaRequest $request,
        User $user,
        QuotaService $quotaService,
    ): RedirectResponse {
        $quotaService->adjustByAdmin(
            targetUser: $user,
            admin: $request->user(),
            quotaType: QuotaType::from($request->string('quota_type')->toString()),
            delta: $request->integer('delta'),
            reason: $request->string('reason')->toString(),
            maxDevices: $request->filled('max_devices') ? $request->integer('max_devices') : null,
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => "Quota updated for {$user->email}."]);

        return back();
    }
}
