export type DeviceStatus =
    | 'stopped'
    | 'starting'
    | 'scan_qr_code'
    | 'working'
    | 'failed';

export type QuotaSummary = {
    max_devices: number;
    text_total: number;
    text_remaining: number;
    text_used: number;
    media_total: number;
    media_remaining: number;
    media_used: number;
};

export type ApiKeyItem = {
    id: string;
    name: string;
    token_prefix: string;
    text_quota_limit: number | null;
    text_quota_used: number;
    media_quota_limit: number | null;
    media_quota_used: number;
    is_active: boolean;
    last_used_at: string | null;
    created_at: string | null;
};

export type SharedGatewayInfo = {
    id: string;
    name: string;
    status: DeviceStatus;
    is_shared: boolean;
    last_connected_at: string | null;
    created_at: string | null;
};

/**
 * @deprecated Use SharedGatewayInfo for client-facing gateway props.
 */
export type Device = {
    id: string;
    name: string;
    session_name: string | null;
    phone_number: string | null;
    status: DeviceStatus;
    is_shared: boolean;
    is_owner: boolean;
    api_token_prefix: string | null;
    api_token_last_used_at: string | null;
    webhook_url: string | null;
    has_webhook_secret: boolean;
    last_connected_at: string | null;
    created_at: string | null;
};

export type WahaLiveSession = {
    session_name: string;
    status: DeviceStatus;
    phone_number: string | null;
    push_name: string | null;
    device_id: string | null;
    device_name: string | null;
    owner_email: string | null;
    is_shared: boolean;
};

export type MessageLogItem = {
    id: string;
    device_id: string | null;
    device_name: string | null;
    api_key_name: string | null;
    direction: 'inbound' | 'outbound';
    message_type: 'text' | 'image' | 'document';
    chat_id: string;
    body: string | null;
    media_url: string | null;
    media_filename: string | null;
    waha_message_id: string | null;
    status: 'queued' | 'sent' | 'delivered' | 'failed' | 'received';
    quota_charged: number;
    error_message: string | null;
    created_at: string | null;
};

export type QuotaTransactionItem = {
    id: number;
    user_email?: string | null;
    actor_email?: string | null;
    quota_type: 'text' | 'media';
    transaction_type: 'initial_grant' | 'usage' | 'refund' | 'admin_adjustment';
    amount: number;
    balance_after: number;
    description: string;
    created_at: string | null;
};

export type AutoReplyRuleItem = {
    id: number;
    device_id: string | null;
    device_name: string | null;
    keyword: string;
    match_type: 'exact' | 'contains';
    reply_text: string;
    is_active: boolean;
    created_at: string | null;
};

export type AdminUserQuotaRow = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'client';
    devices_count: number;
    messages_count: number;
    max_devices: number;
    text_quota_total: number;
    text_quota_remaining: number;
    media_quota_total: number;
    media_quota_remaining: number;
};
