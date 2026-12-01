import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import type { FlashToast } from '@/types/ui';

type FlashBag = {
    toast?: FlashToast;
    success?: string | null;
    error?: string | null;
};

export function initializeFlashToast(): void {
    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash as
            | FlashBag
            | undefined;

        if (!flash) {
            return;
        }

        const seen = new Set<string>();

        const notify = (type: FlashToast['type'], message?: string | null) => {
            if (!message || seen.has(message)) {
                return;
            }

            seen.add(message);
            toast[type](message);
        };

        if (flash.toast?.message) {
            notify(flash.toast.type, flash.toast.message);
        }

        notify('success', flash.success);
        notify('error', flash.error);
    });
}
