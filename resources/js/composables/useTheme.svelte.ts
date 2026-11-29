import {
    themeState,
    type Appearance,
    type ResolvedAppearance,
} from '@/lib/theme.svelte';

export type { Appearance, ResolvedAppearance };

export function useTheme() {
    const state = themeState();

    const appearance = $derived(state.appearance.value);
    const resolvedAppearance = $derived(state.resolvedAppearance());

    function setAppearance(next: Appearance): void {
        state.updateAppearance(next);
    }

    function toggleTheme(): void {
        const next: Appearance =
            state.resolvedAppearance() === 'dark' ? 'light' : 'dark';
        state.updateAppearance(next);
    }

    return {
        get appearance(): Appearance {
            return appearance;
        },
        get resolvedAppearance(): ResolvedAppearance {
            return resolvedAppearance;
        },
        updateAppearance: setAppearance,
        toggleTheme,
    };
}
