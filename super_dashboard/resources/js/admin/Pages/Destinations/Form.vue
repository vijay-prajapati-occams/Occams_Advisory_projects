<script setup lang="ts">
/** Create / edit one tourism destination of the master catalogue. */
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Globe, Package, RefreshCw, Trash2 } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import SaveBar from '@/Components/catalog/SaveBar.vue';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDateTime } from '@/lib/utils';
import type { MediaSummary, Option } from '@/types';

interface DestinationData {
    id: number;
    name: string;
    slug: string;
    type: string;
    country_id: number;
    region_id: number | null;
    parent_id: number | null;
    tagline: string | null;
    summary: string | null;
    description: string | null;
    best_time: string | null;
    latitude: number | null;
    longitude: number | null;
    hero_media_id: number | null;
    card_media_id: number | null;
    hero: MediaSummary | null;
    card: MediaSummary | null;
    is_active: boolean;
    is_featured: boolean;
    sort_order: number;
    seo_title: string | null;
    seo_description: string | null;
    packages_count: number;
    children_count: number;
    websites: Array<{ id: number; name: string }>;
    updated_at: string | null;
}

type ScopedOption = Option<number> & { country_id: number };

type FormState = {
    name: string;
    slug: string;
    type: string;
    country_id: number | null;
    region_id: number | null;
    parent_id: number | null;
    tagline: string | null;
    summary: string | null;
    description: string | null;
    best_time: string | null;
    latitude: number | string | null;
    longitude: number | string | null;
    hero_media_id: number | null;
    card_media_id: number | null;
    is_active: boolean;
    is_featured: boolean;
    sort_order: number | string | null;
    seo_title: string | null;
    seo_description: string | null;
};

const props = defineProps<{
    destination: DestinationData | null;
    types: Option<string>[];
    countries: Option<number>[];
    regions: ScopedOption[];
    parents: ScopedOption[];
    deleteBlocker: string | null;
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));
const isNew = computed(() => props.destination === null);

function initial(): FormState {
    const d = props.destination;

    return {
        name: d?.name ?? '',
        slug: d?.slug ?? '',
        type: d?.type ?? 'city',
        country_id: d?.country_id ?? null,
        region_id: d?.region_id ?? null,
        parent_id: d?.parent_id ?? null,
        tagline: d?.tagline ?? null,
        summary: d?.summary ?? null,
        description: d?.description ?? null,
        best_time: d?.best_time ?? null,
        latitude: d?.latitude ?? null,
        longitude: d?.longitude ?? null,
        hero_media_id: d?.hero_media_id ?? null,
        card_media_id: d?.card_media_id ?? null,
        is_active: d?.is_active ?? true,
        is_featured: d?.is_featured ?? false,
        sort_order: d?.sort_order ?? 0,
        seo_title: d?.seo_title ?? null,
        seo_description: d?.seo_description ?? null,
    };
}

const form = useForm<FormState>(initial());

const slugify = (value: string): string =>
    value.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);

const slugTouched = ref(!isNew.value);
watch(() => form.name, (name) => {
    if (!slugTouched.value) form.slug = slugify(name);
});

function regenerateSlug(): void {
    form.slug = slugify(form.name);
    slugTouched.value = true;
}

// Regions and parents depend on the chosen country.
const regionOptions = computed(() => props.regions.filter((region) => region.country_id === form.country_id));
const parentOptions = computed(() => {
    const sameCountry = props.parents.filter((parent) => parent.country_id === form.country_id);
    const current = props.parents.find((parent) => parent.value === form.parent_id);
    return current && !sameCountry.includes(current) ? [current, ...sameCountry] : sameCountry;
});

watch(() => form.country_id, () => {
    if (form.region_id && !regionOptions.value.some((region) => region.value === form.region_id)) form.region_id = null;
});

const mapUrl = computed(() => {
    const lat = Number(form.latitude);
    const lng = Number(form.longitude);
    if (form.latitude === null || form.latitude === '' || form.longitude === null || form.longitude === '') return null;
    if (Number.isNaN(lat) || Number.isNaN(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180) return null;
    return `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=9/${lat}/${lng}`;
});

function save(): void {
    if (!canManage.value || form.processing) return;

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults(initial());
            form.reset();
            slugTouched.value = true;
        },
    };

    if (props.destination) form.put(route('admin.destinations.update', props.destination.id), options);
    else form.post(route('admin.destinations.store'), options);
}

let leaving = false;
let removeGuard: (() => void) | undefined;

function onBeforeUnload(event: BeforeUnloadEvent): void {
    if (form.isDirty && !leaving) event.preventDefault();
}

onMounted(() => {
    window.addEventListener('beforeunload', onBeforeUnload);
    removeGuard = router.on('before', (event) => {
        if (!form.isDirty || form.processing || leaving) return;
        if (!window.confirm('This destination has unsaved changes. Leave without saving?')) {
            event.preventDefault();
            return;
        }
        leaving = true;
    });
});

onBeforeUnmount(() => {
    window.removeEventListener('beforeunload', onBeforeUnload);
    removeGuard?.();
});

async function destroy(): Promise<void> {
    if (!props.destination) return;

    if (props.deleteBlocker) {
        const ok = await confirm({
            title: `${props.destination.name} cannot be deleted`,
            message: `${props.deleteBlocker} ${props.destination.is_active ? 'Deactivate it instead: it is hidden from websites and from the website wizard, and nothing is lost.' : 'It is already inactive, so it is hidden from websites.'}`,
            confirmLabel: props.destination.is_active ? 'Deactivate instead' : 'OK',
            tone: props.destination.is_active ? 'danger' : 'default',
        });
        if (ok && props.destination.is_active) {
            leaving = true;
            router.post(route('admin.destinations.bulk'), { action: 'deactivate', ids: [props.destination.id] }, {
                preserveScroll: true,
                onSuccess: () => {
                    form.defaults(initial());
                    form.reset();
                },
                onFinish: () => (leaving = false),
            });
        }
        return;
    }

    const ok = await confirm({
        title: `Delete ${props.destination.name}?`,
        message: 'No packages or websites use this destination. It will be removed from the catalogue.',
        confirmLabel: 'Delete destination',
        tone: 'danger',
    });
    if (ok) {
        leaving = true;
        router.delete(route('admin.destinations.destroy', props.destination.id), { onFinish: () => (leaving = false) });
    }
}

const length = (value: string | null): number => (value ?? '').length;
</script>

<template>
    <AdminLayout :title="isNew ? 'Add destination' : destination!.name"
                 :breadcrumbs="[{ label: 'Destination Manager', href: route('admin.destinations.index') }, { label: isNew ? 'Add destination' : destination!.name }]">
        <PageHeader :title="form.name || (isNew ? 'New destination' : 'Untitled destination')" :eyebrow="isNew ? 'Destination Manager · new' : 'Destination Manager'">
            <template v-if="destination" #badge>
                <StatusBadge :status="destination.is_active ? 'active' : 'inactive'" />
            </template>
            <template #description>
                <template v-if="destination">Last saved {{ formatDateTime(destination.updated_at) }}. Changes appear on every website that features this destination.</template>
                <template v-else>Destinations are shared: packages are filed under them and agencies choose which ones their website covers.</template>
            </template>
            <template #actions>
                <Button variant="ghost" :href="route('admin.destinations.index')"><ArrowLeft class="size-4" /> All destinations</Button>
                <Button v-if="destination && canManage" variant="secondary" @click="destroy"><Trash2 class="size-4" /> Delete</Button>
            </template>
        </PageHeader>

        <form novalidate class="grid gap-5 xl:grid-cols-3" @submit.prevent="save">
            <div class="space-y-5 xl:col-span-2">
                <Card title="Identity" description="How the destination is named and addressed.">
                    <div class="grid gap-x-4 gap-y-5 sm:grid-cols-2">
                        <Field label="Name" :error="form.errors.name" required v-slot="f">
                            <Input v-model="form.name" maxlength="120" placeholder="e.g. Phuket" v-bind="f" />
                        </Field>
                        <Field label="Type" :error="form.errors.type" required v-slot="f">
                            <Select v-model="form.type" :options="types" v-bind="f" />
                        </Field>
                        <Field class="sm:col-span-2" label="URL slug" :error="form.errors.slug" :hint="isNew ? 'Generated from the name. Edit it to choose your own.' : 'Used in website URLs and filters. Changing it changes those links.'">
                            <template #action>
                                <button v-if="form.name && form.slug !== slugify(form.name)" type="button" class="inline-flex items-center gap-1 text-xs font-medium text-muted transition hover:text-ink" @click="regenerateSlug">
                                    <RefreshCw class="size-3" aria-hidden="true" /> Use name
                                </button>
                            </template>
                            <template #default="f">
                                <Input v-model="form.slug" maxlength="120" spellcheck="false" autocapitalize="off" class="font-mono text-[13px]" v-bind="f" @input="slugTouched = true" />
                            </template>
                        </Field>
                        <Field class="sm:col-span-2" label="Tagline" :error="form.errors.tagline" optional v-slot="f">
                            <Input v-model="form.tagline" maxlength="255" placeholder="One line that sells the place" v-bind="f" />
                        </Field>
                    </div>
                </Card>

                <Card title="Geography" description="Where the destination sits: country, optional region, and an optional parent destination.">
                    <div class="grid gap-x-4 gap-y-5 sm:grid-cols-2">
                        <Field label="Country" :error="form.errors.country_id" required v-slot="f">
                            <Select v-model="form.country_id" :options="countries" placeholder="Choose a country" v-bind="f" />
                        </Field>
                        <Field label="Region" :error="form.errors.region_id" optional
                               :hint="!form.country_id ? 'Choose a country first.' : regionOptions.length ? undefined : 'This country has no regions yet — add them under Countries & regions.'" v-slot="f">
                            <Select v-model="form.region_id" :options="regionOptions" placeholder="No region" :disabled="!regionOptions.length" v-bind="f" />
                        </Field>
                        <Field class="sm:col-span-2" label="Parent destination" :error="form.errors.parent_id" optional hint="For areas inside a larger destination, e.g. “Ubud” inside “Bali”." v-slot="f">
                            <Select v-model="form.parent_id" :options="parentOptions" placeholder="None — top-level destination" :disabled="!parentOptions.length" v-bind="f" />
                        </Field>
                        <Field label="Latitude" :error="form.errors.latitude" optional hint="-90 to 90" v-slot="f">
                            <Input v-model="form.latitude" type="number" min="-90" max="90" step="0.000001" inputmode="decimal" placeholder="25.204800" v-bind="f" />
                        </Field>
                        <Field label="Longitude" :error="form.errors.longitude" optional hint="-180 to 180" v-slot="f">
                            <Input v-model="form.longitude" type="number" min="-180" max="180" step="0.000001" inputmode="decimal" placeholder="55.270800" v-bind="f" />
                        </Field>
                    </div>
                    <p v-if="mapUrl" class="mt-3 text-xs text-muted">
                        Check the pin: <a :href="mapUrl" target="_blank" rel="noopener" class="font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">open these coordinates on a map</a>.
                    </p>
                </Card>

                <Card title="Content" description="Plain text shown on destination sections and pages.">
                    <div class="space-y-5">
                        <Field label="Summary" :error="form.errors.summary" :hint="`A short introduction for cards. ${length(form.summary)} / 2000`" v-slot="f">
                            <Textarea v-model="form.summary" :rows="3" maxlength="2000" v-bind="f" />
                        </Field>
                        <Field label="Description" :error="form.errors.description" hint="Leave an empty line between paragraphs." v-slot="f">
                            <Textarea v-model="form.description" :rows="8" maxlength="20000" v-bind="f" />
                        </Field>
                        <Field label="Best time to visit" :error="form.errors.best_time" optional v-slot="f">
                            <Input v-model="form.best_time" maxlength="255" placeholder="e.g. November to March" v-bind="f" />
                        </Field>
                    </div>
                </Card>

                <Card title="Search engine listing" description="Optional. Used on pages that are about this destination.">
                    <div class="space-y-5">
                        <Field label="SEO title" :error="form.errors.seo_title" :hint="`${length(form.seo_title)} / 60 recommended`" v-slot="f">
                            <Input v-model="form.seo_title" maxlength="255" :placeholder="form.name" v-bind="f" />
                        </Field>
                        <Field label="SEO description" :error="form.errors.seo_description" :hint="`${length(form.seo_description)} / 160 recommended`" v-slot="f">
                            <Textarea v-model="form.seo_description" :rows="3" maxlength="500" :placeholder="form.summary ?? ''" v-bind="f" />
                        </Field>
                    </div>
                </Card>
            </div>

            <div class="space-y-5">
                <Card title="Visibility">
                    <div class="space-y-5">
                        <Switch v-model="form.is_active" label="Active" description="Inactive destinations are hidden on websites and cannot be chosen for new websites." />
                        <Switch v-model="form.is_featured" label="Featured" description="Marks this as a headline destination in the catalogue." />
                        <Field label="Sort order" :error="form.errors.sort_order" hint="Lower numbers are listed first." v-slot="f">
                            <Input v-model="form.sort_order" type="number" min="0" inputmode="numeric" v-bind="f" />
                        </Field>
                    </div>
                </Card>

                <Card title="Images" description="From the shared media library.">
                    <div class="space-y-5">
                        <Field label="Hero image" :error="form.errors.hero_media_id" hint="Wide banner for destination sections.">
                            <ImageField v-model="form.hero_media_id" :preview="destination?.hero" :agency-id="null" upload-folder="destinations" />
                        </Field>
                        <Field label="Card image" :error="form.errors.card_media_id" hint="Used on destination cards. Falls back to the hero image.">
                            <ImageField v-model="form.card_media_id" :preview="destination?.card" :agency-id="null" upload-folder="destinations" />
                        </Field>
                    </div>
                </Card>

                <Card v-if="destination" title="Usage" :padded="false">
                    <dl class="divide-y divide-line text-[13px]">
                        <div class="flex items-center justify-between gap-3 px-5 py-3">
                            <dt class="flex items-center gap-2 text-muted"><Package class="size-4" aria-hidden="true" /> Master packages</dt>
                            <dd>
                                <a v-if="destination.packages_count" :href="route('admin.packages.index', { destination: destination.id })" class="font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">{{ destination.packages_count }}</a>
                                <span v-else class="text-muted">0</span>
                            </dd>
                        </div>
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="flex items-center gap-2 text-muted"><Globe class="size-4" aria-hidden="true" /> Agency websites</dt>
                                <dd class="font-medium tabular-nums text-ink">{{ destination.websites.length }}</dd>
                            </div>
                            <ul v-if="destination.websites.length" class="mt-2 flex flex-wrap gap-1.5">
                                <li v-for="site in destination.websites" :key="site.id">
                                    <a v-if="hasRoute('admin.agencies.show')" :href="route('admin.agencies.show', site.id)" class="inline-flex rounded-full bg-sunken px-2 py-0.5 text-xs text-body transition hover:bg-line">{{ site.name }}</a>
                                    <span v-else class="inline-flex rounded-full bg-sunken px-2 py-0.5 text-xs text-body">{{ site.name }}</span>
                                </li>
                            </ul>
                        </div>
                        <div v-if="destination.children_count" class="flex items-center justify-between gap-3 px-5 py-3">
                            <dt class="text-muted">Sub-destinations</dt>
                            <dd class="font-medium tabular-nums text-ink">{{ destination.children_count }}</dd>
                        </div>
                    </dl>
                    <p v-if="deleteBlocker" class="border-t border-line bg-canvas/60 px-5 py-3 text-xs leading-relaxed text-muted">
                        This destination is in use, so it cannot be deleted. Switch off <span class="font-medium text-ink">Active</span> to retire it safely.
                    </p>
                </Card>
            </div>

            <button type="submit" class="sr-only" tabindex="-1" aria-hidden="true">Save</button>
        </form>

        <SaveBar :dirty="form.isDirty" :processing="form.processing" :error-count="Object.keys(form.errors).length" :save-label="isNew ? 'Create destination' : 'Save destination'"
                 :read-only-message="canManage ? undefined : 'You have view-only access to the master catalogue.'" @save="save" />
    </AdminLayout>
</template>
