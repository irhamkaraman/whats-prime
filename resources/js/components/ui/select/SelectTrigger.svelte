<script lang="ts">
	import { Select as SelectPrimitive } from 'bits-ui';
	import ChevronDownIcon from '@lucide/svelte/icons/chevron-down';
	import { cn } from '@/lib/utils';
	import type { ComponentProps } from 'svelte';

	type TriggerProps = ComponentProps<typeof SelectPrimitive.Trigger> & {
		size?: 'sm' | 'default';
	};

	let {
		ref = $bindable(null),
		class: className,
		children,
		size = 'default',
		...restProps
	}: TriggerProps = $props();
</script>

<SelectPrimitive.Trigger
	bind:ref
	data-slot="select-trigger"
	data-size={size}
	class={cn(
		"data-[placeholder]:text-muted-foreground [&_svg:not([class*='text-'])]:text-muted-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring aria-invalid:ring-2 aria-invalid:ring-destructive/40 bg-[var(--surface-subtle)] hover:bg-[var(--surface-elevated)] flex w-fit items-center justify-between gap-2 rounded-xl border-0 px-3.5 py-2 text-sm whitespace-nowrap shadow-none transition-colors select-none disabled:cursor-not-allowed disabled:opacity-50 data-[size=default]:h-10 data-[size=sm]:h-8 *:data-[slot=select-value]:line-clamp-1 *:data-[slot=select-value]:flex *:data-[slot=select-value]:items-center *:data-[slot=select-value]:gap-2 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4",
		className,
	)}
	{...restProps}
>
	{@render children?.()}
	<ChevronDownIcon class="size-4 opacity-60" />
</SelectPrimitive.Trigger>
