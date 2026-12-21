<script setup lang="ts">
/**
 * Page settings: title, address, sitemap and search / social metadata.
 * Unlike section content these are not drafted — saving changes the live page immediately.
 */
import { useForm } from '@inertiajs/vue3';
import { Lock } from '@lucide/vue';
import { computed, watch } from 'vue';
import type { BuilderPage } from '@/Components/builder/types';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Select from '@/Components/ui/Select.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { route } from '@/lib/route';
import type { Option } from '@/types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ page: BuilderPage | null; agencyId: number; host: string | null; robotsOptions: Option<string>[] }>();

const form = useForm({
    title: '',
    slug: '',
    show_in_sitemap: true,
    seo_title: '' as string | null,
    seo_description: '' as string | null,
    seo_robots: null as string | null,
    og_media_id: null as number | null,
});

watch(() => [open.value, props.page] as const, ([isOpen, page]) => {
    if (!isOpen || !page) return;
    form.defaults({
        title: page.title,
        slug: page.slug,
        show_in_sitemap: page.show_in_sitemap,
        seo_title: page.seo_title ?? '',
        seo_description: page.seo_description ?? '',
        seo_robots: page.seo_robots,
        og_media_id: page.og_media_id,
    });
    form.reset();
    form.clearErrors();
}, { immediate: true });

const titleLength = computed(() => (form.seo_title ?? '').length);
const descriptionLength = computed(() => (form.seo_description ?? '').length);
const counter = (length: number, ideal: number): string => (length > ideal ? 'font-medium text-warning' : 'text-faint');

function submit(): void {
    if (!props.page) return;
    form.put(route('admin.agencies.pages.update', [props.agencyId, props.page.id]), { preserveScroll: true, onSuccess: () => (open.value = false) });
}
</script>

<template>
    <Drawer v-model:open="open" :title="page ? `Settings · ${page.title}` : 'Page settings'" description="These settings apply to the live page as soon as you save them." width="lg">
        <form v-if="page" id="page-settings" class="space-y-6" @submit.prevent="submit">
            <section class="space-y-4">
                <Field label="Page title" :error="form.errors.title" hint="Shown in the browser tab and used as the default search title." required v-slot="f">
                    <Input v-model="form.title" v-bind="f" maxlength="120" />
                </Field>

                <Field v-if="page.is_system" label="Address" hint="Generated pages keep their address — the website and its menus rely on it.">
                    <div class="flex items-center gap-2 rounded-md border border-line bg-sunken px-3 py-2 font-mono text-[13px] text-muted">
                        <Lock class="size-3.5 shrink-0" aria-hidden="true" /> <span class="truncate">{{ host ?? 'website' }}{{ page.path }}</span>
                    </div>
                </Field>
                <Field v-else label="Address" :error="form.errors.slug" hint="Lowercase letters, numbers and hyphens. Changing it breaks links other sites have made to the old address." required v-slot="f">
                    <Input v-model="form.slug" v-bind="f" maxlength="80" autocapitalize="off" spellcheck="false" :prefix="`${host ?? 'website'}/`" class="font-mono" />
                </Field>

                <Switch v-model="form.show_in_sitemap" label="Include in sitemap.xml" description="Turn off for pages search engines do not need to discover, such as campaign or thank-you pages." />
            </section>

            <section class="space-y-4 border-t border-line pt-6">
                <div>
                    <h3 class="text-sm font-semibold text-ink">Search &amp; social</h3>
                    <p class="mt-0.5 text-[13px] text-muted">Leave a field empty to use the website defaults from the SEO Manager.</p>
                </div>

                <Field label="Search title" :error="form.errors.seo_title" optional>
                    <template #default="f"><Input v-model="form.seo_title" v-bind="f" maxlength="120" :placeholder="form.title" /></template>
                    <template #action><span class="text-[11px] tabular-nums" :class="counter(titleLength, 60)">{{ titleLength }} / 60</span></template>
                </Field>

                <Field label="Search description" :error="form.errors.seo_description" optional>
                    <template #default="f"><Textarea v-model="form.seo_description" v-bind="f" :rows="3" maxlength="320" placeholder="One or two sentences that make someone want to open this page." /></template>
                    <template #action><span class="text-[11px] tabular-nums" :class="counter(descriptionLength, 160)">{{ descriptionLength }} / 160</span></template>
                </Field>

                <Field label="Search engine visibility" :error="form.errors.seo_robots" v-slot="f">
                    <Select v-model="form.seo_robots" v-bind="f" :options="robotsOptions" placeholder="Use the website default" />
                </Field>

                <Field label="Social sharing image" :error="form.errors.og_media_id" hint="Shown when the page is shared on WhatsApp, Facebook or LinkedIn. 1200 × 630 px works best." optional>
                    <ImageField v-model="form.og_media_id" :preview="page.og_media" :agency-id="agencyId" aspect="wide" class="max-w-sm" />
                </Field>
            </section>
        </form>

        <template #footer>
            <span v-if="form.isDirty" class="mr-auto text-xs text-muted">Unsaved changes</span>
            <Button variant="secondary" @click="open = false">Cancel</Button>
            <Button variant="primary" type="submit" form="page-settings" :loading="form.processing">Save settings</Button>
        </template>
    </Drawer>
</template>
