<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { syncDocumentSeo } from '@/lib/seo';
    import type { SeoMetadata } from '@/types/global';

    let {
        title = '',
        description,
        keywords,
        canonical,
        robots,
        ogType,
        ogImage,
        jsonLd,
        children,
    }: {
        title?: string;
        description?: string;
        keywords?: string;
        canonical?: string;
        robots?: string;
        ogType?: string;
        ogImage?: string;
        jsonLd?: Array<Record<string, unknown>>;
        children?: Snippet;
    } = $props();

    const appName = import.meta.env.VITE_APP_NAME || 'WhatsPrime';

    const resolvedSeo = $derived.by<SeoMetadata>(() => {
        const shared = page.props.seo;
        const resolvedTitle = title
            ? title.includes(appName)
                ? title
                : `${title} - ${appName}`
            : shared?.title || appName;

        return {
            title: resolvedTitle,
            description: description ?? shared?.description ?? '',
            keywords: keywords ?? shared?.keywords ?? '',
            canonical: canonical ?? shared?.canonical ?? '',
            robots: robots ?? shared?.robots ?? 'noindex, nofollow',
            ogType: ogType ?? shared?.ogType ?? 'website',
            ogImage: ogImage ?? shared?.ogImage ?? '',
            siteName: shared?.siteName ?? appName,
            locale: shared?.locale ?? 'en_US',
            llmsUrl: shared?.llmsUrl ?? '/llms.txt',
            sitemapUrl: shared?.sitemapUrl ?? '/sitemap.xml',
            jsonLd: jsonLd ?? shared?.jsonLd ?? [],
        };
    });

    $effect(() => {
        syncDocumentSeo(resolvedSeo);
    });
</script>

<svelte:head>
    <title>{resolvedSeo.title}</title>
    {@render children?.()}
</svelte:head>
