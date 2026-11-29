<?php

namespace App\Http\Controllers;

use App\Enums\AutoReplyMatchType;
use App\Http\Requests\AutoReply\StoreAutoReplyRuleRequest;
use App\Http\Requests\AutoReply\UpdateAutoReplyRuleRequest;
use App\Http\Resources\AutoReplyRuleResource;
use App\Http\Resources\DeviceResource;
use App\Models\AutoReplyRule;
use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AutoReplyRuleController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $devices = $user->devices()->latest('id')->get();
        $deviceIds = $devices->pluck('id');

        $rules = AutoReplyRule::query()
            ->with('device')
            ->whereIn('device_id', $deviceIds)
            ->latest('id')
            ->get();

        return Inertia::render('automations/Index', [
            'devices' => DeviceResource::collection($devices)->resolve(),
            'rules' => AutoReplyRuleResource::collection($rules)->resolve(),
        ]);
    }

    public function store(StoreAutoReplyRuleRequest $request): RedirectResponse
    {
        $device = Device::query()
            ->where('user_id', $request->user()->id)
            ->where('public_id', $request->string('device_id')->toString())
            ->firstOrFail();

        AutoReplyRule::query()->create([
            'device_id' => $device->id,
            'keyword' => $request->string('keyword')->trim()->toString(),
            'match_type' => AutoReplyMatchType::from($request->string('match_type')->toString()),
            'reply_text' => $request->string('reply_text')->toString(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Auto-reply rule created.']);

        return back();
    }

    public function update(UpdateAutoReplyRuleRequest $request, AutoReplyRule $autoReplyRule): RedirectResponse
    {
        $autoReplyRule->update([
            'keyword' => $request->string('keyword')->trim()->toString(),
            'match_type' => AutoReplyMatchType::from($request->string('match_type')->toString()),
            'reply_text' => $request->string('reply_text')->toString(),
            'is_active' => $request->boolean('is_active'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Auto-reply rule updated.']);

        return back();
    }

    public function destroy(AutoReplyRule $autoReplyRule): RedirectResponse
    {
        Gate::authorize('delete', $autoReplyRule);

        $autoReplyRule->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Auto-reply rule deleted.']);

        return back();
    }
}
