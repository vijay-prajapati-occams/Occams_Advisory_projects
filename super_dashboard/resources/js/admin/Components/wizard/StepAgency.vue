<script setup lang="ts">
import { Info, Plus, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useWizard } from '@/composables/useWizard';

const { payload, props, errors } = useWizard();

const showMore = ref(Boolean(payload.email || payload.phone || payload.whatsapp || payload.address || payload.about));
const error = (key: string): string | undefined => errors.value[key]?.[0];

const socials: Array<[string, string, string]> = [
    ['instagram', 'Instagram', 'https://instagram.com/youragency'],
    ['facebook', 'Facebook', 'https://facebook.com/youragency'],
    ['youtube', 'YouTube', 'https://youtube.com/@youragency'],
    ['linkedin', 'LinkedIn', 'https://linkedin.com/company/youragency'],
    ['twitter', 'X (Twitter)', 'https://x.com/youragency'],
    ['tiktok', 'TikTok', 'https://tiktok.com/@youragency'],
];

const media = computed(() => props.media);

function addHours(): void {
    payload.business_hours.push({ label: '', value: '' });
}
</script>

<template>
    <div class="space-y-8">
        <header>
            <h2 class="text-xl font-semibold tracking-tight text-ink">Tell us about the agency</h2>
            <p class="mt-1 text-[13.5px] text-muted">Only the name is required. Everything else can be added now or later — the rest of the website is pre-filled with editable starter content.</p>
        </header>

        <div class="grid gap-5">
            <Field label="Agency name" required :error="error('name')" v-slot="field">
                <Input v-model="payload.name" v-bind="field" placeholder="e.g. Royal Horizon Travels" maxlength="120" autofocus />
            </Field>

            <div class="grid grid-cols-2 gap-5 sm:grid-cols-[1.3fr_1.3fr_0.8fr]">
                <Field label="Logo" hint="PNG, SVG or JPG.">
                    <ImageField v-model="payload.logo_media_id" :preview="payload.logo_media_id ? media[payload.logo_media_id] : null" aspect="logo" upload-context="wizard" empty-label="Upload logo" />
                </Field>
                <Field label="Light logo" optional hint="For dark headers and the footer.">
                    <ImageField v-model="payload.logo_light_media_id" :preview="payload.logo_light_media_id ? media[payload.logo_light_media_id] : null" aspect="logo" upload-context="wizard" empty-label="Upload light logo" class="bg-ink/90" />
                </Field>
                <Field label="Favicon" optional hint="Square icon.">
                    <ImageField v-model="payload.favicon_media_id" :preview="payload.favicon_media_id ? media[payload.favicon_media_id] : null" aspect="square" upload-context="wizard" empty-label="Icon" class="max-w-[7.5rem]" />
                </Field>
            </div>

            <Field label="Tagline" optional :error="error('tagline')" v-slot="field">
                <Input v-model="payload.tagline" v-bind="field" placeholder="e.g. Dubai, composed for the discerning traveller" maxlength="160" />
            </Field>

            <Field label="Short business description" optional :error="error('short_description')" hint="One or two sentences. Used in the hero, the footer and search results." v-slot="field">
                <Textarea v-model="payload.short_description" v-bind="field" :rows="3" maxlength="600" placeholder="e.g. A boutique travel studio designing refined Dubai journeys — from skyline suites to private desert evenings." />
            </Field>
        </div>

        <div class="flex gap-3 rounded-lg border border-info/20 bg-info-soft px-4 py-3 text-[13px] text-body">
            <Info class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" />
            <p><strong class="font-semibold text-ink">We never invent business details.</strong> Contact details you leave empty are simply hidden on the website, no testimonials or awards are generated, and legal pages are created as unpublished placeholders for you to review.</p>
        </div>

        <section>
            <button type="button" class="flex w-full items-center justify-between border-t border-line pt-5 text-left" :aria-expanded="showMore" @click="showMore = !showMore">
                <span>
                    <span class="block text-[15px] font-semibold text-ink">Contact details, about text and social links</span>
                    <span class="mt-0.5 block text-[13px] text-muted">Optional — add what you have.</span>
                </span>
                <span class="text-[13px] font-medium text-brand-600">{{ showMore ? 'Hide' : 'Add details' }}</span>
            </button>

            <div v-show="showMore" class="mt-6 grid gap-5">
                <Field label="About us" optional :error="error('about')" v-slot="field">
                    <Textarea v-model="payload.about" v-bind="field" :rows="5" maxlength="6000" placeholder="Your story, what you specialise in and how you work. Leave empty to reuse the short description." />
                </Field>
                <div class="grid gap-5 sm:grid-cols-3">
                    <Field label="Email" :error="error('email')" v-slot="field">
                        <Input v-model="payload.email" v-bind="field" type="email" placeholder="hello@youragency.com" />
                    </Field>
                    <Field label="Phone number" :error="error('phone')" v-slot="field">
                        <Input v-model="payload.phone" v-bind="field" type="tel" placeholder="+971 4 000 0000" />
                    </Field>
                    <Field label="WhatsApp number" :error="error('whatsapp')" hint="Include the country code." v-slot="field">
                        <Input v-model="payload.whatsapp" v-bind="field" type="tel" placeholder="+971 50 000 0000" />
                    </Field>
                </div>
                <Field label="Office address" :error="error('address')" v-slot="field">
                    <Input v-model="payload.address" v-bind="field" placeholder="Street, building, suite" />
                </Field>
                <div class="grid gap-5 sm:grid-cols-3">
                    <Field label="City" v-slot="field"><Input v-model="payload.city" v-bind="field" placeholder="Dubai" /></Field>
                    <Field label="State / region" v-slot="field"><Input v-model="payload.state" v-bind="field" placeholder="Dubai" /></Field>
                    <Field label="Country" v-slot="field"><Input v-model="payload.country" v-bind="field" placeholder="United Arab Emirates" /></Field>
                </div>

                <fieldset>
                    <legend class="label">Social media links</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <Field v-for="[key, label, placeholder] in socials" :key="key" :error="error(`social_links.${key}`)" v-slot="field">
                            <Input v-model="payload.social_links[key]" v-bind="field" type="url" :prefix="label" :placeholder="placeholder" :aria-label="`${label} URL`" />
                        </Field>
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="label">Business hours</legend>
                    <div class="space-y-2">
                        <div v-for="(row, index) in payload.business_hours" :key="index" class="flex items-center gap-2">
                            <Input v-model="row.label" placeholder="Monday – Friday" :aria-label="`Days, row ${index + 1}`" />
                            <Input v-model="row.value" placeholder="9:00 – 18:00" :aria-label="`Hours, row ${index + 1}`" />
                            <Button variant="ghost" icon :aria-label="`Remove row ${index + 1}`" @click="payload.business_hours.splice(index, 1)"><Trash2 class="size-4" /></Button>
                        </div>
                        <Button variant="secondary" size="sm" @click="addHours"><Plus class="size-4" /> Add hours</Button>
                    </div>
                </fieldset>
            </div>
        </section>
    </div>
</template>
