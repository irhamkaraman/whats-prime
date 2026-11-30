import {
    architectureLayers,
    databaseEntities,
    docEndpoints,
    docErrors,
    docNavItems,
} from '@/lib/docs/sections';
import type {
    DocCategoryId,
    DocSearchEntry,
    DocSearchResult,
} from '@/types/docs';

export function buildDocSearchIndex(): DocSearchEntry[] {
    const entries: DocSearchEntry[] = [];

    for (const nav of docNavItems) {
        entries.push({
            id: `nav:${nav.id}`,
            anchorId: nav.id,
            title: nav.title,
            subtitle: nav.summary,
            category: nav.category,
            kind: 'Section',
            method: nav.method,
            keywords: nav.keywords,
        });
    }

    for (const endpoint of docEndpoints) {
        entries.push({
            id: `endpoint:${endpoint.anchorId}`,
            anchorId: endpoint.anchorId,
            title: `${endpoint.method} ${endpoint.path}`,
            subtitle: endpoint.summary,
            category: 'api',
            kind: 'Endpoint',
            method: endpoint.method,
            path: endpoint.path,
            keywords: [endpoint.title, ...endpoint.keywords],
        });

        for (const param of endpoint.params) {
            entries.push({
                id: `param:${param.anchorId}`,
                anchorId: param.anchorId,
                title: `${param.name} (${endpoint.method} ${endpoint.path})`,
                subtitle: `${param.rules} — ${param.description}`,
                category: 'api',
                kind: 'Parameter',
                method: endpoint.method,
                path: endpoint.path,
                keywords: [param.name, param.type, param.rules, endpoint.path],
            });
        }
    }

    for (const error of docErrors) {
        entries.push({
            id: `error:${error.anchorId}`,
            anchorId: error.anchorId,
            title: `HTTP ${error.status} — ${error.codeLabel}`,
            subtitle: `${error.message} ${error.cause}`,
            category: 'security',
            kind: 'Error',
            keywords: [
                String(error.status),
                error.codeLabel,
                error.message,
                error.resolution,
            ],
        });
    }

    for (const layer of architectureLayers) {
        entries.push({
            id: `arch:${layer.anchorId}`,
            anchorId: layer.anchorId,
            title: layer.layer,
            subtitle: `${layer.namespace} — ${layer.responsibility}`,
            category: 'architecture',
            kind: 'Architecture',
            keywords: [layer.namespace, ...layer.keyFiles],
        });
    }

    for (const entity of databaseEntities) {
        entries.push({
            id: `db:${entity.anchorId}`,
            anchorId: entity.anchorId,
            title: `Table: ${entity.table}`,
            subtitle: entity.purpose,
            category: 'architecture',
            kind: 'Architecture',
            keywords: [entity.table, ...entity.keyColumns],
        });
    }

    return entries;
}

export function searchDocs(
    entries: DocSearchEntry[],
    rawQuery: string,
    category: DocCategoryId = 'all',
): DocSearchResult[] {
    const query = rawQuery.trim().toLowerCase();
    const tokens = query === '' ? [] : query.split(/\s+/).filter(Boolean);

    const results: DocSearchResult[] = [];

    for (const entry of entries) {
        if (category !== 'all' && entry.category !== category) {
            continue;
        }

        if (tokens.length === 0) {
            if (entry.kind === 'Section' || entry.kind === 'Endpoint') {
                results.push({
                    ...entry,
                    score: entry.kind === 'Endpoint' ? 10 : 5,
                });
            }
            continue;
        }

        const titleLower = entry.title.toLowerCase();
        const subtitleLower = entry.subtitle.toLowerCase();
        const pathLower = (entry.path ?? '').toLowerCase();
        const keywordsLower = entry.keywords.join(' ').toLowerCase();
        const combined = `${titleLower} ${pathLower} ${subtitleLower} ${keywordsLower}`;

        const matchesAllTokens = tokens.every((token) =>
            combined.includes(token),
        );

        if (!matchesAllTokens) {
            continue;
        }

        let score = 0;

        if (titleLower === query || pathLower === query) {
            score += 120;
        } else if (titleLower.includes(query) || pathLower.includes(query)) {
            score += 70;
        }

        for (const token of tokens) {
            if (titleLower.includes(token)) {
                score += 25;
            }
            if (pathLower.includes(token)) {
                score += 22;
            }
            if (keywordsLower.includes(token)) {
                score += 14;
            }
            if (subtitleLower.includes(token)) {
                score += 6;
            }
        }

        if (entry.kind === 'Endpoint') {
            score += 12;
        } else if (entry.kind === 'Section') {
            score += 8;
        }

        results.push({ ...entry, score });
    }

    return results.sort((a, b) => b.score - a.score).slice(0, 18);
}
