<script setup lang="ts">
/** New custom content page: a title and a unique address. The page starts as a draft and opens in the builder. */
import { useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Modal from '@/Components/ui/Modal.vue';
import { route } from '@/lib/route';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ agencyId: number; host: string | null; reservedSlugs: string[]; takenSlugs: string[] }>();

const form = useForm({ title: '', slug: '' });
/** Until the address is edited by hand it follows the title. */
const slugTouched = ref(false);

const slugify = (value: string): string => value.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80);

watch(() => form.title, (title) => {
    if (!slugTouched.value) form.slug = slugify(title);
});

watch(open, (isOpen) => {
    if (isOpen) {
        form.reset();
        form.clearErrors();
        slugTouched.value = false;
    }
});

/** Instant feedback; the server validates the same rules again. */
const slugProblem = computed(() => {
    const slug = form.slug.trim().toLowerCase();
    if (!slug) return null;
    if (props.reservedSlugs.includes(slug)) return `“${slug}” is reserved by the website and cannot be used.`;
    if (!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug)) return 'Use lowercase letters, numbers and single hyphens only.';
    if (props.takenSlugs.includes(slug)) return 'Another page already uses this address.';
    return null;
});

function submit(): void {
    form.post(route('admin.agencies.pages.store', props.agencyId), { onSuccess: () => (open.value = false) });
}
</script>

<template>
    <Modal v-model:open="open" title="New page" description="Custom pages are built from the same sections as the homepage — for example “Group tours”, “Visa help” or “Our team”." size="sm">
        <form id="create-page" class="space-y-4" @submit.prevent="submit">
            <Field label="Page title" :error="form.errors.title" required v-slot="f">
                <Input v-model="form.title" v-bind="f" maxlength="120" placeholder="Group tours" autofocus />
            </Field>
            <Field label="Address" :error="form.errors.slug ?? slugProblem" hint="Where the page lives on the website. It can be changed later in the page settings." required v-slot="f">
                <Input v-model="form.slug" v-bind="f" maxlength="80" placeholder="group-tours" autocapitalize="off" spellcheck="false" :prefix="`${host ?? 'website'}/`" class="font-mono" @input="slugTouched = true" />
            </Field>
            <p class="rounded-md bg-canvas px-3 py-2.5 text-xs leading-relaxed text-muted">
                The page is created as a <strong class="font-medium text-ink">draft</strong>. Nothing appears on the website until you publish it, and it is not added to any menu automatically.
            </p>
        </form>
        <template #footer>
            <Button variant="secondary" @click="open = false">Cancel</Button>
            <Button variant="primary" type="submit" form="create-page" :loading="form.processing" :disabled="!form.title.trim() || Boolean(slugProblem)">Create &amp; open builder</Button>
        </template>
    </Modal>
</template>
