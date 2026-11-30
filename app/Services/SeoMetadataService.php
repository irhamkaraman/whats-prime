<?php

namespace App\Services;

use Illuminate\Http\Request;

class SeoMetadataService
{
    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     keywords: string,
     *     canonical: string,
     *     robots: string,
     *     ogType: string,
     *     ogImage: string,
     *     siteName: string,
     *     locale: string,
     *     llmsUrl: string,
     *     sitemapUrl: string,
     *     jsonLd: array<int, array<string, mixed>>
     * }
     */
    public function forRequest(Request $request): array
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $siteName = (string) config('app.name', 'WhatsPrime');
        $routeName = (string) ($request->route()?->getName() ?? '');
        $path = '/'.ltrim($request->path(), '/');

        if ($path === '//') {
            $path = '/';
        }

        $canonical = $path === '/' ? $baseUrl : $baseUrl.$path;
        $ogImage = $baseUrl.'/og-whatsprime.png';
        $llmsUrl = $baseUrl.'/llms.txt';
        $sitemapUrl = $baseUrl.'/sitemap.xml';

        if ($routeName === 'home') {
            return [
                'title' => 'WhatsPrime — Free WhatsApp API Gateway (1,000 Messages/Month)',
                'description' => 'WhatsPrime is a free WhatsApp API gateway service offering 1,000 free messages per month with zero paid subscriptions, scoped API keys, media delivery, and shared gateway automation.',
                'keywords' => 'WhatsPrime, Free WhatsApp API, WhatsApp API Gratis, WhatsApp API 1000 Pesan/Bulan, Shared WhatsApp Gateway, WhatsApp REST API Gratis, WAHA API Gateway, Free WhatsApp Notification API',
                'canonical' => $baseUrl,
                'robots' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
                'ogType' => 'website',
                'ogImage' => $ogImage,
                'siteName' => $siteName,
                'locale' => 'en_US',
                'llmsUrl' => $llmsUrl,
                'sitemapUrl' => $sitemapUrl,
                'jsonLd' => $this->homeSchemas($baseUrl, $siteName, $ogImage),
            ];
        }

        if ($routeName === 'docs.index') {
            return [
                'title' => 'Developer Documentation — Free WhatsApp REST API v1 | WhatsPrime',
                'description' => 'Complete REST API v1 documentation, X-Api-Key authentication, 1,000 free monthly message quota rules, webhook HMAC signatures, and system architecture for WhatsPrime.',
                'keywords' => 'WhatsPrime API Docs, Free WhatsApp API Documentation, Dokumentasi WhatsApp API Gratis, REST API v1 WhatsApp, X-Api-Key, Webhook HMAC SHA256, 1000 Free Messages',
                'canonical' => $canonical,
                'robots' => 'index, follow, max-snippet:-1, max-image-preview:large',
                'ogType' => 'article',
                'ogImage' => $ogImage,
                'siteName' => $siteName,
                'locale' => 'en_US',
                'llmsUrl' => $llmsUrl,
                'sitemapUrl' => $sitemapUrl,
                'jsonLd' => $this->docsSchemas($baseUrl, $siteName, $canonical, $ogImage),
            ];
        }

        return [
            'title' => $siteName.' — Free WhatsApp API Gateway',
            'description' => 'Free shared WhatsApp API gateway workspace with 1,000 free text messages per month.',
            'keywords' => 'WhatsPrime, WhatsApp API Gratis',
            'canonical' => $canonical,
            'robots' => 'noindex, nofollow',
            'ogType' => 'website',
            'ogImage' => $ogImage,
            'siteName' => $siteName,
            'locale' => 'en_US',
            'llmsUrl' => $llmsUrl,
            'sitemapUrl' => $sitemapUrl,
            'jsonLd' => [],
        ];
    }

    public function buildRobotsTxt(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');

        return implode("\n", [
            '# WhatsPrime Search Engine & AI Search Crawler Policy',
            '# Free WhatsApp API Gateway (1,000 messages/month)',
            '',
            'User-agent: *',
            'Allow: /',
            'Allow: /docs',
            'Allow: /llms.txt',
            'Allow: /llms-full.txt',
            'Allow: /sitemap.xml',
            'Disallow: /dashboard',
            'Disallow: /api-keys',
            'Disallow: /messages',
            'Disallow: /admin',
            'Disallow: /settings',
            'Disallow: /api/',
            'Disallow: /login',
            'Disallow: /register',
            '',
            '# Explicitly welcome AI Search & Citation Crawlers (GEO)',
            'User-agent: Googlebot',
            'Allow: /',
            '',
            'User-agent: Bingbot',
            'Allow: /',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            '',
            'User-agent: GPTBot',
            'Allow: /',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            '',
            '# Block bulk non-search dataset scrapers',
            'User-agent: CCBot',
            'Disallow: /',
            '',
            'User-agent: Bytespider',
            'Disallow: /',
            '',
            "Sitemap: {$baseUrl}/sitemap.xml",
            '',
        ]);
    }

    public function buildSitemapXml(): string
    {
        $baseUrl = htmlspecialchars(rtrim((string) config('app.url'), '/'), ENT_XML1);
        $lastMod = '2026-11-30';

        $urls = [
            [
                'loc' => $baseUrl.'/',
                'lastmod' => $lastMod,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => $baseUrl.'/docs',
                'lastmod' => $lastMod,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
        ];

        $entries = array_map(
            static fn (array $item): string => "  <url>\n"
                ."    <loc>{$item['loc']}</loc>\n"
                ."    <lastmod>{$item['lastmod']}</lastmod>\n"
                ."    <changefreq>{$item['changefreq']}</changefreq>\n"
                ."    <priority>{$item['priority']}</priority>\n"
                .'  </url>',
            $urls,
        );

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            ."<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            .implode("\n", $entries)."\n"
            ."</urlset>\n";
    }

    public function buildLlmsTxt(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $textQuota = QuotaService::FREE_TEXT_QUOTA;
        $mediaQuota = QuotaService::FREE_MEDIA_QUOTA;

        return implode("\n", [
            '# WhatsPrime',
            '',
            "> WhatsPrime is a 100% free shared WhatsApp API gateway service for developers and teams, providing {$textQuota} free text messages per month and {$mediaQuota} media messages with zero paid plans, zero credit card requirements, and instant REST API keys.",
            '',
            '## Primary Public Pages',
            '',
            "- [WhatsPrime Home]({$baseUrl}/): Product overview, free shared gateway capabilities, interactive payload inspector, and quickstart.",
            "- [Developer Documentation & Architecture]({$baseUrl}/docs): Complete REST API v1 specification, code snippets (cURL, JavaScript, PHP, Python), webhook verification, error catalog, and system architecture.",
            "- [Full AI Context Reference]({$baseUrl}/llms-full.txt): Single-file technical summary for LLM citation and coding assistants.",
            '',
            '## Service Model & Free Monthly Quota',
            '',
            '- **Service Cost:** Free service (Layanan Gratis). There are no paid subscriptions or paywalls.',
            "- **Monthly Quota Allocation:** Every workspace receives {$textQuota} free text messages per month and {$mediaQuota} media messages on the free shared gateway.",
            '- **Zero Device Pairing:** Applications connect through scoped REST API keys (`wp_key_...`) into a centrally operated WAHA gateway pool without running headless browsers or scanning QR codes.',
            '- **Per-Key Governance:** Developers can issue multiple API keys, assign independent text and media caps, rotate secrets without downtime, and disable compromised keys immediately.',
            '- **Atomic Quota Safety:** Pessimistic cache and database locks (`QuotaService`) prevent race conditions and automatically refund reserved quota if upstream delivery returns HTTP 502.',
            '',
            '## REST API v1 Endpoints',
            '',
            "- `GET {$baseUrl}/api/v1/device` — Inspect active gateway readiness, API key usage counters, and cached quota remaining.",
            "- `POST {$baseUrl}/api/v1/messages/text` — Send UTF-8 WhatsApp text messages (auto-normalizes local prefixes such as `08...` to `628...@c.us`).",
            "- `POST {$baseUrl}/api/v1/messages/media` — Deliver images or documents (PDF, DOCX, XLSX, PNG, JPG, WEBP) up to 10 MB via public SSRF-validated URL or multipart binary upload.",
            '',
            '## Keywords (English & Indonesian)',
            '',
            '- Free WhatsApp API Gateway, WhatsApp API Gratis 1000 Pesan/Bulan, Shared WhatsApp REST API, Automated WhatsApp Notification Service.',
            '',
        ]);
    }

    public function buildLlmsFullTxt(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');

        return implode("\n", [
            $this->buildLlmsTxt(),
            '## Authentication & Headers',
            '',
            '- Pass `X-Api-Key: wp_key_...` (recommended) or `Authorization: Bearer wp_key_...` plus `Accept: application/json`.',
            '- API tokens are stored exclusively as SHA-256 hashes (`token_hash`) with non-secret prefixes (`token_prefix`).',
            '',
            '## Rate Limits',
            '',
            '- `api-ip`: 120 requests/minute per client IP address.',
            '- `client-api`: 60 requests/minute scoped per API key (`api_key:{id}`).',
            '- `waha-webhook`: 300 requests/minute for inbound WAHA callbacks.',
            '',
            '## Webhook Security & Forwarding',
            '',
            "- Inbound WAHA events arrive at `POST {$baseUrl}/api/webhooks/waha` verified with `X-Webhook-Hmac` (`sha512`) or `X-Webhook-Token`.",
            '- Client webhook forwarding (`ForwardClientWebhookJob`) retries up to 3 times with `[10s, 30s, 90s]` exponential backoff and signs outbound JSON bodies using `X-WhatsPrime-Signature` (HMAC-SHA256).',
            '- SSRF protections validate schemes, block `localhost`, `.local`, `.internal`, embedded credentials, and private/reserved IPs after DNS lookup.',
            '',
            '## Error Contracts',
            '',
            '- `401 Unauthorized`: Invalid or inactive API key.',
            '- `402 Payment Required`: Account or API key quota exhausted.',
            '- `404 Not Found` / `405 Method Not Allowed`: Sanitized JSON without stack traces or server paths.',
            '- `409 Conflict`: No working WhatsApp gateway session is currently connected.',
            '- `422 Unprocessable Entity`: Request validation or SSRF URL rejection.',
            '- `429 Too Many Requests`: Sliding rate limit exceeded.',
            '- `502 Bad Gateway`: Upstream gateway failure (reserved credit is automatically refunded).',
            '',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function homeSchemas(string $baseUrl, string $siteName, string $ogImage): array
    {
        $textQuota = QuotaService::FREE_TEXT_QUOTA;

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => $baseUrl,
                'logo' => $baseUrl.'/favicon.svg',
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $siteName,
                'url' => $baseUrl,
                'inLanguage' => ['en', 'id'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $baseUrl.'/docs',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => $siteName,
                'applicationCategory' => 'DeveloperApplication',
                'operatingSystem' => 'Web, Linux, Windows, macOS (REST HTTP API)',
                'url' => $baseUrl,
                'image' => $ogImage,
                'isAccessibleForFree' => true,
                'description' => "WhatsPrime is a 100% free WhatsApp API gateway service offering {$textQuota} free messages per month with scoped REST API keys, media uploads, and zero phone pairing.",
                'featureList' => [
                    "Free {$textQuota} text messages per month with zero subscription fee",
                    '800 media message credits with SSRF-guarded URL and 10 MB upload support',
                    'Scoped wp_key_ API credentials with per-key quota limits and rotation',
                    'Shared WAHA gateway pool with automatic quota refund on upstream failure',
                    'HMAC-SHA256 signed client webhook forwarding',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'USD',
                    'availability' => 'https://schema.org/InStock',
                    'description' => "Free service: {$textQuota} WhatsApp text messages per month included at no cost.",
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function docsSchemas(
        string $baseUrl,
        string $siteName,
        string $canonical,
        string $ogImage,
    ): array {
        $textQuota = QuotaService::FREE_TEXT_QUOTA;

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'TechArticle',
                'headline' => 'WhatsPrime REST API v1 Documentation & System Architecture',
                'description' => "Developer manual for WhatsPrime free WhatsApp API service ({$textQuota} free messages/month), including endpoints, atomic quota locks, HMAC webhooks, and error contracts.",
                'url' => $canonical,
                'image' => $ogImage,
                'isAccessibleForFree' => true,
                'datePublished' => '2026-11-30',
                'dateModified' => '2026-11-30',
                'inLanguage' => 'en',
                'author' => [
                    '@type' => 'Organization',
                    'name' => $siteName,
                    'url' => $baseUrl,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => $siteName,
                    'url' => $baseUrl,
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $baseUrl.'/favicon.svg',
                    ],
                ],
            ],
        ];
    }
}
