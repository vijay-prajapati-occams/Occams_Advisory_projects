<script setup lang="ts">
/**
 * Master travel package editor (create + edit). One page, six tabs, one sticky save bar.
 * Everything is saved in a single transactional request; the server then refreshes every
 * agency website that sells the package.
 */
import { router, useForm } from '@inertiajs/vue3';
import {
    Archive, ArrowDown, ArrowLeft, ArrowUp, CircleAlert, Copy, Ellipsis, Globe, GripVertical, Plus, RefreshCw, Rocket, Trash2, Undo2,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import GalleryEditor, { type GalleryImage } from '@/Components/catalog/GalleryEditor.vue';
import ItineraryBuilder, { type ItineraryDay } from '@/Components/catalog/ItineraryBuilder.vue';
import PackagePicker, { type PackageOption } from '@/Components/catalog/PackagePicker.vue';
import SaveBar from '@/Components/catalog/SaveBar.vue';
import StringListEditor from '@/Components/catalog/StringListEditor.vue';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import Tabs from '@/Components/ui/Tabs.vue';
import TagInput from '@/Components/ui/TagInput.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDateTime, uniqueId } from '@/lib/utils';
import type { MediaSummary, Option } from '@/types';

type ServerImage = Omit<GalleryImage, never>;

interface PackageData {
    id: number;
    title: string;
    slug: string;
    destination_id: number;
    package_category_id: number | null;
    city: string | null;
    duration_days: number;
    duration_nights: number;
    short_description: string | null;
    description: string | null;
    highlights: string[];
    starting_price: number | null;
    currency: string;
    pricing_type: string;
    is_sample_pricing: boolean;
    is_featured: boolean;
    status: string;
    sort_order: number;
    cover_media_id: number | null;
    banner_media_id: number | null;
    cover: MediaSummary | null;
    banner: MediaSummary | null;
    video_url: string | null;
    gallery: ServerImage[];
    itinerary: Array<Omit<ItineraryDay, '_key'>>;
    inclusions: string[];
    exclusions: string[];
    accommodation: Array<{ name: string; category: string | null; location: string | null; nights: number | null; room_type: string | null }>;
    transfers: string | null;
    visa_info: string | null;
    travel_notes: string | null;
    cancellation_policy: string | null;
    terms: string | null;
    faqs: Array<{ question: string; answer: string }>;
    related: PackageOption[];
    seo_title: string | null;
    seo_description: string | null;
    websites: Array<{ id: number; name: string }>;
    view_count: number;
    updated_at: string | null;
    content_updated_at: string | null;
}

type Stay = { _key: string; name: string; category: string | null; location: string | null; nights: number | string | null; room_type: string | null };
type Faq = { _key: string; question: string; answer: string };

type FormState = {
    title: string;
    slug: string;
    destination_id: number | null;
    package_category_id: number | null;
    city: string | null;
    duration_days: number | string | null;
    duration_nights: number | string | null;
    short_description: string | null;
    description: string | null;
    highlights: string[];
    starting_price: number | string | null;
    currency: string;
    pricing_type: string;
    is_sample_pricing: boolean;
    is_featured: boolean;
    status: string;
    sort_order: number | string | null;
    cover_media_id: number | null;
    banner_media_id: number | null;
    video_url: string | null;
    gallery: GalleryImage[];
    itinerary: ItineraryDay[];
    inclusions: string[];
    exclusions: string[];
    accommodation: Stay[];
    transfers: string | null;
    visa_info: string | null;
    travel_notes: string | null;
    cancellation_policy: string | null;
    terms: string | null;
    faqs: Faq[];
    related: PackageOption[];
    seo_title: string | null;
    seo_description: string | null;
};

const props = defineProps<{
    pkg: PackageData | null;
    defaults: { destination_id: number | null; sort_order: number } | null;
    destinations: Option<number>[];
    categories: Option<number>[];
    statuses: Option<string>[];
    pricingTypes: Option<string>[];
    currencies: string[];
    videoHosts: string[];
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));
const isNew = computed(() => props.pkg === null);

function initial(): FormState {
    const p = props.pkg;

    return {
        title: p?.title ?? '',
        slug: p?.slug ?? '',
        destination_id: p?.destination_id ?? props.defaults?.destination_id ?? null,
        package_category_id: p?.package_category_id ?? null,
        city: p?.city ?? null,
        duration_days: p?.duration_days ?? 4,
        duration_nights: p?.duration_nights ?? 3,
        short_description: p?.short_description ?? null,
        description: p?.description ?? null,
        highlights: [...(p?.highlights ?? [])],
        starting_price: p?.starting_price ?? null,
        currency: p?.currency ?? 'USD',
        pricing_type: p?.pricing_type ?? 'per_person',
        is_sample_pricing: p?.is_sample_pricing ?? false,
        is_featured: p?.is_featured ?? false,
        status: p?.status ?? 'draft',
        sort_order: p?.sort_order ?? props.defaults?.sort_order ?? 0,
        cover_media_id: p?.cover_media_id ?? null,
        banner_media_id: p?.banner_media_id ?? null,
        video_url: p?.video_url ?? null,
        gallery: (p?.gallery ?? []).map((image) => ({ ...image })),
        itinerary: (p?.itinerary ?? []).map((day) => ({
            ...day,
            _key: uniqueId('day'),
            activities: [...day.activities],
            meals: [...day.meals],
            media: day.media.map((image) => ({ ...image })),
        })),
        inclusions: [...(p?.inclusions ?? [])],
        exclusions: [...(p?.exclusions ?? [])],
        accommodation: (p?.accommodation ?? []).map((stay) => ({ ...stay, _key: uniqueId('stay') })),
        transfers: p?.transfers ?? null,
        visa_info: p?.visa_info ?? null,
        travel_notes: p?.travel_notes ?? null,
        cancellation_policy: p?.cancellation_policy ?? null,
        terms: p?.terms ?? null,
        faqs: (p?.faqs ?? []).map((faq) => ({ ...faq, _key: uniqueId('faq') })),
        related: [...(p?.related ?? [])],
        seo_title: p?.seo_title ?? null,
        seo_description: p?.seo_description ?? null,
    };
}

const form = useForm<FormState>(initial());

// Client-only helpers (drag keys, asset previews) never leave the browser.
form.transform((data) => {
    const stripImage = ({ asset: _asset, ...image }: GalleryImage) => image;
    const { related, ...rest } = data;

    return {
        ...rest,
        gallery: data.gallery.map(stripImage),
        itinerary: data.itinerary.map(({ _key, media, ...day }) => ({ ...day, media: media.map(stripImage) })),
        accommodation: data.accommodation.map(({ _key, ...stay }) => stay),
        faqs: data.faqs.map(({ _key, ...faq }) => faq),
        related_ids: related.map((item) => item.id),
    };
});

const errors = computed(() => form.errors as unknown as Record<string, string | undefined>);

/* ------------------------------------------------------------------ tabs */

const TABS = [
    { value: 'basics', label: 'Basics', fields: ['title', 'slug', 'destination_id', 'package_category_id', 'city', 'duration_days', 'duration_nights', 'short_description', 'description', 'highlights', 'starting_price', 'currency', 'pricing_type', 'is_sample_pricing', 'is_featured', 'status', 'sort_order'] },
    { value: 'media', label: 'Images & video', fields: ['cover_media_id', 'banner_media_id', 'gallery', 'video_url'] },
    { value: 'itinerary', label: 'Itinerary', fields: ['itinerary'] },
    { value: 'details', label: 'Inclusions & stays', fields: ['inclusions', 'exclusions', 'accommodation', 'transfers'] },
    { value: 'policies', label: 'Policies & FAQs', fields: ['visa_info', 'travel_notes', 'cancellation_policy', 'terms', 'faqs'] },
    { value: 'seo', label: 'SEO & related', fields: ['seo_title', 'seo_description', 'related_ids'] },
] as const;

type TabKey = (typeof TABS)[number]['value'];

const hashTab = typeof window !== 'undefined' ? window.location.hash.replace('#', '') : '';
const tab = ref<TabKey>(TABS.some((item) => item.value === hashTab) ? (hashTab as TabKey) : 'basics');

watch(tab, (value) => window.history.replaceState(window.history.state, '', `#${value}`));

const errorsByTab = computed(() => {
    const counts = {} as Record<TabKey, number>;
    const keys = Object.keys(form.errors);
    TABS.forEach((item) => {
        counts[item.value] = keys.filter((key) => (item.fields as readonly string[]).includes(key.split('.')[0])).length;
    });
    return counts;
});
const errorCount = computed(() => Object.keys(form.errors).length);

const tabItems = computed(() =>
    TABS.map((item) => ({
        value: item.value,
        label: item.label,
        count: item.value === 'itinerary' ? form.itinerary.length : item.value === 'media' ? form.gallery.length : undefined,
    })),
);

/* ------------------------------------------------------------------ slug */

const slugify = (value: string): string =>
    value.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 200);

// New packages: the slug follows the title until the slug is edited by hand.
const slugTouched = ref(!isNew.value);

watch(() => form.title, (title) => {
    if (!slugTouched.value) form.slug = slugify(title);
});

function regenerateSlug(): void {
    form.slug = slugify(form.title);
    slugTouched.value = true;
}

/* ------------------------------------------------------------------ repeaters */

function addStay(): void {
    form.accommodation = [...form.accommodation, { _key: uniqueId('stay'), name: '', category: null, location: null, nights: null, room_type: null }];
}

function addFaq(): void {
    form.faqs = [...form.faqs, { _key: uniqueId('faq'), question: '', answer: '' }];
}

/* ------------------------------------------------------------------ save */

const itineraryBuilder = ref<InstanceType<typeof ItineraryBuilder>>();

/** After a successful save the server's normalised data (new ids, cleaned text, final slug) becomes the baseline. */
function syncFromServer(): void {
    const previous = form.itinerary.map((day) => day._key);
    const fresh = initial();
    // Keep drag keys stable so expanded days stay expanded.
    fresh.itinerary.forEach((day, index) => (day._key = previous[index] ?? day._key));

    form.defaults(fresh);
    form.reset();
    slugTouched.value = true;
}

function save(): void {
    if (!canManage.value || form.processing) return;

    const options = {
        preserveScroll: true,
        onSuccess: () => syncFromServer(),
        onError: () => {
            const first = TABS.find((item) => errorsByTab.value[item.value] > 0);
            if (first && errorsByTab.value[tab.value] === 0) tab.value = first.value;
            itineraryBuilder.value?.revealErrors();
        },
    };

    if (props.pkg) form.put(route('admin.packages.update', props.pkg.id), options);
    else form.post(route('admin.packages.store'), options);
}

/* ------------------------------------------------------------------ unsaved-changes awareness */

let leaving = false;

function onBeforeUnload(event: BeforeUnloadEvent): void {
    if (form.isDirty && !leaving) event.preventDefault();
}

function onKeydown(event: KeyboardEvent): void {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 's') {
        event.preventDefault();
        save();
    }
}

let removeNavigationGuard: (() => void) | undefined;

onMounted(() => {
    window.addEventListener('beforeunload', onBeforeUnload);
    window.addEventListener('keydown', onKeydown);

    removeNavigationGuard = router.on('before', (event) => {
        if (!form.isDirty || form.processing || leaving) return;
        if (!window.confirm('This package has unsaved changes. Leave without saving?')) {
            event.preventDefault();
            return;
        }
        leaving = true;
    });
});

onBeforeUnmount(() => {
    window.removeEventListener('beforeunload', onBeforeUnload);
    window.removeEventListener('keydown', onKeydown);
    removeNavigationGuard?.();
});

/* ------------------------------------------------------------------ record actions */

function setStatus(status: string): void {
    if (!props.pkg) return;
    router.patch(route('admin.packages.status', props.pkg.id), { status }, { preserveScroll: true, onSuccess: () => syncFromServer() });
}

async function archive(): Promise<void> {
    if (!props.pkg) return;
    const sites = props.pkg.websites.length;
    const ok = await confirm({
        title: `Archive “${props.pkg.title}”?`,
        message: sites
            ? `It will disappear from ${sites} agency ${sites === 1 ? 'website' : 'websites'} immediately. Assignments and overrides are kept, so restoring the package brings it back everywhere.`
            : 'Archived packages are hidden from the catalogue list and cannot be assigned to websites. You can restore it at any time.',
        confirmLabel: 'Archive package',
        tone: 'danger',
    });
    if (ok) setStatus('archived');
}

function duplicate(): void {
    if (props.pkg) router.post(route('admin.packages.duplicate', props.pkg.id));
}

async function destroy(): Promise<void> {
    if (!props.pkg) return;
    const ok = await confirm({
        title: `Delete “${props.pkg.title}”?`,
        message: 'The package, its itinerary and gallery are removed from the master catalogue. This cannot be undone from the dashboard.',
        confirmLabel: 'Delete package',
        tone: 'danger',
    });
    if (ok) {
        leaving = true;
        router.delete(route('admin.packages.destroy', props.pkg.id), { onFinish: () => (leaving = false) });
    }
}

/* ------------------------------------------------------------------ derived */

const currencyOptions = computed(() => props.currencies.map((code) => ({ value: code, label: code })));
const destinationName = computed(() => props.destinations.find((option) => option.value === form.destination_id)?.label ?? null);
const seoTitlePreview = computed(() => form.seo_title || form.title || 'Package title');
const seoDescriptionPreview = computed(() => form.seo_description || form.short_description || 'The short description is used when no SEO description is set.');
const length = (value: string | null): number => (value ?? '').length;
</script>

<template>
    <AdminLayout :title="isNew ? 'New package' : pkg!.title"
                 :breadcrumbs="[{ label: 'Master Travel Packages', href: route('admin.packages.index') }, { label: isNew ? 'New package' : pkg!.title }]">
        <PageHeader :title="form.title || (isNew ? 'New package' : 'Untitled package')" :eyebrow="isNew ? 'Master catalogue · new package' : 'Master catalogue · package'">
            <template v-if="pkg" #badge>
                <StatusBadge :status="pkg.status" />
            </template>
            <template #description>
                <template v-if="pkg">
                    <span class="font-mono text-[12px]">/packages/{{ pkg.slug }}</span>
                    · last saved {{ formatDateTime(pkg.updated_at) }}
                </template>
                <template v-else>Create the package once here — every agency website you assign it to shares this single record.</template>
            </template>
            <template #actions>
                <Button variant="ghost" :href="route('admin.packages.index')"><ArrowLeft class="size-4" /> All packages</Button>
                <Dropdown v-if="pkg && canManage">
                    <template #trigger>
                        <Button variant="secondary" icon aria-label="More package actions"><Ellipsis class="size-4" /></Button>
                    </template>
                    <DropdownItem :icon="Copy" @select="duplicate">Duplicate as draft</DropdownItem>
                    <DropdownItem v-if="pkg.status !== 'published'" :icon="Rocket" @select="setStatus('published')">Publish</DropdownItem>
                    <DropdownItem v-if="pkg.status === 'published'" :icon="Undo2" @select="setStatus('draft')">Unpublish (draft)</DropdownItem>
                    <DropdownItem v-if="pkg.status === 'archived'" :icon="Undo2" @select="setStatus('draft')">Restore to draft</DropdownItem>
                    <DropdownItem v-else :icon="Archive" @select="archive">Archive</DropdownItem>
                    <DropdownItem separator />
                    <DropdownItem :icon="Trash2" tone="danger" :disabled="pkg.websites.length > 0" @select="destroy">
                        {{ pkg.websites.length ? 'Delete (in use)' : 'Delete' }}
                    </DropdownItem>
                </Dropdown>
            </template>
        </PageHeader>

        <!-- Shared-record notice -->
        <div v-if="pkg" class="mb-5 flex flex-wrap items-start gap-3 rounded-lg border px-4 py-3" :class="pkg.websites.length ? 'border-info/25 bg-info-soft' : 'border-line bg-surface'">
            <Globe class="mt-0.5 size-4 shrink-0" :class="pkg.websites.length ? 'text-info' : 'text-muted'" aria-hidden="true" />
            <div class="min-w-0 flex-1 text-[13px] leading-relaxed">
                <template v-if="pkg.websites.length">
                    <p class="font-medium text-ink">Shared by {{ pkg.websites.length }} agency {{ pkg.websites.length === 1 ? 'website' : 'websites' }} — saving updates all of them at once.</p>
                    <p class="mt-0.5 text-body">
                        <template v-for="(site, index) in pkg.websites.slice(0, 6)" :key="site.id">
                            <a v-if="hasRoute('admin.agencies.packages.index')" :href="route('admin.agencies.packages.index', site.id)" class="font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">{{ site.name }}</a>
                            <span v-else class="font-medium text-ink">{{ site.name }}</span>
                            <span v-if="index < Math.min(pkg.websites.length, 6) - 1">, </span>
                        </template>
                        <span v-if="pkg.websites.length > 6"> and {{ pkg.websites.length - 6 }} more</span>.
                        Fields an agency has overridden (title, price, descriptions, cover, SEO) keep the agency's own value.
                    </p>
                </template>
                <p v-else class="text-body"><span class="font-medium text-ink">Not assigned to any website yet.</span> Publish it, then add it from an agency's Packages tab.</p>
            </div>
        </div>

        <!-- Validation summary -->
        <div v-if="errorCount" class="mb-5 rounded-lg border border-danger/30 bg-danger-soft px-4 py-3" role="alert">
            <p class="flex items-center gap-2 text-[13px] font-semibold text-danger"><CircleAlert class="size-4" aria-hidden="true" /> The package was not saved. Fix the highlighted fields:</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <template v-for="item in TABS" :key="item.value">
                    <button v-if="errorsByTab[item.value]" type="button" class="rounded-full bg-surface px-2.5 py-1 text-xs font-medium text-danger ring-1 ring-inset ring-danger/25 transition hover:ring-danger" @click="tab = item.value">
                        {{ item.label }} · {{ errorsByTab[item.value] }}
                    </button>
                </template>
            </div>
        </div>

        <Tabs v-model="tab" :tabs="tabItems" class="mb-5" />

        <form novalidate @submit.prevent="save">
            <!-- ============================================================ Basics -->
            <div v-show="tab === 'basics'" class="grid gap-5 xl:grid-cols-3">
                <Card class="xl:col-span-2" title="Package details" description="What travellers read first on every agency website.">
                    <div class="grid gap-x-4 gap-y-5 sm:grid-cols-2">
                        <Field class="sm:col-span-2" label="Title" :error="errors.title" required v-slot="f">
                            <Input v-model="form.title" maxlength="200" placeholder="e.g. Dubai City Lights & Desert Dunes" v-bind="f" />
                        </Field>

                        <Field class="sm:col-span-2" label="URL slug" :error="errors.slug" :hint="isNew ? 'Generated from the title. Edit it to choose your own.' : 'Changing the slug changes the package URL on every website.'">
                            <template #action>
                                <button v-if="form.title && form.slug !== slugify(form.title)" type="button" class="inline-flex items-center gap-1 text-xs font-medium text-muted transition hover:text-ink" @click="regenerateSlug">
                                    <RefreshCw class="size-3" aria-hidden="true" /> Use title
                                </button>
                            </template>
                            <template #default="f">
                                <Input v-model="form.slug" prefix="/packages/" maxlength="200" spellcheck="false" autocapitalize="off" class="font-mono text-[13px]" v-bind="f" @input="slugTouched = true" />
                            </template>
                        </Field>

                        <Field label="Destination" :error="errors.destination_id" required v-slot="f">
                            <Select v-model="form.destination_id" :options="destinations" placeholder="Choose a destination" v-bind="f" />
                        </Field>
                        <Field label="Category" :error="errors.package_category_id" optional v-slot="f">
                            <Select v-model="form.package_category_id" :options="categories" placeholder="No category" v-bind="f" />
                        </Field>

                        <Field label="City / base" :error="errors.city" optional hint="Shown next to the duration, e.g. “Dubai & Abu Dhabi”." v-slot="f">
                            <Input v-model="form.city" maxlength="120" v-bind="f" />
                        </Field>
                        <div class="grid grid-cols-2 gap-4">
                            <Field label="Days" :error="errors.duration_days" required v-slot="f">
                                <Input v-model="form.duration_days" type="number" min="1" max="365" inputmode="numeric" v-bind="f" />
                            </Field>
                            <Field label="Nights" :error="errors.duration_nights" required v-slot="f">
                                <Input v-model="form.duration_nights" type="number" min="0" max="365" inputmode="numeric" v-bind="f" />
                            </Field>
                        </div>

                        <Field class="sm:col-span-2" label="Short description" :error="errors.short_description" :hint="`Used on package cards and as the default SEO description. ${length(form.short_description)} / 500`" v-slot="f">
                            <Textarea v-model="form.short_description" :rows="2" maxlength="500" v-bind="f" />
                        </Field>
                        <Field class="sm:col-span-2" label="Full description" :error="errors.description" hint="Plain text. Leave an empty line between paragraphs." v-slot="f">
                            <Textarea v-model="form.description" :rows="9" maxlength="20000" v-bind="f" />
                        </Field>
                        <Field class="sm:col-span-2" label="Highlights" :error="errors.highlights" hint="Short selling points. Press Enter after each one (up to 20)." v-slot="f">
                            <TagInput v-model="form.highlights" :id="f.id" :max="20" placeholder="e.g. Sunset desert safari with dinner" />
                        </Field>
                    </div>
                </Card>

                <div class="space-y-5">
                    <Card title="Pricing" description="The “from” price shown on cards.">
                        <div class="space-y-5">
                            <div class="grid grid-cols-[1fr_6.5rem] gap-3">
                                <Field label="Starting price" :error="errors.starting_price" v-slot="f">
                                    <Input v-model="form.starting_price" type="number" min="0" step="0.01" inputmode="decimal" placeholder="On request" v-bind="f" />
                                </Field>
                                <Field label="Currency" :error="errors.currency" required v-slot="f">
                                    <Select v-model="form.currency" :options="currencyOptions" v-bind="f" />
                                </Field>
                            </div>
                            <Field label="Pricing type" :error="errors.pricing_type" required v-slot="f">
                                <Select v-model="form.pricing_type" :options="pricingTypes" v-bind="f" />
                            </Field>
                            <Switch v-model="form.is_sample_pricing" label="Sample pricing" description="Flags the price as indicative until an agency sets its own. Websites show a “sample price” note." />
                        </div>
                    </Card>

                    <Card title="Publishing">
                        <div class="space-y-5">
                            <Field label="Status" :error="errors.status" required hint="Only published packages appear on agency websites." v-slot="f">
                                <Select v-model="form.status" :options="statuses" v-bind="f" />
                            </Field>
                            <Switch v-model="form.is_featured" label="Featured package" description="Suggested first and pre-marked as featured when it is assigned to a website." />
                            <Field label="Display order" :error="errors.sort_order" hint="Lower numbers are listed first in the catalogue." v-slot="f">
                                <Input v-model="form.sort_order" type="number" min="0" inputmode="numeric" v-bind="f" />
                            </Field>
                        </div>
                    </Card>

                    <Card v-if="pkg" title="Activity" :padded="false">
                        <dl class="divide-y divide-line text-[13px]">
                            <div class="flex items-center justify-between gap-3 px-5 py-2.5"><dt class="text-muted">Agency websites</dt><dd class="font-medium tabular-nums text-ink">{{ pkg.websites.length }}</dd></div>
                            <div class="flex items-center justify-between gap-3 px-5 py-2.5"><dt class="text-muted">Page views</dt><dd class="font-medium tabular-nums text-ink">{{ pkg.view_count.toLocaleString('en') }}</dd></div>
                            <div class="flex items-center justify-between gap-3 px-5 py-2.5"><dt class="text-muted">Content updated</dt><dd class="text-right text-ink">{{ formatDateTime(pkg.content_updated_at) }}</dd></div>
                        </dl>
                    </Card>
                </div>
            </div>

            <!-- ============================================================ Images & video -->
            <div v-show="tab === 'media'" class="space-y-5">
                <Card title="Cover & banner" description="Images come from the shared media library so every agency website can show them.">
                    <div class="grid gap-5 md:grid-cols-2">
                        <Field label="Cover image" :error="errors.cover_media_id" hint="Used on package cards. Landscape, at least 1200 px wide.">
                            <ImageField v-model="form.cover_media_id" :preview="pkg?.cover" :agency-id="null" upload-folder="packages" />
                        </Field>
                        <Field label="Banner image" :error="errors.banner_media_id" hint="Wide hero at the top of the package page. Falls back to the cover.">
                            <ImageField v-model="form.banner_media_id" :preview="pkg?.banner" :agency-id="null" upload-folder="packages" aspect="wide" empty-label="Choose banner" />
                        </Field>
                    </div>
                </Card>

                <Card title="Gallery" description="Select several images at once, drag them into order, and give each a caption and alt text.">
                    <GalleryEditor v-model="form.gallery" :errors="errors" error-key="gallery" noun="gallery image" :disabled="!canManage" />
                    <p v-if="errors.gallery" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.gallery }}</p>
                </Card>

                <Card title="Video" description="Optional. Embedded on the package page.">
                    <Field label="Video URL" :error="errors.video_url" optional hint="YouTube or Vimeo links only — paste the address of the video page." v-slot="f">
                        <Input v-model="form.video_url" type="url" maxlength="500" placeholder="Link to a YouTube or Vimeo video" class="max-w-2xl" v-bind="f" />
                    </Field>
                </Card>
            </div>

            <!-- ============================================================ Itinerary -->
            <div v-show="tab === 'itinerary'">
                <Card title="Day-wise itinerary" description="Drag days by the handle or use the arrows to reorder — day numbers follow the new order.">
                    <ItineraryBuilder ref="itineraryBuilder" v-model="form.itinerary" :errors="errors" :duration-days="Number(form.duration_days) || null" :disabled="!canManage" />
                    <p v-if="errors.itinerary" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.itinerary }}</p>
                </Card>
            </div>

            <!-- ============================================================ Inclusions & stays -->
            <div v-show="tab === 'details'" class="space-y-5">
                <div class="grid gap-5 lg:grid-cols-2">
                    <Card title="Inclusions" description="What the price covers.">
                        <StringListEditor v-model="form.inclusions" noun="inclusion" placeholder="e.g. Daily breakfast" :errors="errors" error-key="inclusions" :disabled="!canManage">
                            <template #empty>No inclusions yet. Paste a list to add several lines at once.</template>
                        </StringListEditor>
                    </Card>
                    <Card title="Exclusions" description="What travellers pay for separately.">
                        <StringListEditor v-model="form.exclusions" noun="exclusion" placeholder="e.g. International flights" :errors="errors" error-key="exclusions" :disabled="!canManage">
                            <template #empty>No exclusions yet. Paste a list to add several lines at once.</template>
                        </StringListEditor>
                    </Card>
                </div>

                <Card title="Accommodation options" description="Hotels or stays used on this trip, in the order they are visited.">
                    <SortableList v-if="form.accommodation.length" v-model="form.accommodation" item-key="_key" class="space-y-3">
                        <template #default="{ item: stay, index, isFirst, isLast, moveUp, moveDown }">
                            <div class="flex gap-2 rounded-lg border border-line bg-surface p-3">
                                <button type="button" data-drag-handle class="mt-6 inline-grid size-7 shrink-0 cursor-grab place-items-center rounded text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder accommodation ${index + 1}`">
                                    <GripVertical class="size-4" />
                                </button>
                                <div class="grid min-w-0 flex-1 gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1.4fr_5.5rem_1.4fr]">
                                    <Field label="Name" :error="errors[`accommodation.${index}.name`]" required v-slot="f">
                                        <Input v-model="stay.name" maxlength="160" placeholder="Hotel or property" v-bind="f" />
                                    </Field>
                                    <Field label="Category" :error="errors[`accommodation.${index}.category`]" v-slot="f">
                                        <Input v-model="stay.category" maxlength="80" placeholder="4-star" v-bind="f" />
                                    </Field>
                                    <Field label="Location" :error="errors[`accommodation.${index}.location`]" v-slot="f">
                                        <Input v-model="stay.location" maxlength="160" placeholder="Area or city" v-bind="f" />
                                    </Field>
                                    <Field label="Nights" :error="errors[`accommodation.${index}.nights`]" v-slot="f">
                                        <Input v-model="stay.nights" type="number" min="0" max="365" inputmode="numeric" v-bind="f" />
                                    </Field>
                                    <Field label="Room type" :error="errors[`accommodation.${index}.room_type`]" v-slot="f">
                                        <Input v-model="stay.room_type" maxlength="120" placeholder="Deluxe room" v-bind="f" />
                                    </Field>
                                </div>
                                <div class="mt-6 flex shrink-0 flex-col items-center sm:flex-row sm:items-start">
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move accommodation ${index + 1} up`" @click="moveUp"><ArrowUp class="size-3.5" /></button>
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move accommodation ${index + 1} down`" @click="moveDown"><ArrowDown class="size-3.5" /></button>
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-danger-soft hover:text-danger" :aria-label="`Remove accommodation ${index + 1}`" @click="form.accommodation = form.accommodation.filter((_, i) => i !== index)"><Trash2 class="size-3.5" /></button>
                                </div>
                            </div>
                        </template>
                    </SortableList>
                    <p v-else class="rounded-md border border-dashed border-line-strong bg-canvas px-3 py-6 text-center text-[13px] text-muted">No accommodation listed. The “Where you will stay” block is hidden on the website.</p>
                    <Button v-if="canManage" class="mt-3" size="sm" variant="secondary" :disabled="form.accommodation.length >= 30" @click="addStay"><Plus class="size-3.5" /> Add accommodation</Button>
                </Card>

                <Card title="Transfers" description="How travellers get around: airport pick-ups, inter-city travel, vehicle type.">
                    <Field :error="errors.transfers" v-slot="f">
                        <Textarea v-model="form.transfers" :rows="4" maxlength="10000" aria-label="Transfers" v-bind="f" />
                    </Field>
                </Card>
            </div>

            <!-- ============================================================ Policies & FAQs -->
            <div v-show="tab === 'policies'" class="space-y-5">
                <Card title="Travel information & policies" description="Plain text. Each block appears as its own section on the package page; empty blocks are hidden.">
                    <div class="grid gap-5 lg:grid-cols-2">
                        <Field label="Visa information" :error="errors.visa_info" v-slot="f">
                            <Textarea v-model="form.visa_info" :rows="6" maxlength="10000" v-bind="f" />
                        </Field>
                        <Field label="Travel notes" :error="errors.travel_notes" v-slot="f">
                            <Textarea v-model="form.travel_notes" :rows="6" maxlength="10000" v-bind="f" />
                        </Field>
                        <Field label="Cancellation policy" :error="errors.cancellation_policy" v-slot="f">
                            <Textarea v-model="form.cancellation_policy" :rows="6" maxlength="10000" v-bind="f" />
                        </Field>
                        <Field label="Terms" :error="errors.terms" v-slot="f">
                            <Textarea v-model="form.terms" :rows="6" maxlength="10000" v-bind="f" />
                        </Field>
                    </div>
                </Card>

                <Card title="Frequently asked questions" description="Shown as an accordion and included in the page's structured data.">
                    <SortableList v-if="form.faqs.length" v-model="form.faqs" item-key="_key" class="space-y-3">
                        <template #default="{ item: faq, index, isFirst, isLast, moveUp, moveDown }">
                            <div class="flex gap-2 rounded-lg border border-line bg-surface p-3">
                                <button type="button" data-drag-handle class="mt-0.5 inline-grid size-7 shrink-0 cursor-grab place-items-center rounded text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder question ${index + 1}`">
                                    <GripVertical class="size-4" />
                                </button>
                                <div class="min-w-0 flex-1 space-y-2">
                                    <Field :error="errors[`faqs.${index}.question`]" v-slot="f">
                                        <Input v-model="faq.question" maxlength="300" placeholder="Question" :aria-label="`Question ${index + 1}`" class="font-medium" v-bind="f" />
                                    </Field>
                                    <Field :error="errors[`faqs.${index}.answer`]" v-slot="f">
                                        <Textarea v-model="faq.answer" :rows="2" maxlength="3000" placeholder="Answer" :aria-label="`Answer ${index + 1}`" v-bind="f" />
                                    </Field>
                                </div>
                                <div class="flex shrink-0 flex-col items-center">
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move question ${index + 1} up`" @click="moveUp"><ArrowUp class="size-3.5" /></button>
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move question ${index + 1} down`" @click="moveDown"><ArrowDown class="size-3.5" /></button>
                                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-danger-soft hover:text-danger" :aria-label="`Remove question ${index + 1}`" @click="form.faqs = form.faqs.filter((_, i) => i !== index)"><Trash2 class="size-3.5" /></button>
                                </div>
                            </div>
                        </template>
                    </SortableList>
                    <p v-else class="rounded-md border border-dashed border-line-strong bg-canvas px-3 py-6 text-center text-[13px] text-muted">No questions yet.</p>
                    <Button v-if="canManage" class="mt-3" size="sm" variant="secondary" :disabled="form.faqs.length >= 40" @click="addFaq"><Plus class="size-3.5" /> Add question</Button>
                </Card>
            </div>

            <!-- ============================================================ SEO & related -->
            <div v-show="tab === 'seo'" class="grid gap-5 xl:grid-cols-2">
                <Card title="Search engine listing" description="Defaults used by every website. An agency can override both for its own site.">
                    <div class="space-y-5">
                        <Field label="SEO title" :error="errors.seo_title" :hint="`Leave empty to use the package title. ${length(form.seo_title)} / 60 recommended`" v-slot="f">
                            <Input v-model="form.seo_title" maxlength="255" :placeholder="form.title" v-bind="f" />
                        </Field>
                        <Field label="SEO description" :error="errors.seo_description" :hint="`Leave empty to use the short description. ${length(form.seo_description)} / 160 recommended`" v-slot="f">
                            <Textarea v-model="form.seo_description" :rows="3" maxlength="500" :placeholder="form.short_description ?? ''" v-bind="f" />
                        </Field>
                        <div class="rounded-lg border border-line bg-canvas px-4 py-3" aria-label="Search result preview">
                            <p class="text-[11px] font-medium uppercase tracking-wide text-faint">Preview</p>
                            <p class="mt-1.5 truncate font-mono text-[11.5px] text-muted">agency-website.com › packages › {{ form.slug || 'package-slug' }}</p>
                            <p class="mt-0.5 truncate text-[16px] leading-snug text-[#1a0dab]">{{ seoTitlePreview }}</p>
                            <p class="mt-0.5 line-clamp-2 text-[13px] leading-snug text-body">{{ seoDescriptionPreview }}</p>
                        </div>
                    </div>
                </Card>

                <Card title="Related packages" description="Suggested under “You may also like”. A website only shows the ones it also sells.">
                    <PackagePicker v-model="form.related" :exclude-id="pkg?.id ?? null" :destination-id="form.destination_id" :disabled="!canManage" />
                    <p v-if="errors.related_ids" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.related_ids }}</p>
                    <p v-if="destinationName" class="mt-3 text-xs text-muted">Packages in {{ destinationName }} are suggested first. When none are chosen, websites fall back to other packages in the same destination.</p>
                </Card>
            </div>

            <!-- Implicit submit with Enter in single-line fields -->
            <button type="submit" class="sr-only" tabindex="-1" aria-hidden="true">Save</button>
        </form>

        <SaveBar :dirty="form.isDirty" :processing="form.processing" :error-count="errorCount" :save-label="isNew ? 'Create package' : 'Save package'"
                 :read-only-message="canManage ? undefined : 'You have view-only access to the master catalogue.'" @save="save">
            <label class="hidden items-center gap-2 text-[13px] text-muted sm:flex">
                Status
                <Select v-model="form.status" :options="statuses" size="sm" class="w-36" aria-label="Package status" />
            </label>
        </SaveBar>
    </AdminLayout>
</template>
