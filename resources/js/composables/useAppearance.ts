import type { ComputedRef, Ref } from 'vue';
import { computed, ref } from 'vue';
import type { Appearance, ResolvedAppearance } from '@/types';

export type { Appearance, ResolvedAppearance };

export type UseAppearanceReturn = {
    appearance: Ref<Appearance>;
    resolvedAppearance: ComputedRef<ResolvedAppearance>;
    updateAppearance: (value: Appearance) => void;
    syncFromServer: (theme: string | null | undefined) => void;
};

function readCookie(name: string): string | null {
    if (typeof document === 'undefined') {
        return null;
    }
    const match = document.cookie.match(
        new RegExp('(^|;\\s*)' + name + '=([^;]*)'),
    );
    return match ? decodeURIComponent(match[2]) : null;
}

function getXsrfToken(): string | null {
    const token = readCookie('XSRF-TOKEN');
    if (!token) {
        return null;
    }
    try {
        return decodeURIComponent(token);
    } catch {
        return token;
    }
}

export function updateTheme(value: Appearance): void {
    if (typeof window === 'undefined') {
        return;
    }

    let isDark = false;
    if (value === 'system') {
        isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    } else {
        isDark = value === 'dark';
    }

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
}

const setCookie = (name: string, value: string, days = 365) => {
    if (typeof document === 'undefined') {
        return;
    }

    const maxAge = days * 24 * 60 * 60;
    document.cookie = `${name}=${value};path=/;max-age=${maxAge};SameSite=Lax`;
};

const mediaQuery = () => {
    if (typeof window === 'undefined') {
        return null;
    }
    return window.matchMedia('(prefers-color-scheme: dark)');
};

function safeGetThemeStorage(): Appearance | null {
    try {
        const v = localStorage.getItem('theme');
        if (v === 'light' || v === 'dark' || v === 'system') {
            return v;
        }
        // migrate old key
        const old = localStorage.getItem('appearance');
        if (old === 'light' || old === 'dark' || old === 'system') {
            return old;
        }
    } catch {
        // ignore
    }
    return null;
}

function safeSetThemeStorage(value: Appearance): void {
    try {
        localStorage.setItem('theme', value);
    } catch {
        // ignore
    }
}

const prefersDark = (): boolean => {
    if (typeof window === 'undefined') {
        return false;
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
};

const systemPrefersDark = ref<boolean>(prefersDark());

const handleSystemThemeChange = (event?: MediaQueryListEvent) => {
    systemPrefersDark.value = event ? event.matches : prefersDark();
    if (appearance.value === 'system') {
        updateTheme('system');
    }
};

function readServerAppearance(): {
    appearance: Appearance | null;
    source: 'user' | 'guest' | null;
} {
    if (typeof document === 'undefined') {
        return { appearance: null, source: null };
    }

    const rawAppearance = document.documentElement.dataset.appearance;
    const rawSource = document.documentElement.dataset.appearanceSource;

    const parsedAppearance: Appearance | null =
        rawAppearance === 'light' ||
        rawAppearance === 'dark' ||
        rawAppearance === 'system'
            ? rawAppearance
            : null;

    const parsedSource: 'user' | 'guest' | null =
        rawSource === 'user' || rawSource === 'guest' ? rawSource : null;

    return {
        appearance: parsedAppearance,
        source: parsedSource,
    };
}

export function initializeTheme(): void {
    if (typeof window === 'undefined') {
        return;
    }

    systemPrefersDark.value = prefersDark();
    const server = readServerAppearance();

    let initial: Appearance;
    if (server.source === 'user' && server.appearance) {
        initial = server.appearance;
        safeSetThemeStorage(initial);
        setCookie('appearance', initial);
    } else {
        initial = safeGetThemeStorage() ?? server.appearance ?? 'system';
    }

    appearance.value = initial;
    updateTheme(initial);
    mediaQuery()?.removeEventListener('change', handleSystemThemeChange);
    mediaQuery()?.addEventListener('change', handleSystemThemeChange);
}

const appearance = ref<Appearance>('system');

export function useAppearance(): UseAppearanceReturn {
    const resolvedAppearance = computed<ResolvedAppearance>(() => {
        if (appearance.value === 'system') {
            return systemPrefersDark.value ? 'dark' : 'light';
        }
        return appearance.value;
    });

    function syncFromServer(theme: string | null | undefined) {
        syncFromServerTheme(theme);
    }

    async function updateAppearance(value: Appearance) {
        appearance.value = value;
        safeSetThemeStorage(value);
        setCookie('appearance', value);
        updateTheme(value);

        // Try to persist to server if logged in (best effort)
        try {
            const xsrf = getXsrfToken();
            const res = await fetch('/settings/theme', {
                method: 'PATCH',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(xsrf ? { 'X-XSRF-TOKEN': xsrf } : {}),
                },
                body: JSON.stringify({ theme: value }),
            });
            if (!res.ok) {
                // 401/419 etc: keep local change, just warn
                console.warn('Theme preference save failed:', res.status);
            }
        } catch (e) {
            console.warn('Theme preference save failed (network):', e);
            // do not revert
        }
    }

    return {
        appearance,
        resolvedAppearance,
        updateAppearance,
        syncFromServer,
    };
}

export function syncFromServerTheme(theme: string | null | undefined): void {
    let next: Appearance = 'system';
    if (theme === 'light' || theme === 'dark') {
        // DB says explicit light/dark - wins
        next = theme;
        safeSetThemeStorage(next);
        setCookie('appearance', next);
    } else {
        // DB says system/null - user wants to follow system
        next = 'system';
        safeSetThemeStorage('system');
        setCookie('appearance', 'system');
    }
    appearance.value = next;
    updateTheme(next);
}

export function resetAppearance(): void {
    // On logout: return to guest behavior (system/localStorage), do NOT force light
    const saved = safeGetThemeStorage();
    const next: Appearance = saved ?? 'system';
    appearance.value = next;
    setCookie('appearance', next);
    updateTheme(next);
}
