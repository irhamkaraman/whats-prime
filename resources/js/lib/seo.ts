import type { SeoMetadata } from '@/types/global';

function upsertMeta(
    id: string,
    attr: 'name' | 'property',
    key: string,
    content: string,
): void {
    let el = document.getElementById(id) as HTMLMetaElement | null;

    if (!el) {
        el = document.head.querySelector<HTMLMetaElement>(
            `meta[${attr}="${key}"]`,
        );
    }

    if (!el) {
        el = document.createElement('meta');
        el.id = id;
        el.setAttribute(attr, key);
        document.head.appendChild(el);
    }

    el.setAttribute('content', content);
}

function upsertLink(id: string, rel: string, href: string): void {
    let el = document.getElementById(id) as HTMLLinkElement | null;

    if (!el) {
        el = document.head.querySelector<HTMLLinkElement>(`link[rel="${rel}"]`);
    }

    if (!el) {
        el = document.createElement('link');
        el.id = id;
        el.rel = rel;
        document.head.appendChild(el);
    }

    el.href = href;
}

export function syncDocumentSeo(seo: SeoMetadata): void {
    if (typeof document === 'undefined') {
        return;
    }

    document.title = seo.title;

    upsertMeta('seo-description', 'name', 'description', seo.description);
    upsertMeta('seo-keywords', 'name', 'keywords', seo.keywords);
    upsertMeta('seo-robots', 'name', 'robots', seo.robots);
    upsertLink('seo-canonical', 'canonical', seo.canonical);

    upsertMeta('seo-og-type', 'property', 'og:type', seo.ogType);
    upsertMeta('seo-og-site-name', 'property', 'og:site_name', seo.siteName);
    upsertMeta('seo-og-locale', 'property', 'og:locale', seo.locale);
    upsertMeta('seo-og-title', 'property', 'og:title', seo.title);
    upsertMeta(
        'seo-og-description',
        'property',
        'og:description',
        seo.description,
    );
    upsertMeta('seo-og-url', 'property', 'og:url', seo.canonical);
    upsertMeta('seo-og-image', 'property', 'og:image', seo.ogImage);

    upsertMeta('seo-twitter-card', 'name', 'twitter:card', 'summary_large_image');
    upsertMeta('seo-twitter-title', 'name', 'twitter:title', seo.title);
    upsertMeta(
        'seo-twitter-description',
        'name',
        'twitter:description',
        seo.description,
    );
    upsertMeta('seo-twitter-image', 'name', 'twitter:image', seo.ogImage);

    let jsonLdEl = document.getElementById(
        'seo-jsonld',
    ) as HTMLScriptElement | null;

    if (!jsonLdEl) {
        jsonLdEl = document.createElement('script');
        jsonLdEl.id = 'seo-jsonld';
        jsonLdEl.type = 'application/ld+json';
        document.head.appendChild(jsonLdEl);
    }

    jsonLdEl.textContent = JSON.stringify(seo.jsonLd);
}
