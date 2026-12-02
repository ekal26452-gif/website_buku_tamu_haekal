import { createInertiaApp } from '@inertiajs/vue3';
import type { Component } from 'vue';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// The guest book itself is Blade based. Keep only the Inertia pages that still
// have generated Wayfinder helpers so the unused starter pages do not break the build.
const pages = import.meta.glob<{ default: Component }>([
    '../pages/**/*.vue',
    '!../pages/auth/ConfirmPassword.vue',
    '!../pages/auth/Register.vue',
    '!../pages/auth/TwoFactorChallenge.vue',
    '!../pages/settings/Security.vue',
]);

void createInertiaApp({
    resolve: async (name) => {
        const loader = pages[`../pages/${name}.vue`];

        if (!loader) {
            return {
                template: '<div>Halaman tidak tersedia.</div>',
            } as Component;
        }

        const module = await loader();

        return module.default;
    },
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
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
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
