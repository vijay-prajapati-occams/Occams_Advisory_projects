import { router } from '@inertiajs/vue3';
import { useConfirm } from '@/composables/useConfirm';
import { route } from '@/lib/route';
import type { DomainRow } from './types';

/**
 * The domain actions shared by the central Domain Manager and the agency's Domains tab.
 * Every action is a POST/PATCH/DELETE to the agency-scoped route; the server enforces all rules.
 */
export function useDomainActions(options: { only?: string[] } = {}) {
    const confirm = useConfirm();
    const visit = { preserveScroll: true, ...(options.only ? { only: [...options.only, 'flash', 'errors'] } : {}) };
    const params = (domain: DomainRow) => ({ agency: domain.agency.id, domain: domain.id });

    const verify = (domain: DomainRow): void => router.post(route('admin.agencies.domains.verify', params(domain)), {}, visit);

    const checkHttps = (domain: DomainRow): void => router.post(route('admin.agencies.domains.https', params(domain)), {}, visit);

    async function makePrimary(domain: DomainRow): Promise<void> {
        const ok = await confirm({
            title: `Make ${domain.host} the primary domain?`,
            message: 'Links, the sitemap and canonical URLs of this website will use this domain. The other active domains keep working.',
            confirmLabel: 'Set as primary',
        });
        if (ok) router.post(route('admin.agencies.domains.primary', params(domain)), {}, visit);
    }

    async function setEnabled(domain: DomainRow, enabled: boolean): Promise<void> {
        if (!enabled) {
            const ok = await confirm({
                title: `Disable ${domain.host}?`,
                message: 'The website stops answering on this hostname immediately. You can enable it again at any time.',
                confirmLabel: 'Disable domain',
                tone: 'danger',
            });
            if (!ok) return;
        }
        router.patch(route('admin.agencies.domains.status', params(domain)), { enabled }, visit);
    }

    async function remove(domain: DomainRow): Promise<void> {
        const ok = await confirm({
            title: `Remove ${domain.host}?`,
            message: 'The domain is detached from this website and stops working. To use it again it has to be added and verified from scratch.',
            confirmLabel: 'Remove domain',
            tone: 'danger',
            requireText: domain.host,
        });
        if (ok) router.delete(route('admin.agencies.domains.destroy', params(domain)), visit);
    }

    /** What the server will accept for this row – used to show / hide menu items. */
    const can = (domain: DomainRow) => ({
        verify: domain.type === 'custom' && (domain.status === 'pending' || domain.status === 'failed'),
        checkHttps: domain.type === 'custom' && domain.status === 'active',
        makePrimary: domain.status === 'active' && domain.is_verified && !domain.is_primary,
        disable: domain.status !== 'disabled' && !domain.is_primary,
        enable: domain.status === 'disabled',
        remove: domain.type === 'custom' && !domain.is_primary,
    });

    return { verify, checkHttps, makePrimary, setEnabled, remove, can };
}
