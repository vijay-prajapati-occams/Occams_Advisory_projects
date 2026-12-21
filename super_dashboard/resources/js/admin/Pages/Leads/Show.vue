<script setup lang="ts">
/**
 * Lead detail: contact + travel details, pipeline status, assignment, internal notes,
 * every inquiry and quotation of the lead, and the full history timeline.
 */
import { Link, router, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, CalendarDays, Check, FilePlus2, FileText, Globe, Mail, MapPin, MessageCircle, Package, Phone, StickyNote, Trash2, Users, Wallet } from '@lucide/vue';
import { computed, ref } from 'vue';
import ActivityTimeline, { type Activity } from '@/Components/sales/ActivityTimeline.vue';
import { quoteMoney } from '@/Components/sales/quotationMath';
import Avatar from '@/Components/ui/Avatar.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import Field from '@/Components/ui/Field.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDate, formatDateTime, timeAgo } from '@/lib/utils';
import type { Option } from '@/types';

interface Lead {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
    whatsapp: string | null;
    whatsapp_link: string | null;
    status: string;
    source: string;
    assignee: { id: number; name: string } | null;
    package: { id: number; title: string } | null;
    destination: string | null;
    travel_date: string | null;
    adults: number | null;
    children: number | null;
    budget: string | null;
    created_at: string;
    last_activity_at: string | null;
}

interface Note { id: number; body: string; author: string; created_at: string; can_delete: boolean }
interface LeadInquiry {
    id: number; type: string; package_title: string | null; message: string | null; travel_date: string | null;
    adults: number | null; children: number | null; budget: string | null; is_read: boolean; created_at: string;
}
interface LeadQuotation {
    id: number; reference: string; status: string; package_title: string | null; total: number; currency: string; valid_until: string | null; created_at: string;
}

const props = defineProps<{
    lead: Lead;
    agency: { id: number; name: string; deleted: boolean };
    statuses: Option<string>[];
    assignees: Option<number>[];
    notes: Note[];
    activities: Activity[];
    inquiries: LeadInquiry[];
    quotations: LeadQuotation[];
    can: { manage: boolean; quote: boolean };
}>();

const confirm = useConfirm();

// --- Status + assignment -------------------------------------------------------------------------
const savingStatus = ref<string | null>(null);

function setStatus(status: string): void {
    if (status === props.lead.status || savingStatus.value) return;
    savingStatus.value = status;
    router.patch(route('admin.leads.status', props.lead.id), { status }, { preserveScroll: true, onFinish: () => (savingStatus.value = null) });
}

const assignForm = useForm<{ assigned_to: number | null }>({ assigned_to: props.lead.assignee?.id ?? null });

// The current assignee stays selectable even if they have since lost access.
const assigneeOptions = computed(() => {
    const current = props.lead.assignee;
    return current && !props.assignees.some((user) => user.value === current.id)
        ? [{ value: current.id, label: `${current.name} (no longer eligible)` }, ...props.assignees]
        : props.assignees;
});

function assign(value: string | number | null | undefined): void {
    assignForm.assigned_to = value === null || value === undefined || value === '' ? null : Number(value);
    assignForm.patch(route('admin.leads.assign', props.lead.id), {
        preserveScroll: true,
        onError: () => (assignForm.assigned_to = props.lead.assignee?.id ?? null),
    });
}

// --- Notes ---------------------------------------------------------------------------------------
const noteForm = useForm({ body: '' });

function addNote(): void {
    noteForm.post(route('admin.leads.notes.store', props.lead.id), { preserveScroll: true, onSuccess: () => noteForm.reset() });
}

async function deleteNote(note: Note): Promise<void> {
    const ok = await confirm({ title: 'Delete this note?', message: 'The note is removed for everyone. This cannot be undone.', confirmLabel: 'Delete note', tone: 'danger' });
    if (ok) router.delete(route('admin.leads.notes.destroy', { lead: props.lead.id, note: note.id }), { preserveScroll: true });
}

// --- Display helpers -----------------------------------------------------------------------------
const tel = (value: string): string => `tel:${value.replace(/[^0-9+]/g, '')}`;

const travellers = computed(() => {
    const parts = [];
    if (props.lead.adults) parts.push(`${props.lead.adults} ${props.lead.adults === 1 ? 'adult' : 'adults'}`);
    if (props.lead.children) parts.push(`${props.lead.children} ${props.lead.children === 1 ? 'child' : 'children'}`);
    return parts.join(', ') || null;
});

const createQuotationUrl = computed(() => (props.can.quote && hasRoute('admin.quotations.create') ? route('admin.quotations.create', { lead: props.lead.id }) : null));
const canOpenQuotations = computed(() => props.can.quote && hasRoute('admin.quotations.show'));
</script>

<template>
    <AdminLayout :title="lead.name" :breadcrumbs="[{ label: 'Lead Management', href: route('admin.leads.index') }, { label: lead.name }]">
        <PageHeader :title="lead.name">
            <template #badge><StatusBadge :status="lead.status" /></template>
            <template #description>
                <span class="font-medium text-body">{{ agency.name }}</span><span v-if="agency.deleted"> (deleted website)</span>
                · Lead since {{ formatDate(lead.created_at) }} · Source: {{ lead.source }}
            </template>
            <template #actions>
                <Button v-if="lead.email" variant="secondary" :href="`mailto:${lead.email}`" external><Mail class="size-4" /> E-mail</Button>
                <Button v-if="lead.phone" variant="secondary" :href="tel(lead.phone)" external><Phone class="size-4" /> Call</Button>
                <Button v-if="lead.whatsapp_link" variant="secondary" :href="lead.whatsapp_link" external target="_blank" rel="noopener noreferrer"><MessageCircle class="size-4" /> WhatsApp</Button>
                <Button v-if="createQuotationUrl" variant="accent" :href="createQuotationUrl"><FilePlus2 class="size-4" /> Create quotation</Button>
            </template>
        </PageHeader>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Main column -->
            <div class="min-w-0 space-y-6 lg:col-span-2">
                <!-- Notes -->
                <Card title="Internal notes" description="Visible to the dashboard team only – never to the customer.">
                    <form v-if="can.manage" class="mb-5" @submit.prevent="addNote">
                        <Field label="Add a note" :error="noteForm.errors.body" v-slot="f">
                            <Textarea v-model="noteForm.body" v-bind="f" :rows="3" placeholder="Called the customer, prefers a sea-view room…" maxlength="5000" @keydown.meta.enter="addNote" @keydown.ctrl.enter="addNote" />
                        </Field>
                        <div class="mt-3 flex justify-end">
                            <Button type="submit" variant="primary" size="sm" :loading="noteForm.processing" :disabled="!noteForm.body.trim()"><StickyNote class="size-3.5" /> Add note</Button>
                        </div>
                    </form>

                    <ul v-if="notes.length" class="space-y-4">
                        <li v-for="note in notes" :key="note.id" class="flex gap-3">
                            <Avatar :name="note.author" />
                            <div class="min-w-0 flex-1 rounded-lg border border-line bg-canvas/50 px-4 py-3">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="text-[13px]">
                                        <span class="font-semibold text-ink">{{ note.author }}</span>
                                        <time class="ml-2 text-xs text-muted" :datetime="note.created_at" :title="formatDateTime(note.created_at)">{{ timeAgo(note.created_at) }}</time>
                                    </p>
                                    <button v-if="note.can_delete" type="button" class="-mr-1.5 -mt-1 inline-grid size-7 shrink-0 place-items-center rounded-md text-muted transition hover:bg-danger-soft hover:text-danger" aria-label="Delete your note" @click="deleteNote(note)">
                                        <Trash2 class="size-3.5" />
                                    </button>
                                </div>
                                <p class="mt-1.5 whitespace-pre-line break-words text-[13.5px] leading-relaxed text-body">{{ note.body }}</p>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="rounded-md border border-dashed border-line-strong px-4 py-6 text-center text-[13px] text-muted">No notes yet.</p>
                </Card>

                <!-- Inquiries -->
                <Card :title="`Inquiries (${inquiries.length})`" description="Everything this person sent through the website.">
                    <ul v-if="inquiries.length" class="divide-y divide-line">
                        <li v-for="inquiry in inquiries" :key="inquiry.id" class="py-4 first:pt-0 last:pb-0">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                <StatusBadge :status="inquiry.type" size="sm" />
                                <span v-if="inquiry.package_title" class="inline-flex min-w-0 items-center gap-1.5 text-[13px] font-medium text-ink"><Package class="size-3.5 shrink-0 text-faint" aria-hidden="true" /><span class="truncate">{{ inquiry.package_title }}</span></span>
                                <time class="ml-auto whitespace-nowrap text-xs text-muted" :datetime="inquiry.created_at">{{ formatDateTime(inquiry.created_at) }}</time>
                            </div>
                            <p v-if="inquiry.message" class="mt-2 whitespace-pre-line break-words text-[13.5px] leading-relaxed text-body">{{ inquiry.message }}</p>
                            <p v-else class="mt-2 text-[13px] text-muted">No message.</p>
                            <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
                                <span v-if="inquiry.travel_date">Travel date: {{ formatDate(inquiry.travel_date) }}</span>
                                <span v-if="inquiry.adults">{{ inquiry.adults }} adults<template v-if="inquiry.children">, {{ inquiry.children }} children</template></span>
                                <span v-if="inquiry.budget">Budget: {{ inquiry.budget }}</span>
                                <Link v-if="hasRoute('admin.inquiries.show')" :href="route('admin.inquiries.show', inquiry.id)" class="inline-flex items-center gap-1 font-medium text-ink underline-offset-2 hover:underline">Open in Inquiries <ArrowUpRight class="size-3" /></Link>
                            </p>
                        </li>
                    </ul>
                    <p v-else class="text-[13px] text-muted">This lead has no website inquiries.</p>
                </Card>

                <!-- Quotations -->
                <Card :title="`Quotations (${quotations.length})`" :padded="false">
                    <template v-if="createQuotationUrl" #actions>
                        <Button variant="secondary" size="sm" :href="createQuotationUrl"><FilePlus2 class="size-3.5" /> Create quotation</Button>
                    </template>
                    <ul v-if="quotations.length" class="divide-y divide-line">
                        <li v-for="quotation in quotations" :key="quotation.id" class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-3.5">
                            <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg bg-canvas text-muted ring-1 ring-line"><FileText class="size-4" aria-hidden="true" /></span>
                            <div class="min-w-0 flex-1">
                                <component :is="canOpenQuotations ? Link : 'span'" :href="canOpenQuotations ? route('admin.quotations.show', quotation.id) : undefined"
                                           class="font-mono text-[13px] font-semibold text-ink" :class="canOpenQuotations && 'underline-offset-2 hover:underline'">{{ quotation.reference }}</component>
                                <p class="truncate text-xs text-muted">{{ quotation.package_title ?? 'Custom trip' }} · Created {{ formatDate(quotation.created_at) }}</p>
                            </div>
                            <StatusBadge :status="quotation.status" size="sm" />
                            <div class="text-right">
                                <p class="text-[13.5px] font-semibold tabular-nums text-ink">{{ quoteMoney(quotation.total, quotation.currency) }}</p>
                                <p class="text-xs text-muted">{{ quotation.valid_until ? `Valid until ${formatDate(quotation.valid_until)}` : 'No validity date' }}</p>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="px-5 py-6 text-[13px] text-muted">
                        {{ can.quote ? 'No quotations yet. Create one – the customer and trip details are filled in from this lead.' : 'No quotations have been created for this lead yet.' }}
                    </p>
                </Card>

                <!-- History -->
                <Card title="History" description="Every change to this lead, newest first.">
                    <ActivityTimeline v-if="activities.length" :activities="activities" />
                    <p v-else class="text-[13px] text-muted">No activity has been recorded yet.</p>
                </Card>
            </div>

            <!-- Side column -->
            <div class="min-w-0 space-y-6">
                <Card title="Pipeline">
                    <p id="lead-status-label" class="label">Status</p>
                    <div v-if="can.manage" class="grid grid-cols-2 gap-1.5 lg:grid-cols-1 xl:grid-cols-2" role="radiogroup" aria-labelledby="lead-status-label">
                        <button v-for="status in statuses" :key="status.value" type="button" role="radio" :aria-checked="lead.status === status.value" :disabled="savingStatus !== null"
                                class="flex items-center justify-between gap-2 rounded-md border px-3 py-2 text-left text-[13px] font-medium transition disabled:opacity-60"
                                :class="lead.status === status.value ? 'border-ink bg-ink text-white' : 'border-line-strong bg-surface text-body hover:border-faint hover:bg-canvas'"
                                @click="setStatus(status.value)">
                            <span class="truncate">{{ status.label }}</span>
                            <Check v-if="lead.status === status.value" class="size-3.5 shrink-0" aria-hidden="true" />
                        </button>
                    </div>
                    <StatusBadge v-else :status="lead.status" />

                    <div class="mt-5">
                        <Field v-if="can.manage" label="Assigned to" :error="assignForm.errors.assigned_to" v-slot="f">
                            <Select :model-value="assignForm.assigned_to" v-bind="f" :options="assigneeOptions" placeholder="Unassigned" :disabled="assignForm.processing" @update:model-value="assign" />
                        </Field>
                        <template v-else>
                            <p class="label">Assigned to</p>
                            <p v-if="lead.assignee" class="flex items-center gap-2 text-[13px] font-medium text-ink"><Avatar :name="lead.assignee.name" size="sm" /> {{ lead.assignee.name }}</p>
                            <p v-else class="text-[13px] text-muted">Unassigned</p>
                        </template>
                        <p v-if="can.manage" class="hint">Only active admins with access to {{ agency.name }} and permission to manage leads are listed.</p>
                    </div>
                </Card>

                <Card title="Contact">
                    <dl class="space-y-3.5 text-[13px]">
                        <div class="flex items-start gap-3">
                            <Mail class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0 flex-1">
                                <dt class="text-xs text-muted">E-mail</dt>
                                <dd v-if="lead.email" class="flex items-center gap-1"><a :href="`mailto:${lead.email}`" class="truncate font-medium text-ink underline-offset-2 hover:underline">{{ lead.email }}</a><CopyButton :text="lead.email" label="Copy e-mail"><span class="sr-only">Copy e-mail</span></CopyButton></dd>
                                <dd v-else class="text-muted">Not provided</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Phone class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0 flex-1">
                                <dt class="text-xs text-muted">Phone</dt>
                                <dd v-if="lead.phone" class="flex items-center gap-1"><a :href="tel(lead.phone)" class="truncate font-medium text-ink underline-offset-2 hover:underline">{{ lead.phone }}</a><CopyButton :text="lead.phone" label="Copy phone number"><span class="sr-only">Copy phone number</span></CopyButton></dd>
                                <dd v-else class="text-muted">Not provided</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <MessageCircle class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0 flex-1">
                                <dt class="text-xs text-muted">WhatsApp</dt>
                                <dd v-if="lead.whatsapp && lead.whatsapp_link"><a :href="lead.whatsapp_link" target="_blank" rel="noopener noreferrer" class="font-medium text-ink underline-offset-2 hover:underline">{{ lead.whatsapp }}</a></dd>
                                <dd v-else-if="lead.whatsapp_link"><a :href="lead.whatsapp_link" target="_blank" rel="noopener noreferrer" class="font-medium text-ink underline-offset-2 hover:underline">Try the phone number on WhatsApp</a></dd>
                                <dd v-else class="text-muted">Not provided</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Globe class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0 flex-1">
                                <dt class="text-xs text-muted">Agency website</dt>
                                <dd class="font-medium text-ink">
                                    <Link v-if="!agency.deleted && hasRoute('admin.agencies.show')" :href="route('admin.agencies.show', agency.id)" class="underline-offset-2 hover:underline">{{ agency.name }}</Link>
                                    <template v-else>{{ agency.name }}</template>
                                </dd>
                            </div>
                        </div>
                    </dl>
                </Card>

                <Card title="Travel details">
                    <dl class="space-y-3.5 text-[13px]">
                        <div class="flex items-start gap-3">
                            <Package class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0"><dt class="text-xs text-muted">Package</dt><dd class="font-medium text-ink">{{ lead.package?.title ?? 'No specific package' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <MapPin class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Destination</dt><dd class="font-medium text-ink">{{ lead.destination ?? '—' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <CalendarDays class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Travel date</dt><dd class="font-medium text-ink">{{ formatDate(lead.travel_date) }}</dd></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Users class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Travellers</dt><dd class="font-medium text-ink">{{ travellers ?? '—' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Wallet class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Budget</dt><dd class="font-medium text-ink">{{ lead.budget ?? '—' }}</dd></div>
                        </div>
                    </dl>
                    <p class="mt-4 border-t border-line pt-3 text-xs text-muted">Last activity {{ timeAgo(lead.last_activity_at ?? lead.created_at) }}</p>
                </Card>
            </div>
        </div>
    </AdminLayout>
</template>
