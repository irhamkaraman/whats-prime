<?php

namespace App\Http\Controllers;

use App\Services\SeoMetadataService;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(
        private readonly SeoMetadataService $seoService,
    ) {}

    public function robots(): Response
    {
        return response($this->seoService->buildRobotsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(): Response
    {
        return response($this->seoService->buildSitemapXml(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(): Response
    {
        return response($this->seoService->buildLlmsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llmsFull(): Response
    {
        return response($this->seoService->buildLlmsFullTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
