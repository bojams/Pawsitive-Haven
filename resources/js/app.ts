import { createInertiaApp, router } from '@inertiajs/vue3';
import {
    initializeTheme,
    syncFromServerTheme,
} from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import ApplyLayout from '@/layouts/ApplyLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PageTransition from '@/layouts/PageTransition.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import SettingsShell from '@/layouts/settings/Shell.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { registerMotion } from '@/lib/motion';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            // PageTransition is always innermost so it wraps Inertia's keyed
            // page vnode. Keeping shells outside avoids animating the chrome.
            case name.startsWith('admin/'):
                return [PageTransition];
            case name === 'About':
            case name.startsWith('catalog/'):
            case name === 'adopter/MyAdoptions':
            case name === 'adopter/Saved':
            case name === 'adopter/Certificate':
                return [PublicLayout, PageTransition];
            case name === 'adopter/Apply':
                return [ApplyLayout, PageTransition];
            case name.startsWith('auth/'):
                return [AuthLayout, PageTransition];
            case name.startsWith('settings/'):
                return [SettingsShell, SettingsLayout, PageTransition];
            default:
                return [AppLayout, PageTransition];
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
        registerMotion(app);
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

router.on('success', (event) => {
    const page = event.detail.page;
    const user = (
        page.props as { auth?: { user?: { theme?: string | null } | null } }
    )?.auth?.user;

    if (user) {
        syncFromServerTheme(user.theme);
    }
});

// This will listen for flash toast data from the server...
initializeFlashToast();
