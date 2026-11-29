import type { DeviceStatus } from '@/types';

export function quotaPercentage(remaining: number, total: number): number {
    if (total <= 0) {
        return 0;
    }

    return Math.max(0, Math.min(100, Math.round((remaining / total) * 100)));
}

export function deviceStatusLabel(status: DeviceStatus): string {
    switch (status) {
        case 'working':
            return 'Connected';
        case 'scan_qr_code':
            return 'Scan QR / Pair';
        case 'starting':
            return 'Starting';
        case 'failed':
            return 'Failed';
        default:
            return 'Stopped';
    }
}

export function deviceStatusVariant(
    status: DeviceStatus,
): 'default' | 'secondary' | 'destructive' | 'outline' {
    switch (status) {
        case 'working':
            return 'default';
        case 'scan_qr_code':
        case 'starting':
            return 'secondary';
        case 'failed':
            return 'destructive';
        default:
            return 'outline';
    }
}

export function formatShortDate(iso: string | null | undefined): string {
    if (!iso) {
        return '-';
    }

    const date = new Date(iso);

    if (Number.isNaN(date.getTime())) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(date);
}

export function statusPillVariant(
    status: DeviceStatus,
): 'success' | 'warning' | 'danger' | 'neutral' {
    switch (status) {
        case 'working':
            return 'success';
        case 'scan_qr_code':
        case 'starting':
            return 'warning';
        case 'failed':
            return 'danger';
        default:
            return 'neutral';
    }
}

export function formatCount(value: number): string {
    return new Intl.NumberFormat('en-US').format(value);
}
