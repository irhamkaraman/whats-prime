import type { Auth } from '@/types/auth';

export type SeoMetadata = {
    title: string;
    description: string;
    keywords: string;
    canonical: string;
    robots: string;
    ogType: string;
    ogImage: string;
    siteName: string;
    locale: string;
    llmsUrl: string;
    sitemapUrl: string;
    jsonLd: Array<Record<string, unknown>>;
};

// Extend ImportMeta interface for Vite...
declare module 'vite/client' {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME: string;
        [key: string]: string | boolean | undefined;
    }

    interface ImportMeta {
        readonly env: ImportMetaEnv;
        readonly glob: <T>(
            pattern: string,
            options?: { eager?: boolean },
        ) => Record<string, T>;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            appUrl: string;
            seo: SeoMetadata;
            auth: Auth;
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
    }
}
