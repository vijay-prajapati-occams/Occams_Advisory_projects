<script setup lang="ts">
/**
 * The agency's Domains tab: the managed subdomain (can be renamed), custom domains with their DNS
 * records and verification state, and an honest explanation of how HTTPS works for each kind.
 */
import { useForm } from '@inertiajs/vue3';
import { ArrowUpRight, BadgeCheck, CircleSlash, Globe, Info, Link2, Plus, Power, RefreshCw, ShieldCheck, Star, Trash2, TriangleAlert } from '@lucide/vue';
import { computed, ref } from 'vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import DnsInstructions from '@/Components/platform/DnsInstructions.vue';
import { useDomainActions } from '@/Components/platform/domainActions';
import SslBadge from '@/Components/platform/SslBadge.vue';
import type { DomainPlatform, DomainRow } from '@/Components/platform/types';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { useConfirm } from '@/composables/useConfirm';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDateTime, timeAgo } from '@/lib/utils';

const props = defineProps<{
    agency: AgencySummary;
    domains: DomainRow[];
    managed: { label: string; max_length: number };
    platform: DomainPlatform;
}>();

const confirm = useConfirm();
const actions = useDomainActions();

const subdomain = computed(() => props.domains.find((domain) => domain.type === 'subdomain') ?? null);
const customDomains = computed(() => props.domains.filter((domain) => domain.type === 'custom'));
const primary = computed(() => props.domains.find((domain) => domain.is_primary) ?? null);

// --- Managed subdomain ----------------------------------------------------------------------
const subdomainForm = useForm({ subdomain: props.managed.label });
const subdomainChanged = computed(() => subdomainForm.subdomain.trim().toLowerCase() !== props.managed.label);

async function saveSubdomain(): Promise<void> {
    const next = subdomainForm.subdomain.trim().toLowerCase();

    const ok = await confirm({
        title: 'Change the managed subdomain?',
        message: `The website moves to ${next}.${props.platform.base_domain}. The current address ${subdomain.value?.host ?? ''} stops working immediately — links and bookmarks to it will break.`,
        confirmLabel: 'Change subdomain',
        tone: 'danger',
    });
    if (!ok) return;

    subdomainForm.put(route('admin.agencies.domains.subdomain', props.agency.id), {
        preserveScroll: true,
        onSuccess: () => subdomainForm.defaults({ subdomain: next }),
    });
}

// --- Custom domains -------------------------------------------------------------------------
const addForm = useForm({ host: '' });
const expanded = ref<number[]>([]);

function addDomain(): void {
    addForm.post(route('admin.agencies.domains.store', props.agency.id), {
        preserveScroll: true,
        onSuccess: () => addForm.reset(),
    });
}

const showsDns = (domain: DomainRow): boolean => domain.status === 'pending' || domain.status === 'failed' || expanded.value.includes(domain.id);

function toggleDns(domain: DomainRow): void {
    expanded.value = expanded.value.includes(domain.id) ? expanded.value.filter((id) => id !== domain.id) : [...expanded.value, domain.id];
}
</script>

<template>
    <AdminLayout :title="`Domains · ${agency.name}`" :breadcrumbs="[
        ...(hasRoute('admin.domains.index') ? [{ label: 'Domain Manager', href: route('admin.domains.index') }] : []),
        { label: agency.name, href: route('admin.agencies.show', agency.id) },
        { label: 'Domains' },
    ]">
        <AgencyHeader :agency="agency" current="domains" />

        <p v-if="platform.verifier === 'fake'" class="mb-6 flex items-start gap-2 rounded-lg border border-warning/30 bg-warning-soft px-4 py-3 text-[13px] text-body">
            <Info class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
            <span><span class="font-semibold text-ink">Development verifier is active.</span> Domains are approved without a DNS lookup (hosts starting with “fail.” are rejected). Use the DNS verifier in production.</span>
        </p>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <!-- Managed subdomain -->
                <Card title="Managed subdomain" description="Created with the website and always available. It cannot be removed, but you can rename it.">
                    <div v-if="subdomain" class="flex flex-wrap items-center gap-x-3 gap-y-2">
                        <span class="break-all font-mono text-[13.5px] font-medium text-ink">{{ subdomain.host }}</span>
                        <Badge v-if="subdomain.is_primary" tone="brand"><Star class="size-3" aria-hidden="true" /> Primary</Badge>
                        <StatusBadge :status="subdomain.status" :label="subdomain.status_label" />
                        <SslBadge :status="subdomain.ssl_status" />
                        <span class="ml-auto flex items-center gap-1">
                            <CopyButton :text="subdomain.url" label="Copy website URL" />
                            <Button v-if="actions.can(subdomain).makePrimary" size="sm" variant="secondary" @click="actions.makePrimary(subdomain)"><Star class="size-3.5" /> Set as primary</Button>
                            <Button v-if="actions.can(subdomain).disable" size="sm" variant="ghost" @click="actions.setEnabled(subdomain, false)"><CircleSlash class="size-3.5" /> Disable</Button>
                            <Button v-if="actions.can(subdomain).enable" size="sm" variant="secondary" @click="actions.setEnabled(subdomain, true)"><Power class="size-3.5" /> Enable</Button>
                        </span>
                    </div>

                    <form class="mt-5 border-t border-line pt-5" @submit.prevent="saveSubdomain">
                        <div class="flex flex-wrap items-start gap-3">
                            <Field label="Subdomain" :error="subdomainForm.errors.subdomain" v-slot="f" class="w-full sm:max-w-md sm:flex-1"
                                   :hint="`2–${managed.max_length} lowercase letters, digits or hyphens. Reserved names such as www, admin or api are not available.`">
                                <Input v-model="subdomainForm.subdomain" v-bind="f" :suffix="`.${platform.base_domain}`" :maxlength="managed.max_length" autocomplete="off" spellcheck="false" autocapitalize="none" />
                            </Field>
                            <Button type="submit" variant="secondary" class="sm:mt-[26px]" :disabled="!subdomainChanged" :loading="subdomainForm.processing">Change subdomain</Button>
                        </div>
                        <p v-if="subdomainChanged" class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-body">
                            <TriangleAlert class="mt-px size-3.5 shrink-0 text-warning" aria-hidden="true" />
                            The old address stops working as soon as you save. Nothing redirects from it.
                        </p>
                    </form>
                </Card>

                <!-- Custom domains -->
                <Card title="Custom domains" description="Connect a domain the agency owns, such as www.example.com." :padded="false">
                    <ul v-if="customDomains.length" class="divide-y divide-line">
                        <li v-for="domain in customDomains" :key="domain.id" class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                                <span class="break-all font-mono text-[13.5px] font-medium text-ink">{{ domain.host }}</span>
                                <Badge v-if="domain.is_primary" tone="brand"><Star class="size-3" aria-hidden="true" /> Primary</Badge>
                                <StatusBadge :status="domain.status" :label="domain.status_label" />
                                <SslBadge :status="domain.ssl_status" />
                            </div>

                            <p class="mt-1.5 text-xs text-muted">
                                <template v-if="domain.verified_at">Verified {{ formatDateTime(domain.verified_at) }}<template v-if="domain.verification_method"> via {{ domain.verification_method.toUpperCase() }} record</template></template>
                                <template v-else>Not verified — this domain does not serve the website yet</template>
                                <template v-if="domain.last_checked_at"> · last checked {{ timeAgo(domain.last_checked_at) }}</template>
                            </p>

                            <p v-if="domain.last_error && domain.status !== 'active'" class="mt-3 flex items-start gap-2 rounded-md border border-danger/20 bg-danger-soft px-3 py-2 text-xs leading-relaxed text-danger" role="status">
                                <TriangleAlert class="mt-px size-3.5 shrink-0" aria-hidden="true" />
                                <span>{{ domain.last_error }}</span>
                            </p>

                            <p v-if="domain.status === 'active' && domain.ssl_status === 'action_required'" class="mt-3 flex items-start gap-2 rounded-md border border-warning/30 bg-warning-soft px-3 py-2 text-xs leading-relaxed text-body">
                                <ShieldCheck class="mt-px size-3.5 shrink-0 text-warning" aria-hidden="true" />
                                <span>The domain is verified and serves the website, but no valid certificate has been confirmed. Issue one for <span class="font-mono">{{ domain.host }}</span> on your web server or proxy (for example with Let’s Encrypt), then run “Check HTTPS”.</span>
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <Button v-if="actions.can(domain).verify" size="sm" variant="primary" @click="actions.verify(domain)"><RefreshCw class="size-3.5" /> {{ domain.status === 'failed' ? 'Check DNS again' : 'Verify now' }}</Button>
                                <Button v-if="actions.can(domain).makePrimary" size="sm" variant="secondary" @click="actions.makePrimary(domain)"><Star class="size-3.5" /> Set as primary</Button>
                                <Button v-if="actions.can(domain).checkHttps" size="sm" variant="secondary" @click="actions.checkHttps(domain)"><ShieldCheck class="size-3.5" /> Check HTTPS</Button>
                                <Button v-if="domain.status === 'active'" size="sm" variant="ghost" :href="domain.url" external target="_blank" rel="noopener">Open <ArrowUpRight class="size-3.5" /></Button>
                                <Button v-if="domain.status === 'active' || domain.status === 'disabled'" size="sm" variant="ghost" :aria-expanded="showsDns(domain)" @click="toggleDns(domain)">{{ showsDns(domain) ? 'Hide DNS records' : 'DNS records' }}</Button>
                                <span class="ml-auto flex items-center gap-1">
                                    <Button v-if="actions.can(domain).enable" size="sm" variant="secondary" @click="actions.setEnabled(domain, true)"><Power class="size-3.5" /> Enable</Button>
                                    <Button v-if="actions.can(domain).disable" size="sm" variant="ghost" @click="actions.setEnabled(domain, false)"><CircleSlash class="size-3.5" /> Disable</Button>
                                    <Button v-if="actions.can(domain).remove" size="sm" variant="ghost" class="text-danger hover:bg-danger-soft hover:text-danger" @click="actions.remove(domain)"><Trash2 class="size-3.5" /> Remove</Button>
                                </span>
                            </div>

                            <div v-if="showsDns(domain)" class="mt-4 rounded-lg border border-line bg-surface p-4">
                                <p class="mb-3 text-xs text-muted">Create these records at the domain’s DNS provider. Changes can take up to 48 hours to propagate.</p>
                                <DnsInstructions :domain="domain" />
                            </div>
                        </li>
                    </ul>
                    <EmptyState v-else :icon="Globe" title="No custom domain connected" description="The website is reachable on its managed subdomain. Add a custom domain below to use the agency’s own address." />

                    <form class="border-t border-line bg-canvas/50 px-5 py-4" @submit.prevent="addDomain">
                        <div class="flex flex-wrap items-start gap-3">
                            <Field label="Add a custom domain" :error="addForm.errors.host" v-slot="f" class="w-full sm:max-w-md sm:flex-1" hint="Added as pending. It goes live only after the DNS record has been verified.">
                                <Input v-model="addForm.host" v-bind="f" placeholder="www.example.com" autocomplete="off" spellcheck="false" autocapitalize="none" inputmode="url" />
                            </Field>
                            <Button type="submit" variant="primary" class="sm:mt-[26px]" :disabled="!addForm.host.trim()" :loading="addForm.processing"><Plus class="size-4" /> Add domain</Button>
                        </div>
                    </form>
                </Card>
            </div>

            <!-- Explanations -->
            <div class="space-y-6">
                <Card title="Primary domain">
                    <p class="break-all font-mono text-[13.5px] font-medium text-ink">{{ primary?.host ?? '—' }}</p>
                    <p class="mt-2 text-[13px] leading-relaxed text-muted">Links, canonical URLs and the sitemap use the primary domain. Only verified, active domains can be primary, and there is always exactly one.</p>
                </Card>

                <Card title="How HTTPS works here">
                    <ul class="space-y-4 text-[13px] leading-relaxed">
                        <li class="flex gap-3">
                            <Link2 class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" />
                            <p class="text-muted"><span class="font-medium text-ink">Managed subdomains</span> are covered by the platform’s wildcard certificate for <span class="font-mono text-[12px]">*.{{ platform.base_domain }}</span>. Nothing to do.</p>
                        </li>
                        <li class="flex gap-3">
                            <BadgeCheck class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
                            <p class="text-muted"><span class="font-medium text-ink">Custom domains</span> need their own certificate. This application does not issue certificates: once a domain is verified, issue one on the web server or proxy in front of the platform.</p>
                        </li>
                        <li class="flex gap-3">
                            <ShieldCheck class="mt-0.5 size-4 shrink-0 text-success" aria-hidden="true" />
                            <p class="text-muted"><span class="font-medium text-ink">“Check HTTPS”</span> connects to the domain and reports whether a valid certificate is really being served. The status shown is only ever what that check observed.</p>
                        </li>
                    </ul>
                </Card>

                <Card title="Connecting a custom domain">
                    <ol class="list-decimal space-y-2 pl-4 text-[13px] leading-relaxed text-muted marker:font-medium marker:text-ink">
                        <li>Add the domain. It is stored as <span class="font-medium text-ink">pending</span>.</li>
                        <li>Create the TXT record shown for it, and a CNAME to <span class="break-all font-mono text-[12px] text-body">{{ platform.cname_target }}</span>.</li>
                        <li>Press <span class="font-medium text-ink">Verify now</span>. Only then does the domain serve the website.</li>
                        <li>Issue a certificate, then optionally make the domain primary.</li>
                    </ol>
                </Card>
            </div>
        </div>
    </AdminLayout>
</template>
