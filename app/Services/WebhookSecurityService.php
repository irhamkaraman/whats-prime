<?php

namespace App\Services;

use Illuminate\Support\Str;

class WebhookSecurityService
{
    public function isSafeClientWebhookUrl(string $url): bool
    {
        $parts = parse_url($url);

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $scheme = strtolower($parts['scheme']);
        $allowedSchemes = app()->isProduction() ? ['https'] : ['http', 'https'];

        if (! in_array($scheme, $allowedSchemes, true)) {
            return false;
        }

        $host = strtolower(trim($parts['host'], '[]'));

        if ($host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        $ips = gethostbynamel($host);

        if ($ips === false || $ips === []) {
            return ! app()->isProduction();
        }

        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return false;
            }
        }

        return true;
    }

    public function generateSecret(): string
    {
        return 'whsec_'.Str::random(40);
    }

    public function signPayload(string $rawBody, string $secret): string
    {
        return hash_hmac('sha256', $rawBody, $secret);
    }

    public function verifyWahaRequest(
        ?string $providedHmac,
        ?string $providedToken,
        string $rawBody,
        string $algorithm = 'sha512',
    ): bool {
        $configuredSecret = (string) config('services.waha.webhook_secret', '');

        if ($configuredSecret === '') {
            return true;
        }

        if ($providedToken !== null && $providedToken !== '' && hash_equals($configuredSecret, $providedToken)) {
            return true;
        }

        if ($providedHmac !== null && $providedHmac !== '') {
            $algo = in_array(strtolower($algorithm), ['sha256', 'sha512'], true) ? strtolower($algorithm) : 'sha512';
            $expected = hash_hmac($algo, $rawBody, $configuredSecret);

            return hash_equals($expected, strtolower($providedHmac));
        }

        return false;
    }
}
