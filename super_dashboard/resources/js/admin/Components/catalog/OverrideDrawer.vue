<script setup lang="ts">
/**
 * Per-agency override editor for one assigned package.
 *
 * Every field is either INHERITED (empty – the website shows the master value, displayed greyed out)
 * or OVERRIDDEN (the agency's own value). Each field can be reset to the master on its own, and
 * "Reset all to master" removes the override row entirely.
 */
import { router, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, Link2, RotateCcw } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import ImageField from '@/Components/media/ImageField.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import Input from '@/Components/ui/Input.vue';
import Select from '@/Components/ui/Select.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import { hasRoute, route } from '@/lib/route';
import { formatMoney } from '@/lib/utils';
import type { MediaSummary } from '@/types';

export interface AssignmentOverrides {
    id: number;
    package_id: number;
    title: string;
    master: {
        title: string;
        price: number | null;
        currency: string;
        short_description: string | null;
        description: string | null;
        cover: MediaSummary | null;
        promo_label: string | null;
        seo_title: string | null;
        seo_description: string | null;
    };
    override: {
        title: string | null;
        price: number | null;
        currency: string | null;
        short_description: string | null;
        description: string | null;
        cover_media_id: number | null;
        cover: MediaSummary | null;
        promo_label: string | null;
        seo_title: string | null;
        seo_description: string | null;
    };
    overridden: string[];
}

type OverrideForm = {
    title: string | null;
    price: number | string | null;
    currency: string | null;
    short_description: string | null;
    description: string | null;
    cover_media_id: number | null;
    promo_label: string | null;
    seo_title: string | null;
    seo_description: string | null;
};

type FieldKey = keyof OverrideForm;

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{
    agencyId: number;
    agencyName: string;
    assignment: AssignmentOverrides | null;
    currencies: string[];
}>();

const { can } = usePermissions();
const confirm = useConfirm();

const blank = (): OverrideForm => ({ title: null, price: null, currency: null, short_description: null, description: null, cover_media_id: null, promo_label: null, seo_title: null, seo_description: null });

function fromAssignment(assignment: AssignmentOverrides | null): OverrideForm {
    if (!assignment) return blank();
    const o = assignment.override;

    return {
        title: o.title, price: o.price, currency: o.currency, short_description: o.short_description, description: o.description,
        cover_media_id: o.cover_media_id, promo_label: o.promo_label, seo_title: o.seo_title, seo_description: o.seo_description,
    };
}

const form = useForm<OverrideForm>(blank());
/** Remounts the image field whenever the form is (re)loaded so its preview matches the loaded value. */
const loadKey = ref(0);

// Load the assignment whenever the drawer opens or the server sends fresh data for it.
watch(
    () => [open.value, props.assignment] as const,
    ([isOpen, assignment], previous) => {
        if (!isOpen) return;
        const opened = !previous?.[0];
        if (opened || !form.isDirty) {
            form.clearErrors();
            form.defaults(fromAssignment(assignment));
            form.reset();
            loadKey.value++;
        }
    },
);

const master = computed(() => props.assignment?.master ?? null);
const isSet = (key: FieldKey): boolean => form[key] !== null && form[key] !== '';
const overriddenCount = computed(() => (Object.keys(blank()) as FieldKey[]).filter(isSet).length);
const savedCount = computed(() => props.assignment?.overridden.length ?? 0);

function reset(key: FieldKey): void {
    (form[key] as OverrideForm[FieldKey]) = null;
    // A currency override only makes sense together with a price override.
    if (key === 'price') form.currency = null;
    form.clearErrors(key);
}

function save(): void {
    if (!props.assignment) return;
    form.put(route('admin.agencies.packages.override', { agency: props.agencyId, agencyPackage: props.assignment.id }), {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults(fromAssignment(props.assignment));
            form.reset();
            open.value = false;
        },
    });
}

async function resetAll(): Promise<void> {
    if (!props.assignment) return;
    const ok = await confirm({
        title: 'Reset all overrides to master?',
        message: `“${props.assignment.master.title}” will follow the master catalogue for every field again on ${props.agencyName}. The agency's own title, price, texts, cover and SEO values for this package are removed.`,
        confirmLabel: 'Reset all to master',
        tone: 'danger',
    });
    if (!ok) return;

    router.delete(route('admin.agencies.packages.override.reset', { agency: props.agencyId, agencyPackage: props.assignment.id }), {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults(blank());
            form.reset();
            open.value = false;
        },
    });
}

const currencyOptions = computed(() => props.currencies.map((code) => ({ value: code, label: code })));
const masterPrice = computed(() => (master.value?.price === null || master.value?.price === undefined ? 'On request' : formatMoney(master.value.price, master.value.currency)));

interface TextField {
    key: 'title' | 'short_description' | 'description' | 'promo_label' | 'seo_title' | 'seo_description';
    label: string;
    help: string;
    control: 'input' | 'textarea';
    rows?: number;
    max: number;
    /** What the website shows while the field is inherited. */
    inherited: string | null;
    emptyNote: string;
}

const before = computed<TextField[]>(() => [
    { key: 'title', label: 'Title', help: 'The package name on this website.', control: 'input', max: 200, inherited: master.value?.title ?? null, emptyNote: '' },
]);

const after = computed<TextField[]>(() => [
    { key: 'promo_label', label: 'Promo label', help: 'A badge on the package card and page, e.g. “Early bird −10%”. Agency-only — the master package has no label.', control: 'input', max: 60, inherited: null, emptyNote: 'No label is shown.' },
    { key: 'short_description', label: 'Short description', help: 'Card text and default SEO description.', control: 'textarea', rows: 3, max: 500, inherited: master.value?.short_description ?? null, emptyNote: 'The master package has no short description.' },
    { key: 'description', label: 'Full description', help: 'Writing your own description also lets search engines index this page as unique content.', control: 'textarea', rows: 7, max: 20000, inherited: master.value?.description ?? null, emptyNote: 'The master package has no description.' },
    { key: 'seo_title', label: 'SEO title', help: 'Title tag of the package page on this website.', control: 'input', max: 255, inherited: master.value?.seo_title ?? null, emptyNote: '' },
    { key: 'seo_description', label: 'SEO description', help: 'Meta description of the package page on this website.', control: 'textarea', rows: 3, max: 500, inherited: master.value?.seo_description ?? null, emptyNote: 'Falls back to the short description.' },
]);
</script>

<template>
    <Drawer v-model:open="open" width="xl" :title="assignment ? `Customise “${assignment.master.title}”` : 'Customise package'"
            :description="`Overrides apply to ${agencyName} only. Empty fields inherit the master package and keep following it.`">
        <template v-if="assignment && master">
            <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-2 rounded-lg border border-line bg-canvas px-4 py-3 text-[13px]">
                <p class="min-w-0 flex-1 text-body">
                    <span class="font-medium text-ink">{{ overriddenCount }} of 9</span> fields overridden<template v-if="overriddenCount !== savedCount || form.isDirty"> · <span class="font-medium text-brand-700">unsaved changes</span></template>
                </p>
                <a v-if="can('catalog.view') && hasRoute('admin.packages.edit')" :href="route('admin.packages.edit', assignment.package_id)" class="inline-flex items-center gap-1 font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">
                    Open master package <ArrowUpRight class="size-3.5" aria-hidden="true" />
                </a>
            </div>

            <form id="override-form" novalidate class="divide-y divide-line" @submit.prevent="save">
                <!-- Text fields before price -->
                <section v-for="field in before" :key="field.key" class="py-5 first:pt-0" :aria-labelledby="`ov-${field.key}-label`">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <label :id="`ov-${field.key}-label`" :for="`ov-${field.key}`" class="text-[13px] font-medium text-ink">{{ field.label }}</label>
                        <Badge v-if="isSet(field.key)" tone="brand" size="sm" dot>Overridden</Badge>
                        <Badge v-else size="sm"><Link2 class="size-3" aria-hidden="true" /> Inherited</Badge>
                        <Button v-if="isSet(field.key)" size="xs" variant="ghost" class="ml-auto" :aria-label="`Reset ${field.label} to master`" @click="reset(field.key)"><RotateCcw class="size-3.5" /> Reset to master</Button>
                    </div>
                    <Input :id="`ov-${field.key}`" v-model="form[field.key]" :maxlength="field.max" :placeholder="field.inherited ?? ''" :aria-invalid="form.errors[field.key] ? 'true' : undefined" :aria-describedby="`ov-${field.key}-help`" />
                    <p v-if="form.errors[field.key]" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors[field.key] }}</p>
                    <p :id="`ov-${field.key}-help`" class="hint">{{ field.help }}<template v-if="isSet(field.key) && field.inherited"> Master: <span class="text-body">{{ field.inherited }}</span></template></p>
                </section>

                <!-- Price + currency -->
                <section class="py-5" aria-labelledby="ov-price-label">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <label id="ov-price-label" for="ov-price" class="text-[13px] font-medium text-ink">Price</label>
                        <Badge v-if="isSet('price')" tone="brand" size="sm" dot>Overridden</Badge>
                        <Badge v-else size="sm"><Link2 class="size-3" aria-hidden="true" /> Inherited</Badge>
                        <Button v-if="isSet('price') || isSet('currency')" size="xs" variant="ghost" class="ml-auto" aria-label="Reset price and currency to master" @click="reset('price')"><RotateCcw class="size-3.5" /> Reset to master</Button>
                    </div>
                    <div class="grid grid-cols-[1fr_9.5rem] gap-3">
                        <div>
                            <Input id="ov-price" v-model="form.price" type="number" min="0" step="0.01" inputmode="decimal" :placeholder="master.price === null ? 'On request' : String(master.price)" :aria-invalid="form.errors.price ? 'true' : undefined" aria-describedby="ov-price-help" />
                            <p v-if="form.errors.price" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors.price }}</p>
                        </div>
                        <div>
                            <Select v-model="form.currency" :options="currencyOptions" :placeholder="`${master.currency} (inherited)`" :disabled="!isSet('price')" aria-label="Currency override" :aria-invalid="form.errors.currency ? 'true' : undefined" />
                            <p v-if="form.errors.currency" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors.currency }}</p>
                        </div>
                    </div>
                    <p id="ov-price-help" class="hint">
                        Master price: <span class="text-body">{{ masterPrice }}</span>.
                        <template v-if="isSet('price')"> This website shows its own price and stops following master price changes.</template>
                        <template v-else> The currency can be changed once a price is set.</template>
                    </p>
                </section>

                <!-- Cover image -->
                <section class="py-5" aria-labelledby="ov-cover-label">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <span id="ov-cover-label" class="text-[13px] font-medium text-ink">Cover image</span>
                        <Badge v-if="isSet('cover_media_id')" tone="brand" size="sm" dot>Overridden</Badge>
                        <Badge v-else size="sm"><Link2 class="size-3" aria-hidden="true" /> Inherited</Badge>
                        <Button v-if="isSet('cover_media_id')" size="xs" variant="ghost" class="ml-auto" aria-label="Reset cover image to master" @click="reset('cover_media_id')"><RotateCcw class="size-3.5" /> Reset to master</Button>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <ImageField :key="loadKey" v-model="form.cover_media_id" :preview="assignment.override.cover" :agency-id="agencyId" upload-folder="packages" empty-label="Choose this agency's cover" />
                            <p class="hint">{{ isSet('cover_media_id') ? 'Shown on this website.' : 'Pick from the shared library or this agency\'s uploads.' }}</p>
                        </div>
                        <div>
                            <div class="relative aspect-video overflow-hidden rounded-lg border border-line bg-sunken" :class="isSet('cover_media_id') && 'opacity-50 grayscale'">
                                <img v-if="master.cover" :src="master.cover.thumb ?? master.cover.url" :alt="master.cover.alt ?? ''" class="size-full object-cover" />
                                <span v-else class="grid size-full place-items-center text-xs text-muted">No master cover</span>
                                <span class="absolute left-2 top-2 rounded-full bg-ink/75 px-2 py-0.5 text-[11px] font-medium text-white">Master</span>
                            </div>
                            <p class="hint">{{ isSet('cover_media_id') ? 'Master cover (not used on this website).' : 'Currently shown on this website.' }}</p>
                        </div>
                    </div>
                    <p v-if="form.errors.cover_media_id" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors.cover_media_id }}</p>
                </section>

                <!-- Remaining text fields -->
                <section v-for="field in after" :key="field.key" class="py-5 last:pb-0" :aria-labelledby="`ov-${field.key}-label`">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <label :id="`ov-${field.key}-label`" :for="`ov-${field.key}`" class="text-[13px] font-medium text-ink">{{ field.label }}</label>
                        <Badge v-if="isSet(field.key)" tone="brand" size="sm" dot>Overridden</Badge>
                        <Badge v-else size="sm"><Link2 class="size-3" aria-hidden="true" /> Inherited</Badge>
                        <Button v-if="isSet(field.key)" size="xs" variant="ghost" class="ml-auto" :aria-label="`Reset ${field.label} to master`" @click="reset(field.key)"><RotateCcw class="size-3.5" /> Reset to master</Button>
                    </div>
                    <Input v-if="field.control === 'input'" :id="`ov-${field.key}`" v-model="form[field.key]" :maxlength="field.max" :placeholder="field.inherited ?? ''" :aria-invalid="form.errors[field.key] ? 'true' : undefined" :aria-describedby="`ov-${field.key}-help`" />
                    <Textarea v-else :id="`ov-${field.key}`" v-model="form[field.key]" :rows="field.rows" :maxlength="field.max" :placeholder="field.inherited ?? ''" :aria-invalid="form.errors[field.key] ? 'true' : undefined" :aria-describedby="`ov-${field.key}-help`" />
                    <p v-if="form.errors[field.key]" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors[field.key] }}</p>
                    <p :id="`ov-${field.key}-help`" class="hint">{{ field.help }}</p>
                    <details v-if="isSet(field.key) && field.inherited" class="mt-2 rounded-md border border-line bg-canvas px-3 py-2 text-xs text-muted">
                        <summary class="cursor-pointer font-medium text-body">Master value (not used on this website)</summary>
                        <p class="mt-1.5 whitespace-pre-line leading-relaxed">{{ field.inherited }}</p>
                    </details>
                    <p v-else-if="!isSet(field.key) && !field.inherited && field.emptyNote" class="mt-1 text-xs text-faint">{{ field.emptyNote }}</p>
                </section>
            </form>
        </template>

        <template #footer>
            <Button v-if="savedCount > 0" variant="ghost" class="mr-auto text-danger" @click="resetAll"><RotateCcw class="size-4" /> Reset all to master</Button>
            <Button variant="secondary" @click="open = false">Cancel</Button>
            <Button variant="primary" type="submit" form="override-form" :loading="form.processing" :disabled="!form.isDirty">Save overrides</Button>
        </template>
    </Drawer>
</template>
