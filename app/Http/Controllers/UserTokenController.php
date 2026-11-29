<?php

namespace App\Http\Controllers;

use App\Services\UserTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserTokenController extends Controller
{
    public function store(Request $request, UserTokenService $tokenService): RedirectResponse
    {
        $plainToken = $tokenService->rotate($request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Your API token is ready. Save it now.']);

        return back()->with('revealed_user_token', $plainToken);
    }
}
