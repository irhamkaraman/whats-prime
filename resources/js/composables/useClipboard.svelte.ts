export function useClipboard(resetAfterMs = 2000) {
    let copied = $state(false);
    let timeoutId: ReturnType<typeof setTimeout> | null = null;

    function resetSoon(): void {
        if (timeoutId !== null) {
            clearTimeout(timeoutId);
        }

        timeoutId = setTimeout(() => {
            copied = false;
            timeoutId = null;
        }, resetAfterMs);
    }

    async function copy(text: string): Promise<boolean> {
        if (typeof window === 'undefined' || !text) {
            return false;
        }

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(text);
                copied = true;
                resetSoon();
                return true;
            }
        } catch {
            // Fallback below when clipboard permission is restricted.
        }

        try {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            const ok = document.execCommand('copy');
            document.body.removeChild(textarea);

            if (ok) {
                copied = true;
                resetSoon();
            }

            return ok;
        } catch {
            return false;
        }
    }

    function destroy(): void {
        if (timeoutId !== null) {
            clearTimeout(timeoutId);
            timeoutId = null;
        }
    }

    return {
        get copied(): boolean {
            return copied;
        },
        copy,
        destroy,
    };
}
