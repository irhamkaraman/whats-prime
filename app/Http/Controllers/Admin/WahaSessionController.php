<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\ActivateSharedWahaSessionAction;
use App\Actions\Admin\ToggleWahaSessionStatusAction;
use App\Exceptions\WahaGatewayException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManageWahaSessionRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class WahaSessionController extends Controller
{
    public function activate(
        ManageWahaSessionRequest $request,
        ActivateSharedWahaSessionAction $action,
    ): RedirectResponse {
        try {
            $device = $action->activate(
                admin: $request->user(),
                sessionName: $request->string('session_name')->toString(),
                displayName: $request->input('name'),
            );
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$device->name} is now active as Shared Gateway for all clients."]);

        return back();
    }

    public function deactivate(
        ManageWahaSessionRequest $request,
        ActivateSharedWahaSessionAction $action,
    ): RedirectResponse {
        $action->deactivate($request->string('session_name')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Shared Gateway deactivated.']);

        return back();
    }

    public function start(
        ManageWahaSessionRequest $request,
        ToggleWahaSessionStatusAction $action,
    ): RedirectResponse {
        try {
            $action->start($request->string('session_name')->toString());
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'WAHA session started.']);

        return back();
    }

    public function stop(
        ManageWahaSessionRequest $request,
        ToggleWahaSessionStatusAction $action,
    ): RedirectResponse {
        try {
            $action->stop($request->string('session_name')->toString());
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'WAHA session stopped.']);

        return back();
    }
}
