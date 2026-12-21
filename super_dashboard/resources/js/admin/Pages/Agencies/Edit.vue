<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Info, Plus, Trash2 } from '@lucide/vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';

const props = defineProps<{
    agency: AgencySummary;
    profile: {
        name: string; tagline: string | null; short_description: string | null; about: string | null; email: string | null; phone: string | null;
        whatsapp: string | null; address: string | null; city: string | null; state: string | null; country: string | null; is_demo: boolean;
        social_links: Record<string, string>; business_hours: Array<{ label: string; value: string }>;
    };
}>();

const SOCIALS = [
    { key: 'instagram', label: 'Instagram' }, { key: 'facebook', label: 'Facebook' }, { key: 'youtube', label: 'YouTube' },
    { key: 'linkedin', label: 'LinkedIn' }, { key: 'twitter', label: 'X (Twitter)' }, { key: 'tiktok', label: 'TikTok' },
];

const form = useForm({
    ...props.profile,
    social_links: Object.fromEntries(SOCIALS.map(({ key }) => [key, props.profile.social_links?.[key] ?? ''])) as Record<string, string>,
    business_hours: props.profile.business_hours.map((row) => ({ ...row })),
});

function save(): void {
    form.put(route('admin.agencies.update', props.agency.id), { preserveScroll: true });
}

const socialError = (key: string): string | undefined => (form.errors as Record<string, string>)[`social_links.${key}`];
</script>

<template>
    <AdminLayout :title="`Details · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'Details' }]">
        <AgencyHeader :agency="agency" current="details" />

        <form class="mx-auto max-w-4xl space-y-6" @submit.prevent="save">
            <Card title="Business" description="Shown in the header, hero, footer and search results of this agency's website.">
                <div class="grid gap-5">
                    <Field label="Agency name" required :error="form.errors.name" v-slot="field"><Input v-model="form.name" v-bind="field" maxlength="120" /></Field>
                    <Field label="Tagline" optional :error="form.errors.tagline" v-slot="field"><Input v-model="form.tagline" v-bind="field" maxlength="160" placeholder="A short line that sums up the agency" /></Field>
                    <Field label="Short business description" optional :error="form.errors.short_description" hint="One or two sentences." v-slot="field"><Textarea v-model="form.short_description" v-bind="field" :rows="3" maxlength="600" /></Field>
                    <Field label="About us" optional :error="form.errors.about" hint="Used by the About section when it has no text of its own. Separate paragraphs with a blank line." v-slot="field"><Textarea v-model="form.about" v-bind="field" :rows="7" maxlength="6000" /></Field>
                </div>
            </Card>

            <Card title="Contact details">
                <p class="mb-5 flex gap-2.5 rounded-lg border border-info/20 bg-info-soft px-3.5 py-2.5 text-[13px] text-body">
                    <Info class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" /> Anything left empty is hidden on the website — nothing is filled in on the agency's behalf.
                </p>
                <div class="grid gap-5">
                    <div class="grid gap-5 sm:grid-cols-3">
                        <Field label="Email" :error="form.errors.email" v-slot="field"><Input v-model="form.email" v-bind="field" type="email" /></Field>
                        <Field label="Phone number" :error="form.errors.phone" v-slot="field"><Input v-model="form.phone" v-bind="field" type="tel" /></Field>
                        <Field label="WhatsApp number" :error="form.errors.whatsapp" hint="With country code." v-slot="field"><Input v-model="form.whatsapp" v-bind="field" type="tel" /></Field>
                    </div>
                    <Field label="Office address" :error="form.errors.address" v-slot="field"><Input v-model="form.address" v-bind="field" /></Field>
                    <div class="grid gap-5 sm:grid-cols-3">
                        <Field label="City" :error="form.errors.city" v-slot="field"><Input v-model="form.city" v-bind="field" /></Field>
                        <Field label="State / region" :error="form.errors.state" v-slot="field"><Input v-model="form.state" v-bind="field" /></Field>
                        <Field label="Country" :error="form.errors.country" v-slot="field"><Input v-model="form.country" v-bind="field" /></Field>
                    </div>
                </div>
            </Card>

            <Card title="Social media links">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div v-for="social in SOCIALS" :key="social.key">
                        <Input v-model="form.social_links[social.key]" type="url" :prefix="social.label" :placeholder="'https:/' + '/…'" :aria-label="`${social.label} URL`" :aria-invalid="socialError(social.key) ? 'true' : undefined" />
                        <p v-if="socialError(social.key)" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ socialError(social.key) }}</p>
                    </div>
                </div>
            </Card>

            <Card title="Business hours">
                <div class="space-y-2">
                    <div v-for="(row, index) in form.business_hours" :key="index" class="flex items-center gap-2">
                        <Input v-model="row.label" placeholder="Monday – Friday" :aria-label="`Days, row ${index + 1}`" />
                        <Input v-model="row.value" placeholder="9:00 – 18:00" :aria-label="`Hours, row ${index + 1}`" />
                        <Button variant="ghost" icon :aria-label="`Remove row ${index + 1}`" @click="form.business_hours.splice(index, 1)"><Trash2 class="size-4" /></Button>
                    </div>
                    <p v-if="!form.business_hours.length" class="text-[13px] text-muted">No business hours listed.</p>
                    <Button variant="secondary" size="sm" @click="form.business_hours.push({ label: '', value: '' })"><Plus class="size-4" /> Add hours</Button>
                </div>
            </Card>

            <Card title="Search engines">
                <Switch v-model="form.is_demo" label="Demo website (noindex)" description="While on, every page tells search engines not to index this site and the sitemap stays empty. Switch off for a real agency." />
            </Card>

            <div class="sticky bottom-4 z-10 flex items-center justify-between gap-3 rounded-xl border border-line bg-surface/95 px-4 py-3 shadow-pop backdrop-blur">
                <p class="text-[13px] text-muted">{{ form.hasErrors ? 'Please fix the highlighted fields.' : form.isDirty ? 'You have unsaved changes.' : form.recentlySuccessful ? 'Saved.' : 'No changes.' }}</p>
                <div class="flex gap-2">
                    <Button variant="secondary" :disabled="!form.isDirty || form.processing" @click="form.reset(); form.clearErrors()">Revert</Button>
                    <Button type="submit" variant="primary" :loading="form.processing" :disabled="!form.isDirty">Save details</Button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
