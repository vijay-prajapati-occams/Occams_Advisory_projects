<script setup lang="ts">
/**
 * One quotation: the customer-facing document (the HTML twin of the PDF) next to its facts and
 * actions – edit (drafts only), download, e-mail, mark as sent, revise, accept / expire.
 */
import { Link, router, useForm } from '@inertiajs/vue3';
import { CircleCheck, Clock, Copy, Download, Ellipsis, ExternalLink, Info, Lock, Mail, Pencil, Send, Trash2, TriangleAlert, UserRound } from '@lucide/vue';
import { ref } from 'vue';
import DocumentFrame from '@/Components/sales/DocumentFrame.vue';
import { quoteMoney } from '@/Components/sales/quotationMath';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import Field from '@/Components/ui/Field.vue';
import Modal from '@/Components/ui/Modal.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDate, formatDateTime } from '@/lib/utils';

interface Quotation {
    id: number;
    reference: string;
    number: string;
    version: number;
    status: string;
    customer_name: string;
    customer_email: string | null;
    customer_phone: string | null;
    destination: string | null;
    package_title: string | null;
    travel_start: string | null;
    travel_end: string | null;
    adults: number;
    children: number;
    currency: string;
    tax_rate: number;
    discount_type: string;
    discount_value: number;
    subtotal: number;
    discount_amount: number;
    tax_amount: number;
    total: number;
    valid_until: string | null;
    is_overdue: boolean;
    sent_at: string | null;
    created_at: string;
    updated_at: string;
    created_by: string | null;
    snapshot_agency: string | null;
    captured_at: string | null;
}

interface Version {
    id: number;
    reference: string;
    version: number;
    status: string;
    total: number;
    currency: string;
    created_at: string;
    sent_at: string | null;
    is_current: boolean;
}

const props = defineProps<{
    quotation: Quotation;
    agency: { id: number; name: string; deleted: boolean };
    lead: { id: number; name: string; status: string; can_view: boolean } | null;
    versions: Version[];
    can: { edit: boolean; delete: boolean; mark_sent: boolean; email: boolean; revise: boolean; accept: boolean; expire: boolean };
    urls: { preview: string; pdf: string };
}>();

const confirm = useConfirm();
const money = (amount: number): string => quoteMoney(amount, props.quotation.currency);

// The preview is re-requested whenever the quotation changes (e.g. after an edit).
const previewSrc = () => `${props.urls.preview}?v=${encodeURIComponent(props.quotation.updated_at)}`;

// --- E-mail --------------------------------------------------------------------------------------
const emailOpen = ref(false);
const emailForm = useForm({ message: '' });

function sendEmail(): void {
    emailForm.post(route('admin.quotations.email', props.quotation.id), {
        preserveScroll: true,
        onSuccess: () => {
            emailOpen.value = false;
            emailForm.reset();
        },
    });
}

// --- Status actions ------------------------------------------------------------------------------
const busy = ref(false);
const done = { preserveScroll: true, onStart: () => (busy.value = true), onFinish: () => (busy.value = false) };

async function markSent(): Promise<void> {
    const ok = await confirm({
        title: `Mark ${props.quotation.reference} as sent?`,
        message: `Use this when you delivered the quotation yourself (print, WhatsApp, your own e-mail). It can no longer be edited afterwards${props.lead ? ', and the lead moves to "Quotation sent"' : ''}.`,
        confirmLabel: 'Mark as sent',
    });
    if (ok) router.post(route('admin.quotations.sent', props.quotation.id), {}, done);
}

async function revise(): Promise<void> {
    const ok = await confirm({
        title: `Revise ${props.quotation.reference}?`,
        message: `A new draft (version ${Math.max(...props.versions.map((v) => v.version)) + 1}) is created with the same content for you to change. This version is kept exactly as it is and marked as revised.`,
        confirmLabel: 'Create revision',
    });
    if (ok) router.post(route('admin.quotations.revise', props.quotation.id), {}, done);
}

function setStatus(status: 'accepted' | 'expired'): void {
    router.patch(route('admin.quotations.status', props.quotation.id), { status }, done);
}

async function destroy(): Promise<void> {
    const ok = await confirm({
        title: `Delete draft ${props.quotation.reference}?`,
        message: props.quotation.version > 1 ? 'The draft revision is removed and the previous version becomes active again.' : 'The draft is removed. Its number is not reused.',
        confirmLabel: 'Delete draft',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.quotations.destroy', props.quotation.id));
}

const travellers = `${props.quotation.adults} ${props.quotation.adults === 1 ? 'adult' : 'adults'}${props.quotation.children ? `, ${props.quotation.children} ${props.quotation.children === 1 ? 'child' : 'children'}` : ''}`;
</script>

<template>
    <AdminLayout :title="`Quotation ${quotation.reference}`" :breadcrumbs="[{ label: 'Quotations', href: route('admin.quotations.index') }, { label: quotation.reference }]">
        <PageHeader :title="quotation.reference" eyebrow="Quotation">
            <template #badge><StatusBadge :status="quotation.status" /></template>
            <template #description>
                For <span class="font-medium text-body">{{ quotation.customer_name }}</span> · {{ agency.name }}<span v-if="agency.deleted"> (deleted website)</span>
                · Created {{ formatDate(quotation.created_at) }}<template v-if="quotation.created_by"> by {{ quotation.created_by }}</template>
            </template>
            <template #actions>
                <Button v-if="can.edit" variant="secondary" :href="route('admin.quotations.edit', quotation.id)"><Pencil class="size-4" /> Edit</Button>
                <Button variant="secondary" :href="urls.pdf" external download><Download class="size-4" /> Download PDF</Button>
                <Button v-if="can.mark_sent" variant="secondary" :disabled="busy" @click="markSent"><Send class="size-4" /> Mark as sent</Button>
                <Button v-if="can.revise" variant="secondary" :disabled="busy" @click="revise"><Copy class="size-4" /> Revise</Button>
                <Button v-if="can.email" variant="accent" @click="emailOpen = true"><Mail class="size-4" /> {{ quotation.status === 'draft' ? 'E-mail to customer' : 'E-mail again' }}</Button>
                <Dropdown v-if="can.accept || can.expire || can.delete">
                    <template #trigger>
                        <Button variant="secondary" icon aria-label="More actions"><Ellipsis class="size-4" /></Button>
                    </template>
                    <DropdownItem :icon="ExternalLink" :href="`${urls.pdf}?inline=1`" external>Open PDF in a new tab</DropdownItem>
                    <DropdownItem v-if="can.accept" :icon="CircleCheck" @select="setStatus('accepted')">Mark as accepted</DropdownItem>
                    <DropdownItem v-if="can.expire" :icon="Clock" @select="setStatus('expired')">Mark as expired</DropdownItem>
                    <template v-if="can.delete">
                        <DropdownItem separator />
                        <DropdownItem :icon="Trash2" tone="danger" @select="destroy">Delete draft</DropdownItem>
                    </template>
                </Dropdown>
            </template>
        </PageHeader>

        <!-- State banners -->
        <p v-if="quotation.status === 'revised'" class="mb-5 flex items-start gap-2.5 rounded-lg border border-line-strong bg-sunken px-4 py-3 text-[13px] text-body">
            <Lock class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
            <span>This version was replaced by a newer one and is kept for your records exactly as it was issued. See <strong class="font-semibold text-ink">Versions</strong> for the current one.</span>
        </p>
        <p v-else-if="quotation.is_overdue" class="mb-5 flex items-start gap-2.5 rounded-lg border border-warning/30 bg-warning-soft px-4 py-3 text-[13px] text-body">
            <TriangleAlert class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
            <span>The validity date ({{ formatDate(quotation.valid_until) }}) has passed. Mark the quotation as expired, or revise it with a new date.</span>
        </p>
        <p v-else-if="quotation.status === 'draft'" class="mb-5 flex items-start gap-2.5 rounded-lg border border-info/20 bg-info-soft px-4 py-3 text-[13px] text-body">
            <Info class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" />
            <span>Draft – not yet sent. Check the document below, then e-mail it to the customer or mark it as sent.</span>
        </p>

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
            <!-- Document -->
            <section class="min-w-0 rounded-xl bg-sunken p-3 ring-1 ring-line sm:p-6" aria-label="Quotation document preview">
                <DocumentFrame :src="previewSrc()" :title="`Preview of quotation ${quotation.reference}`" />
                <p class="mt-3 text-center text-xs text-muted">Preview of the PDF the customer receives. It is rendered from the details saved with this quotation, so later changes to branding or package prices do not alter it.</p>
            </section>

            <!-- Facts -->
            <div class="min-w-0 space-y-6">
                <Card title="Summary" :padded="false">
                    <dl class="space-y-2.5 px-5 py-4 text-[13px]">
                        <div class="flex items-baseline justify-between gap-3"><dt class="text-body">Subtotal</dt><dd class="font-medium tabular-nums text-ink">{{ money(quotation.subtotal) }}</dd></div>
                        <div v-if="quotation.discount_amount > 0" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">Discount <span v-if="quotation.discount_type === 'percent'" class="text-muted">({{ quotation.discount_value }}%)</span></dt>
                            <dd class="font-medium tabular-nums text-success">− {{ money(quotation.discount_amount) }}</dd>
                        </div>
                        <div v-if="quotation.tax_rate > 0" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">Taxes <span class="text-muted">({{ quotation.tax_rate }}%)</span></dt>
                            <dd class="font-medium tabular-nums text-ink">{{ money(quotation.tax_amount) }}</dd>
                        </div>
                    </dl>
                    <div class="flex items-baseline justify-between gap-3 border-t border-line bg-canvas/60 px-5 py-4">
                        <span class="text-[13px] font-semibold text-ink">Total</span>
                        <span class="text-xl font-semibold tabular-nums tracking-tight text-ink">{{ money(quotation.total) }}</span>
                    </div>
                </Card>

                <Card title="Details">
                    <dl class="space-y-3 text-[13px]">
                        <div>
                            <dt class="text-xs text-muted">Customer</dt>
                            <dd class="font-medium text-ink">{{ quotation.customer_name }}</dd>
                            <dd v-if="quotation.customer_email"><a :href="`mailto:${quotation.customer_email}`" class="text-body underline-offset-2 hover:underline">{{ quotation.customer_email }}</a></dd>
                            <dd v-else class="text-warning">No e-mail address</dd>
                            <dd v-if="quotation.customer_phone" class="text-body">{{ quotation.customer_phone }}</dd>
                        </div>
                        <div v-if="lead">
                            <dt class="text-xs text-muted">Lead</dt>
                            <dd class="flex flex-wrap items-center gap-2">
                                <Link v-if="lead.can_view && hasRoute('admin.leads.show')" :href="route('admin.leads.show', lead.id)" class="inline-flex items-center gap-1.5 font-medium text-ink underline-offset-2 hover:underline"><UserRound class="size-3.5" aria-hidden="true" /> {{ lead.name }}</Link>
                                <span v-else class="font-medium text-ink">{{ lead.name }}</span>
                                <StatusBadge :status="lead.status" size="sm" />
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Trip</dt>
                            <dd class="font-medium text-ink">{{ quotation.package_title ?? quotation.destination ?? 'Custom trip' }}</dd>
                            <dd v-if="quotation.package_title && quotation.destination" class="text-body">{{ quotation.destination }}</dd>
                            <dd class="text-body">
                                <template v-if="quotation.travel_start">{{ formatDate(quotation.travel_start) }}<template v-if="quotation.travel_end"> – {{ formatDate(quotation.travel_end) }}</template> · </template>{{ travellers }}
                            </dd>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><dt class="text-xs text-muted">Valid until</dt><dd class="font-medium" :class="quotation.is_overdue ? 'text-danger' : 'text-ink'">{{ formatDate(quotation.valid_until) }}</dd></div>
                            <div><dt class="text-xs text-muted">Sent</dt><dd class="font-medium text-ink">{{ quotation.sent_at ? formatDateTime(quotation.sent_at) : 'Not yet' }}</dd></div>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Issued as</dt>
                            <dd class="font-medium text-ink">{{ quotation.snapshot_agency ?? agency.name }}</dd>
                            <dd v-if="quotation.snapshot_agency && quotation.snapshot_agency !== agency.name" class="text-xs text-muted">The agency is now called {{ agency.name }}.</dd>
                        </div>
                    </dl>
                </Card>

                <Card title="Versions" :description="versions.length > 1 ? 'Every revision of this quotation.' : 'This quotation has not been revised.'" :padded="false">
                    <ul class="divide-y divide-line">
                        <li v-for="version in versions" :key="version.id">
                            <component :is="version.is_current ? 'div' : Link" :href="version.is_current ? undefined : route('admin.quotations.show', version.id)"
                                       class="flex items-center gap-3 px-5 py-3 transition" :class="version.is_current ? 'bg-canvas/60' : 'hover:bg-canvas/60'" :aria-current="version.is_current ? 'page' : undefined">
                                <span class="inline-grid size-8 shrink-0 place-items-center rounded-full text-[11px] font-semibold ring-1" :class="version.is_current ? 'bg-ink text-white ring-ink' : 'bg-surface text-body ring-line-strong'">v{{ version.version }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-mono text-[12.5px] font-semibold text-ink">{{ version.reference }}</span>
                                    <span class="block text-xs text-muted">{{ formatDate(version.created_at) }} · {{ quoteMoney(version.total, version.currency) }}</span>
                                </span>
                                <StatusBadge :status="version.status" size="sm" />
                            </component>
                        </li>
                    </ul>
                </Card>
            </div>
        </div>

        <!-- E-mail dialog -->
        <Modal v-model:open="emailOpen" title="E-mail quotation" :description="`${quotation.reference} is sent as a PDF attachment.`" size="md">
            <div v-if="!quotation.customer_email" class="flex items-start gap-2.5 rounded-lg border border-warning/30 bg-warning-soft px-4 py-3 text-[13px] text-body" role="alert">
                <TriangleAlert class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
                <span>This quotation has no customer e-mail address.
                    <template v-if="can.edit">Add one to the quotation first.</template>
                    <template v-else>Revise the quotation to add one, or download the PDF and send it yourself.</template>
                </span>
            </div>
            <form v-else id="email-quotation" class="space-y-5" @submit.prevent="sendEmail">
                <dl class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-4 gap-y-2 rounded-lg bg-canvas px-4 py-3 text-[13px] ring-1 ring-line">
                    <dt class="text-muted">To</dt><dd class="truncate font-medium text-ink">{{ quotation.customer_name }} &lt;{{ quotation.customer_email }}&gt;</dd>
                    <dt class="text-muted">From</dt><dd class="truncate text-body">{{ quotation.snapshot_agency ?? agency.name }} <span class="text-muted">(replies go to the agency's e-mail address when it has one)</span></dd>
                    <dt class="text-muted">Attachment</dt><dd class="truncate text-body">Quotation {{ quotation.reference }} (PDF)</dd>
                </dl>
                <Field label="Personal message" optional :error="emailForm.errors.message" hint="Replaces the standard introduction. Leave empty to use the default text." v-slot="f">
                    <Textarea v-model="emailForm.message" v-bind="f" :rows="5" maxlength="3000" placeholder="Dear …, as discussed, please find your quotation attached." />
                </Field>
                <p v-if="(emailForm.errors as Record<string, string>).customer_email" class="text-xs font-medium text-danger" role="alert">{{ (emailForm.errors as Record<string, string>).customer_email }}</p>
                <p v-if="quotation.status === 'draft'" class="text-xs text-muted">Sending marks the quotation as sent – it can no longer be edited, only revised{{ lead ? ', and the lead moves to "Quotation sent"' : '' }}.</p>
            </form>

            <template #footer>
                <Button variant="secondary" @click="emailOpen = false">Cancel</Button>
                <Button v-if="!quotation.customer_email && can.edit" variant="primary" :href="route('admin.quotations.edit', quotation.id)"><Pencil class="size-4" /> Edit quotation</Button>
                <Button v-else-if="quotation.customer_email" type="submit" form="email-quotation" variant="accent" :loading="emailForm.processing"><Send class="size-4" /> Send e-mail</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
