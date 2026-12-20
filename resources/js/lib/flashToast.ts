import { usePage } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import type { FlashToast } from '@/types/ui';

type FlashBag = {
    toast?: FlashToast | null;
    success?: string | null;
    error?: string | null;
};

export function syncFlashToasts(): void {
    const page = usePage();
    const flash = page.props.flash as FlashBag | undefined;

    if (!flash) return;

    if (flash.toast?.message) {
        toast[flash.toast.type](flash.toast.message);
    }

    if (flash.success) {
        toast.success(flash.success);
    }

    if (flash.error) {
        toast.error(flash.error);
    }
}
