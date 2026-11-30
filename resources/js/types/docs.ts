export type DocCategoryId =
    | 'all'
    | 'quickstart'
    | 'api'
    | 'quota'
    | 'webhooks'
    | 'security'
    | 'architecture';

export type DocSearchKind =
    | 'Section'
    | 'Endpoint'
    | 'Parameter'
    | 'Error'
    | 'Architecture'
    | 'Security';

export type DocPlatformSpecs = {
    freeTier: {
        maxDevices: number;
        textQuota: number;
        mediaQuota: number;
    };
    rateLimits: {
        apiIpPerMinute: number;
        clientApiPerMinute: number;
        wahaWebhookPerMinute: number;
    };
    mediaMaxKilobytes: number;
};

export type DocCategoryMeta = {
    id: DocCategoryId;
    label: string;
    shortLabel: string;
    description: string;
};

export type DocParamSpec = {
    anchorId: string;
    name: string;
    type: string;
    required: boolean;
    rules: string;
    description: string;
};

export type DocHeaderSpec = {
    name: string;
    required: boolean;
    example: string;
    description: string;
};

export type DocErrorSpec = {
    anchorId: string;
    status: number;
    codeLabel: string;
    message: string;
    cause: string;
    resolution: string;
};

export type DocEndpointSpec = {
    anchorId: string;
    method: 'GET' | 'POST';
    path: string;
    title: string;
    summary: string;
    authScheme: string;
    rateLimitNote: string;
    contentType: string;
    headers: DocHeaderSpec[];
    params: DocParamSpec[];
    successStatus: number;
    successResponseJson: string;
    possibleErrors: number[];
    snippetKind: 'device' | 'text' | 'media-url' | 'media-file';
    keywords: string[];
};

export type DocArchitectureLayer = {
    anchorId: string;
    layer: string;
    namespace: string;
    responsibility: string;
    keyFiles: string[];
};

export type DocDatabaseEntity = {
    anchorId: string;
    table: string;
    purpose: string;
    keyColumns: string[];
};

export type DocNavItem = {
    id: string;
    title: string;
    category: Exclude<DocCategoryId, 'all'>;
    method?: 'GET' | 'POST';
    summary: string;
    keywords: string[];
};

export type DocSearchEntry = {
    id: string;
    anchorId: string;
    title: string;
    subtitle: string;
    category: Exclude<DocCategoryId, 'all'>;
    kind: DocSearchKind;
    method?: 'GET' | 'POST';
    path?: string;
    keywords: string[];
};

export type DocSearchResult = DocSearchEntry & {
    score: number;
};
