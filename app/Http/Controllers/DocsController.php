<?php

namespace App\Http\Controllers;

use App\Services\QuotaService;
use Inertia\Inertia;
use Inertia\Response;

class DocsController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('docs/Index', [
            'platformSpecs' => [
                'freeTier' => [
                    'maxDevices' => QuotaService::FREE_MAX_DEVICES,
                    'textQuota' => QuotaService::FREE_TEXT_QUOTA,
                    'mediaQuota' => QuotaService::FREE_MEDIA_QUOTA,
                ],
                'rateLimits' => [
                    'apiIpPerMinute' => 120,
                    'clientApiPerMinute' => 60,
                    'wahaWebhookPerMinute' => 300,
                ],
                'mediaMaxKilobytes' => 10240,
            ],
        ]);
    }
}
