<script setup lang="ts">
/**
 * Package Categories: drag-and-drop ordered taxonomy of the master catalogue, edited in a modal.
 */
import { router, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, GripVertical, Pencil, Plus, RefreshCw, Tags, Trash2 } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import CatalogIcon from '@/Components/catalog/CatalogIcon.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Modal from '@/Components/ui/Modal.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    icon: string | null;
    is_active: boolean;
    packages_count: number;
    published_packages_count: number;
}

const props = defineProps<{ categories: Category[]; icons: string[] }>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));

/* ------------------------------------------------------------------ ordering */

const rows = ref<Category[]>([...props.categories]);
watch(() => props.categories, (value) => (rows.value = [...value]));

const savingOrder = ref(false);

function saveOrder(): void {
    const ids = rows.value.map((row) => row.id);
    if (ids.join() === props.categories.map((row) => row.id).join()) return;

    router.put(route('admin.categories.reorder'), { ids }, {
        preserveScroll: true,
        onStart: () => (savingOrder.value = true),
        onFinish: () => (savingOrder.value = false),
        // Put the list back if the server refused the new order.
        onError: () => (rows.value = [...props.categories]),
    });
}

/* ------------------------------------------------------------------ create / edit */

const open = ref(false);
const editing = ref<Category | null>(null);

type CategoryForm = { name: string; slug: string; description: string | null; icon: string | null; is_active: boolean };

const form = useForm<CategoryForm>({ name: '', slug: '', description: null, icon: null, is_active: true });

const slugify = (value: string): string =>
    value.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 100);

const slugTouched = ref(false);
watch(() => form.name, (name) => {
    if (open.value && !slugTouched.value) form.slug = slugify(name);
});

// A legacy icon that is no longer offered stays selectable for the category that already has it.
const iconOptions = computed(() => (editing.value?.icon && !props.icons.includes(editing.value.icon) ? [editing.value.icon, ...props.icons] : props.icons));

function openForm(category: Category | null): void {
    editing.value = category;
    slugTouched.value = category !== null;
    form.clearErrors();
    form.defaults({
        name: category?.name ?? '',
        slug: category?.slug ?? '',
        description: category?.description ?? null,
        icon: category?.icon ?? null,
        is_active: category?.is_active ?? true,
    });
    form.reset();
    open.value = true;
}

function save(): void {
    const options = { preserveScroll: true, onSuccess: () => (open.value = false) };

    if (editing.value) form.put(route('admin.categories.update', editing.value.id), options);
    else form.post(route('admin.categories.store'), options);
}

function toggleActive(category: Category, active: boolean): void {
    router.put(route('admin.categories.update', category.id), {
        name: category.name, slug: category.slug, description: category.description, icon: category.icon, is_active: active,
    }, { preserveScroll: true });
}

async function destroy(category: Category): Promise<void> {
    if (category.packages_count > 0) {
        const ok = await confirm({
            title: `${category.name} cannot be deleted`,
            message: `${category.packages_count} ${category.packages_count === 1 ? 'package uses' : 'packages use'} this category. Move them to another category first${category.is_active ? ', or deactivate the category to retire it without touching the packages' : ''}.`,
            confirmLabel: category.is_active ? 'Deactivate instead' : 'OK',
            cancelLabel: 'Close',
            tone: category.is_active ? 'danger' : 'default',
        });
        if (ok && category.is_active) toggleActive(category, false);
        return;
    }

    const ok = await confirm({
        title: `Delete ${category.name}?`,
        message: 'No packages use this category. It will be removed from the catalogue.',
        confirmLabel: 'Delete category',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.categories.destroy', category.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Package Categories" :breadcrumbs="[{ label: 'Package Categories' }]">
        <PageHeader title="Package Categories" description="The shared taxonomy for master packages. The order here is the order of the category filter on every agency website.">
            <template #actions>
                <Button v-if="canManage" variant="accent" @click="openForm(null)"><Plus class="size-4" /> Add category</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <div class="flex flex-wrap items-center gap-3 border-b border-line px-5 py-3 text-[13px]">
                <p class="font-medium text-ink">{{ rows.length }} {{ rows.length === 1 ? 'category' : 'categories' }}</p>
                <p v-if="canManage && rows.length > 1" class="text-muted">Drag by the handle, or use the arrows, to reorder. The order saves automatically.</p>
                <span v-if="savingOrder" class="ml-auto text-xs text-muted" role="status">Saving order…</span>
            </div>

            <SortableList v-if="rows.length" v-model="rows" item-key="id" class="divide-y divide-line" @change="saveOrder">
                <template #default="{ item: category, index, isFirst, isLast, moveUp, moveDown }">
                    <div class="flex items-center gap-3 px-3 py-3 transition hover:bg-canvas/70 sm:px-5" :class="!category.is_active && 'bg-canvas/50'">
                        <button v-if="canManage" type="button" data-drag-handle class="inline-grid size-8 shrink-0 cursor-grab place-items-center rounded-md text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${category.name}`">
                            <GripVertical class="size-4" />
                        </button>
                        <span class="hidden w-5 shrink-0 text-right text-xs tabular-nums text-faint sm:block">{{ index + 1 }}</span>
                        <span class="inline-grid size-10 shrink-0 place-items-center rounded-lg bg-canvas text-body ring-1 ring-line" :class="!category.is_active && 'opacity-50'">
                            <CatalogIcon :name="category.icon" class="size-[18px]" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="flex flex-wrap items-center gap-2">
                                <span class="truncate text-sm font-medium text-ink">{{ category.name }}</span>
                                <Badge v-if="!category.is_active" size="sm">Inactive</Badge>
                            </p>
                            <p class="truncate text-xs text-muted"><span class="font-mono">{{ category.slug }}</span><template v-if="category.description"> · {{ category.description }}</template></p>
                        </div>
                        <div class="hidden shrink-0 text-right sm:block">
                            <a v-if="category.packages_count" :href="route('admin.packages.index', { category: category.id })" class="text-[13px] font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">
                                {{ category.packages_count }} {{ category.packages_count === 1 ? 'package' : 'packages' }}
                            </a>
                            <span v-else class="text-[13px] text-muted">No packages</span>
                            <p v-if="category.packages_count && category.published_packages_count !== category.packages_count" class="text-[11px] text-muted">{{ category.published_packages_count }} published</p>
                        </div>
                        <div v-if="canManage" class="flex shrink-0 items-center">
                            <Switch class="mr-2 hidden md:flex" :model-value="category.is_active" :aria-label="`${category.name} is active`" @update:model-value="(value: boolean) => toggleActive(category, value)" />
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move ${category.name} up`" @click="moveUp"><ArrowUp class="size-4" /></button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move ${category.name} down`" @click="moveDown"><ArrowDown class="size-4" /></button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink" :aria-label="`Edit ${category.name}`" @click="openForm(category)"><Pencil class="size-4" /></button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-danger-soft hover:text-danger" :aria-label="`Delete ${category.name}`" @click="destroy(category)"><Trash2 class="size-4" /></button>
                        </div>
                    </div>
                </template>
            </SortableList>

            <EmptyState v-else :icon="Tags" title="No categories yet" description="Categories help travellers filter packages — Honeymoon, Family, Adventure and so on.">
                <Button v-if="canManage" variant="accent" @click="openForm(null)"><Plus class="size-4" /> Add category</Button>
            </EmptyState>
        </div>

        <Modal v-model:open="open" :title="editing ? `Edit ${editing.name}` : 'Add category'" description="Shown as a filter and a label on package cards.">
            <form id="category-form" novalidate class="space-y-5" @submit.prevent="save">
                <div class="grid gap-x-4 gap-y-5 sm:grid-cols-2">
                    <Field label="Name" :error="form.errors.name" required v-slot="f">
                        <Input v-model="form.name" maxlength="80" placeholder="e.g. Honeymoon" v-bind="f" />
                    </Field>
                    <Field label="URL slug" :error="form.errors.slug" :hint="editing ? 'Used in the website category filter.' : 'Generated from the name.'">
                        <template #action>
                            <button v-if="form.name && form.slug !== slugify(form.name)" type="button" class="inline-flex items-center gap-1 text-xs font-medium text-muted transition hover:text-ink" @click="form.slug = slugify(form.name)">
                                <RefreshCw class="size-3" aria-hidden="true" /> Use name
                            </button>
                        </template>
                        <template #default="f">
                            <Input v-model="form.slug" maxlength="100" spellcheck="false" autocapitalize="off" class="font-mono text-[13px]" v-bind="f" @input="slugTouched = true" />
                        </template>
                    </Field>
                </div>
                <Field label="Description" :error="form.errors.description" optional :hint="`${(form.description ?? '').length} / 500`" v-slot="f">
                    <Textarea v-model="form.description" :rows="2" maxlength="500" v-bind="f" />
                </Field>

                <fieldset>
                    <legend class="mb-1.5 flex w-full items-center justify-between text-[13px] font-medium text-ink">
                        <span>Icon <span class="font-normal text-faint">(optional)</span></span>
                        <button v-if="form.icon" type="button" class="text-xs font-medium text-muted hover:text-ink" @click="form.icon = null">Clear</button>
                    </legend>
                    <div class="scroll-slim grid max-h-44 grid-cols-8 gap-1.5 overflow-y-auto rounded-md border border-line bg-canvas p-2 sm:grid-cols-12" role="radiogroup" aria-label="Category icon">
                        <button v-for="icon in iconOptions" :key="icon" type="button" role="radio" :aria-checked="form.icon === icon" :aria-label="icon.replace(/-/g, ' ')" :title="icon.replace(/-/g, ' ')"
                                class="inline-grid aspect-square place-items-center rounded-md text-body transition hover:bg-surface hover:text-ink hover:ring-1 hover:ring-line-strong"
                                :class="form.icon === icon && 'bg-ink text-white hover:bg-ink hover:text-white'" @click="form.icon = icon">
                            <CatalogIcon :name="icon" class="size-4" />
                        </button>
                    </div>
                    <p v-if="form.errors.icon" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors.icon }}</p>
                </fieldset>

                <Switch v-model="form.is_active" label="Active" description="Inactive categories are marked as retired when choosing a category. Packages already in it keep it." />
            </form>
            <template #footer>
                <Button variant="secondary" @click="open = false">Cancel</Button>
                <Button variant="primary" type="submit" form="category-form" :loading="form.processing">{{ editing ? 'Save category' : 'Add category' }}</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
