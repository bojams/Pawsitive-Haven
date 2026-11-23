import { usePage } from '@inertiajs/vue3';
import {
    ClipboardList,
    HeartHandshake,
    LayoutGrid,
    PawPrint,
} from '@lucide/vue';
import { computed } from 'vue';
import { index as adoptionsIndex } from '@/routes/adoptions';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as adminAdoptionsIndex } from '@/routes/admin/adoptions';
import { index as animalsIndex } from '@/routes/admin/animals';
import { index as catalogIndex } from '@/routes/catalog';
import type { NavItem } from '@/types';

/**
 * Menu navigasi utama sesuai role pengguna yang sedang login.
 */
export function useMainNav() {
    const page = usePage();

    return computed<NavItem[]>(() => {
        const user = page.props.auth?.user;
        const items: NavItem[] = [];

        if (user?.role === 'admin' || user?.role === 'staff') {
            items.push(
                {
                    title: 'Dashboard',
                    href: adminDashboard(),
                    icon: LayoutGrid,
                },
                {
                    title: 'Data Hewan',
                    href: animalsIndex(),
                    icon: PawPrint,
                },
                {
                    title: 'Verifikasi Adopsi',
                    href: adminAdoptionsIndex(),
                    icon: ClipboardList,
                },
            );
        } else if (user) {
            items.push({
                title: 'Pengajuan Saya',
                href: adoptionsIndex(),
                icon: HeartHandshake,
            });
        }

        items.push({
            title: 'Katalog Hewan',
            href: catalogIndex(),
            icon: PawPrint,
        });

        return items;
    });
}
