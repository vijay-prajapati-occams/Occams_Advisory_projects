import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { SharedProps } from '@/types';

/**
 * Permission helpers for hiding UI the user cannot use.
 * Purely cosmetic: every action is authorised again on the server.
 */
export function usePermissions() {
    const page = usePage<SharedProps>();
    const permissions = computed(() => page.props.auth?.permissions ?? []);
    const user = computed(() => page.props.auth?.user ?? null);

    const can = (permission: string): boolean => permissions.value.includes(permission);
    const canAny = (...list: string[]): boolean => list.some(can);

    return { can, canAny, user, isSuperAdmin: computed(() => user.value?.is_super_admin ?? false) };
}
