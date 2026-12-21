<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Check, Copy, X } from '@lucide/vue';
import PaletteEditor from '@/Components/branding/PaletteEditor.vue';
import type { AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { Option, ThemeTokens } from '@/types';

const props = defineProps<{
    source: AgencySummary;
    sourceStats: { packages: number; pages: number; destination_ids: number[] };
    destinations: Option<number>[];
    tokenLabels: Record<keyof ThemeTokens, string>;
    baseDomain: string;
}>();

const form = useForm({
    name: '', slug: '', tagline: '', short_description: '', about: '', email: '', phone: '', whatsapp: '', address: '', city: '', state: '', country: '',
    logo_media_id: null as number | null, logo_light_media_id: null as number | null, favicon_media_id: null as number | null,
    change_colors: false,
    tokens: { ...props.source.tokens } as ThemeTokens,
    destination_ids: [...props.sourceStats.destination_ids],
    copy_price_overrides: false,
});

function toggleDestination(id: number): void {
    const index = form.destination_ids.indexOf(id);
    index === -1 ? form.destination_ids.push(id) : form.destination_ids.splice(index, 1);
}

const copied = ['Theme and layout', 'Section arrangement on every page', 'Navigation and footer structure', 'Package assignments, order and featured flags', 'Fonts, header and footer style'];
const notCopied = ['Leads and inquiries', 'Quotations', 'Analytics', 'Custom domains', 'Media files owned by the source agency'];
</script>

<template>
    <AdminLayout title="Clone website" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: source.name, href: route('admin.agencies.show', source.id) }, { label: 'Clone' }]">
        <PageHeader :title="`Clone ${source.name}`" description="Create a new agency website from this one. The copy gets its own tenant, web address and leads, and starts as a private draft." />

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <form id="clone-form" class="space-y-6" @submit.prevent="form.post(route('admin.agencies.clone.store', source.id))">
                <Card title="New agency" description="These replace the source agency's identity.">
                    <div class="grid gap-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <Field label="Company name" required :error="form.errors.name" v-slot="field"><Input v-model="form.name" v-bind="field" maxlength="120" placeholder="e.g. Coral Bay Holidays" autofocus /></Field>
                            <Field label="Web address" optional :error="form.errors.slug" hint="Leave empty to derive it from the name." v-slot="field">
                                <Input v-model="form.slug" v-bind="field" :suffix="`.${baseDomain}`" placeholder="coral-bay" maxlength="40" />
                            </Field>
                        </div>
                        <div class="grid grid-cols-2 gap-5 sm:grid-cols-[1.3fr_1.3fr_0.8fr]">
                            <Field label="Logo" :error="form.errors.logo_media_id"><ImageField v-model="form.logo_media_id" aspect="logo" upload-context="wizard" empty-label="Upload logo" /></Field>
                            <Field label="Light logo" optional><ImageField v-model="form.logo_light_media_id" aspect="logo" upload-context="wizard" empty-label="Upload light logo" class="bg-ink/90" /></Field>
                            <Field label="Favicon" optional><ImageField v-model="form.favicon_media_id" aspect="square" upload-context="wizard" empty-label="Icon" class="max-w-[7.5rem]" /></Field>
                        </div>
                        <Field label="Tagline" optional :error="form.errors.tagline" v-slot="field"><Input v-model="form.tagline" v-bind="field" maxlength="160" /></Field>
                        <Field label="Short business description" optional :error="form.errors.short_description" v-slot="field"><Textarea v-model="form.short_description" v-bind="field" :rows="3" maxlength="600" /></Field>
                        <Field label="About us" optional :error="form.errors.about" v-slot="field"><Textarea v-model="form.about" v-bind="field" :rows="5" maxlength="6000" /></Field>
                    </div>
                </Card>

                <Card title="Contact information" description="Never copied from the source. Empty fields stay hidden on the new website.">
                    <div class="grid gap-5">
                        <div class="grid gap-5 sm:grid-cols-3">
                            <Field label="Email" :error="form.errors.email" v-slot="field"><Input v-model="form.email" v-bind="field" type="email" /></Field>
                            <Field label="Phone number" :error="form.errors.phone" v-slot="field"><Input v-model="form.phone" v-bind="field" type="tel" /></Field>
                            <Field label="WhatsApp number" :error="form.errors.whatsapp" v-slot="field"><Input v-model="form.whatsapp" v-bind="field" type="tel" /></Field>
                        </div>
                        <Field label="Office address" :error="form.errors.address" v-slot="field"><Input v-model="form.address" v-bind="field" /></Field>
                        <div class="grid gap-5 sm:grid-cols-3">
                            <Field label="City" v-slot="field"><Input v-model="form.city" v-bind="field" /></Field>
                            <Field label="State / region" v-slot="field"><Input v-model="form.state" v-bind="field" /></Field>
                            <Field label="Country" v-slot="field"><Input v-model="form.country" v-bind="field" /></Field>
                        </div>
                    </div>
                </Card>

                <Card title="Destinations" description="Keep the same destinations or choose different ones. Packages follow the selection.">
                    <p v-if="form.errors.destination_ids" class="mb-3 text-xs font-medium text-danger">{{ form.errors.destination_ids }}</p>
                    <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        <Checkbox v-for="destination in destinations" :key="destination.value" :model-value="form.destination_ids.includes(destination.value)" :label="destination.label" @update:model-value="toggleDestination(destination.value)" />
                    </div>
                    <div class="mt-5 border-t border-line pt-5">
                        <Switch v-model="form.copy_price_overrides" label="Copy price overrides and promotional labels" description="Off: the new website starts from master prices." />
                    </div>
                </Card>

                <Card title="Colours">
                    <Switch v-model="form.change_colors" label="Use different brand colours" :description="form.change_colors ? 'Adjust the palette below.' : `Keeps ${source.name}'s palette.`" />
                    <div v-if="form.change_colors" class="mt-5 border-t border-line pt-5"><PaletteEditor v-model="form.tokens" :labels="tokenLabels" /></div>
                </Card>
            </form>

            <aside class="space-y-4 xl:sticky xl:top-20 xl:self-start">
                <div class="card p-5">
                    <p class="eyebrow">Cloning from</p>
                    <p class="mt-1 text-[15px] font-semibold text-ink">{{ source.name }}</p>
                    <p class="text-[13px] text-muted">{{ source.theme?.name }} · {{ sourceStats.packages }} packages · {{ sourceStats.pages }} pages</p>
                    <h3 class="mt-5 text-[13px] font-semibold text-ink">Copied</h3>
                    <ul class="mt-2 space-y-1.5 text-[13px] text-body"><li v-for="item in copied" :key="item" class="flex gap-2"><Check class="mt-0.5 size-4 shrink-0 text-success" /> {{ item }}</li></ul>
                    <h3 class="mt-5 text-[13px] font-semibold text-ink">Never copied</h3>
                    <ul class="mt-2 space-y-1.5 text-[13px] text-body"><li v-for="item in notCopied" :key="item" class="flex gap-2"><X class="mt-0.5 size-4 shrink-0 text-danger" /> {{ item }}</li></ul>
                </div>
                <Button type="submit" form="clone-form" variant="primary" size="lg" block :loading="form.processing"><Copy class="size-4" /> Create cloned website</Button>
                <Button variant="ghost" block :href="route('admin.agencies.show', source.id)">Cancel</Button>
            </aside>
        </div>
    </AdminLayout>
</template>
