<script lang="ts">
    import { cn } from '@/lib/utils';

    type LogoSize = 'sm' | 'md' | 'lg';

    let {
        size = 'md',
        showWordmark = true,
        wordmarkClass = '',
        class: className = '',
    }: {
        size?: LogoSize;
        showWordmark?: boolean;
        wordmarkClass?: string;
        class?: string;
    } = $props();

    const uid = $props.id();
    const gradMain = `${uid}-prime-main`;
    const gradAccent = `${uid}-prime-accent`;

    const iconSizeMap: Record<LogoSize, string> = {
        sm: 'size-8',
        md: 'size-10',
        lg: 'size-12',
    };

    const textSizeMap: Record<LogoSize, string> = {
        sm: 'text-base',
        md: 'text-xl',
        lg: 'text-2xl',
    };
</script>

<span class={cn('inline-flex items-center gap-2.5 select-none', className)}>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 48 48"
        fill="none"
        aria-hidden="true"
        class={cn('shrink-0', iconSizeMap[size])}
    >
        <defs>
            <linearGradient
                id={gradMain}
                x1="6"
                y1="6"
                x2="42"
                y2="42"
                gradientUnits="userSpaceOnUse"
            >
                <stop offset="0%" stop-color="#E43D12" />
                <stop offset="52%" stop-color="#D6536D" />
                <stop offset="100%" stop-color="#EFB11D" />
            </linearGradient>
            <linearGradient
                id={gradAccent}
                x1="14"
                y1="14"
                x2="38"
                y2="34"
                gradientUnits="userSpaceOnUse"
            >
                <stop offset="0%" stop-color="#FFA2B6" />
                <stop offset="100%" stop-color="#EFB11D" />
            </linearGradient>
        </defs>

        <!-- Outer editorial chat-prism silhouette -->
        <path
            d="M24 4C12.954 4 4 12.63 4 23.273c0 4.022 1.28 7.758 3.468 10.85L5.2 42.8a1.2 1.2 0 0 0 1.498 1.454l8.67-2.467A20.38 20.38 0 0 0 24 43.545c11.046 0 20-8.629 20-20.272C44 12.63 35.046 4 24 4Z"
            fill={`url(#${gradMain})`}
        />

        <!-- Inner geometric prime-wave ribbon -->
        <path
            d="M14.5 18.25a2.1 2.1 0 0 1 3.74-.62l3.47 4.78 4.46-6.25a2.1 2.1 0 0 1 3.43.01l3.9 5.56a2.1 2.1 0 1 1-3.44 2.41l-2.19-3.12-4.44 6.22a2.1 2.1 0 0 1-3.42-.01l-3.46-4.76-1.94 2.81a2.1 2.1 0 1 1-3.46-2.38l3.35-4.65Z"
            fill="#FAF9F5"
        />

        <!-- Accent beacon dot -->
        <circle cx="33.5" cy="14.5" r="3" fill={`url(#${gradAccent})`} />
    </svg>

    {#if showWordmark}
        <span
            class={cn(
                'font-semibold tracking-tight leading-none',
                textSizeMap[size],
                wordmarkClass,
            )}
        >
            <span class="text-foreground">Whats</span><span
                class="bg-prime-brand bg-clip-text text-transparent">Prime</span
            >
        </span>
    {/if}
</span>
