<script setup lang="ts">
/**
 * Day-wise itinerary builder: unlimited days, drag-and-drop ordering (which renumbers the days),
 * keyboard move up / down, duplicate and delete. Each day carries its own activities, stay,
 * transfers, meals, images and notes.
 */
import { ArrowDown, ArrowUp, ChevronDown, Copy, GripVertical, ListOrdered, Plus, Trash2 } from '@lucide/vue';
import { nextTick, ref } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import TagInput from '@/Components/ui/TagInput.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { uniqueId } from '@/lib/utils';
import GalleryEditor, { type GalleryImage } from './GalleryEditor.vue';

export interface ItineraryDay {
    /** Client-only key so rows keep their identity while being dragged. */
    _key: string;
    id: number | null;
    day_number: number;
    title: string;
    description: string | null;
    activities: string[];
    hotel: string | null;
    transfers: string | null;
    meals: string[];
    notes: string | null;
    media: GalleryImage[];
}

const MEALS = [
    { value: 'breakfast', label: 'Breakfast' },
    { value: 'lunch', label: 'Lunch' },
    { value: 'dinner', label: 'Dinner' },
] as const;

const model = defineModel<ItineraryDay[]>({ required: true });

const props = defineProps<{
    errors?: Record<string, string | undefined>;
    /** Package length, used to hint when the itinerary and the duration disagree. */
    durationDays?: number | null;
    disabled?: boolean;
}>();

const confirm = useConfirm();
const root = ref<HTMLElement>();
/** Keys of expanded days. New / errored days open automatically. */
const open = ref<Set<string>>(new Set(model.value.length <= 2 ? model.value.map((day) => day._key) : model.value.slice(0, 1).map((day) => day._key)));

const isOpen = (day: ItineraryDay): boolean => open.value.has(day._key);

function toggle(day: ItineraryDay): void {
    const next = new Set(open.value);
    next.has(day._key) ? next.delete(day._key) : next.add(day._key);
    open.value = next;
}

function setAll(expanded: boolean): void {
    open.value = new Set(expanded ? model.value.map((day) => day._key) : []);
}

/** Days are numbered by position after every structural change (drag, move, add, duplicate, delete). */
function renumber(days: ItineraryDay[] = model.value): void {
    days.forEach((day, index) => (day.day_number = index + 1));
}

/** SortableList has just emitted the new order; wait until it has flowed back through v-model. */
async function onReorder(): Promise<void> {
    await nextTick();
    renumber();
}

function blank(): ItineraryDay {
    return { _key: uniqueId('day'), id: null, day_number: model.value.length + 1, title: '', description: null, activities: [], hotel: null, transfers: null, meals: [], notes: null, media: [] };
}

async function focusDay(key: string): Promise<void> {
    await nextTick();
    const card = root.value?.querySelector<HTMLElement>(`[data-day="${key}"]`);
    card?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    card?.querySelector<HTMLInputElement>('input[data-day-title]')?.focus({ preventScroll: true });
}

function add(): void {
    const day = blank();
    const next = [...model.value, day];
    renumber(next);
    model.value = next;
    open.value = new Set([...open.value, day._key]);
    focusDay(day._key);
}

function duplicate(index: number): void {
    const source = model.value[index];
    const copy: ItineraryDay = {
        ...source,
        _key: uniqueId('day'),
        id: null,
        activities: [...source.activities],
        meals: [...source.meals],
        media: source.media.map((image) => ({ ...image })),
    };
    const next = [...model.value];
    next.splice(index + 1, 0, copy);
    renumber(next);
    model.value = next;
    open.value = new Set([...open.value, copy._key]);
    focusDay(copy._key);
}

async function remove(index: number): Promise<void> {
    const day = model.value[index];
    const hasContent = Boolean(day.title || day.description || day.activities.length || day.media.length || day.hotel || day.notes);

    if (hasContent) {
        const ok = await confirm({
            title: `Delete day ${day.day_number}?`,
            message: `"${day.title || 'Untitled day'}" and its images will be removed from the itinerary when you save. The remaining days are renumbered.`,
            confirmLabel: 'Delete day',
            tone: 'danger',
        });
        if (!ok) return;
    }

    const next = model.value.filter((_, i) => i !== index);
    renumber(next);
    model.value = next;
}

function toggleMeal(day: ItineraryDay, meal: string, checked: boolean): void {
    const set = new Set(day.meals);
    checked ? set.add(meal) : set.delete(meal);
    day.meals = MEALS.map((option) => option.value).filter((value) => set.has(value));
}

const error = (index: number, field: string): string | undefined => props.errors?.[`itinerary.${index}.${field}`];

function dayHasError(index: number): boolean {
    const prefix = `itinerary.${index}.`;
    return Object.keys(props.errors ?? {}).some((key) => key.startsWith(prefix));
}

/** Called by the editor after a failed save so the offending days are visible. */
function revealErrors(): void {
    const next = new Set(open.value);
    model.value.forEach((day, index) => dayHasError(index) && next.add(day._key));
    open.value = next;
}

defineExpose({ revealErrors });

function summary(day: ItineraryDay): string {
    const parts: string[] = [];
    if (day.activities.length) parts.push(`${day.activities.length} ${day.activities.length === 1 ? 'activity' : 'activities'}`);
    if (day.meals.length) parts.push(day.meals.map((meal) => meal.charAt(0).toUpperCase()).join(' · '));
    if (day.hotel) parts.push(day.hotel);
    if (day.media.length) parts.push(`${day.media.length} ${day.media.length === 1 ? 'image' : 'images'}`);
    return parts.join('  ·  ');
}
</script>

<template>
    <div ref="root">
        <div class="mb-3 flex flex-wrap items-center gap-x-4 gap-y-2">
            <p class="text-[13px] text-muted">
                <span class="font-medium text-ink">{{ model.length }} {{ model.length === 1 ? 'day' : 'days' }}</span>
                <template v-if="durationDays && model.length && model.length !== durationDays">
                    · the package length is {{ durationDays }} {{ durationDays === 1 ? 'day' : 'days' }}
                </template>
            </p>
            <div v-if="model.length > 1" class="ml-auto flex items-center gap-1">
                <Button size="xs" variant="ghost" @click="setAll(true)">Expand all</Button>
                <Button size="xs" variant="ghost" @click="setAll(false)">Collapse all</Button>
            </div>
        </div>

        <SortableList v-if="model.length" v-model="model" item-key="_key" class="space-y-3" @change="onReorder">
            <template #default="{ item: day, index, isFirst, isLast, moveUp, moveDown }">
                <section :data-day="day._key" class="rounded-lg border bg-surface shadow-card transition" :class="dayHasError(index) ? 'border-danger/60' : 'border-line'" :aria-label="`Day ${day.day_number}`">
                    <header class="flex items-center gap-2 px-3 py-2.5">
                        <button type="button" data-drag-handle class="inline-grid size-8 shrink-0 cursor-grab place-items-center rounded-md text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing"
                                :aria-label="`Drag to reorder day ${day.day_number}`" :disabled="disabled">
                            <GripVertical class="size-4" />
                        </button>
                        <button type="button" class="flex min-w-0 flex-1 items-center gap-3 rounded-md py-1 text-left" :aria-expanded="isOpen(day)" :aria-controls="`${day._key}-panel`" @click="toggle(day)">
                            <span class="inline-flex h-7 shrink-0 items-center rounded-md bg-ink px-2 text-[12px] font-semibold tabular-nums text-white">Day {{ day.day_number }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-medium" :class="day.title ? 'text-ink' : 'text-faint'">{{ day.title || 'Untitled day' }}</span>
                                <span v-if="!isOpen(day) && summary(day)" class="block truncate text-xs text-muted">{{ summary(day) }}</span>
                            </span>
                            <span v-if="dayHasError(index)" class="shrink-0 rounded-full bg-danger-soft px-2 py-0.5 text-[11px] font-medium text-danger">Needs attention</span>
                            <ChevronDown class="size-4 shrink-0 text-muted transition-transform" :class="isOpen(day) && 'rotate-180'" aria-hidden="true" />
                        </button>
                        <div v-if="!disabled" class="flex shrink-0 items-center">
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move day ${day.day_number} up`" @click="moveUp">
                                <ArrowUp class="size-4" />
                            </button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move day ${day.day_number} down`" @click="moveDown">
                                <ArrowDown class="size-4" />
                            </button>
                            <button type="button" class="hidden size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink sm:inline-grid" :aria-label="`Duplicate day ${day.day_number}`" title="Duplicate day" @click="duplicate(index)">
                                <Copy class="size-4" />
                            </button>
                            <button type="button" class="hidden size-8 place-items-center rounded-md text-muted transition hover:bg-danger-soft hover:text-danger sm:inline-grid" :aria-label="`Delete day ${day.day_number}`" title="Delete day" @click="remove(index)">
                                <Trash2 class="size-4" />
                            </button>
                        </div>
                    </header>

                    <div v-show="isOpen(day)" :id="`${day._key}-panel`" class="space-y-4 border-t border-line px-4 py-4 sm:px-5">
                        <div class="grid gap-4 sm:grid-cols-[7rem_1fr]">
                            <Field label="Day number" :error="error(index, 'day_number')" required v-slot="f">
                                <Input v-model="day.day_number" type="number" min="1" max="365" inputmode="numeric" :disabled="disabled" v-bind="f" />
                            </Field>
                            <Field label="Title" :error="error(index, 'title')" required v-slot="f">
                                <Input v-model="day.title" data-day-title maxlength="200" placeholder="e.g. Arrival, marina cruise and welcome dinner" :disabled="disabled" v-bind="f" />
                            </Field>
                        </div>

                        <Field label="Detailed description" :error="error(index, 'description')" hint="What happens through the day, in the order it happens." v-slot="f">
                            <Textarea v-model="day.description" :rows="4" maxlength="6000" :disabled="disabled" v-bind="f" />
                        </Field>

                        <Field label="Activities" :error="error(index, 'activities')" hint="Press Enter after each activity." v-slot="f">
                            <TagInput v-model="day.activities" :id="f.id" :max="20" placeholder="e.g. Desert safari" />
                        </Field>

                        <div class="grid gap-4 md:grid-cols-2">
                            <Field label="Hotel / overnight stay" :error="error(index, 'hotel')" v-slot="f">
                                <Input v-model="day.hotel" maxlength="200" placeholder="e.g. 4-star hotel in Downtown Dubai" :disabled="disabled" v-bind="f" />
                            </Field>
                            <Field label="Transfers" :error="error(index, 'transfers')" v-slot="f">
                                <Input v-model="day.transfers" maxlength="500" placeholder="e.g. Private airport pick-up" :disabled="disabled" v-bind="f" />
                            </Field>
                        </div>

                        <fieldset>
                            <legend class="mb-2 text-[13px] font-medium text-ink">Meals included</legend>
                            <div class="flex flex-wrap gap-x-6 gap-y-2">
                                <Checkbox v-for="meal in MEALS" :key="meal.value" :model-value="day.meals.includes(meal.value)" :label="meal.label" :disabled="disabled"
                                          @update:model-value="(checked: boolean) => toggleMeal(day, meal.value, checked)" />
                            </div>
                            <p v-if="error(index, 'meals')" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ error(index, 'meals') }}</p>
                        </fieldset>

                        <div>
                            <p class="mb-2 text-[13px] font-medium text-ink">Day images</p>
                            <GalleryEditor v-model="day.media" compact :max="12" add-label="Add day images" :noun="`day ${day.day_number} image`" :errors="errors" :error-key="`itinerary.${index}.media`" :disabled="disabled" />
                        </div>

                        <Field label="Important notes" :error="error(index, 'notes')" hint="Shown as “Good to know” under the day." v-slot="f">
                            <Textarea v-model="day.notes" :rows="2" maxlength="2000" placeholder="e.g. Modest dress is required for the mosque visit." :disabled="disabled" v-bind="f" />
                        </Field>

                        <div v-if="!disabled" class="flex flex-wrap items-center gap-2 border-t border-line pt-3 sm:hidden">
                            <Button size="xs" variant="secondary" @click="duplicate(index)"><Copy class="size-3.5" /> Duplicate day</Button>
                            <Button size="xs" variant="ghost" class="text-danger" @click="remove(index)"><Trash2 class="size-3.5" /> Delete day</Button>
                        </div>
                    </div>
                </section>
            </template>
        </SortableList>

        <div v-else class="grid place-items-center rounded-lg border border-dashed border-line-strong bg-canvas px-4 py-12 text-center">
            <div>
                <ListOrdered class="mx-auto size-6 text-muted" aria-hidden="true" />
                <p class="mt-2 text-sm font-medium text-ink">No itinerary yet</p>
                <p class="mx-auto mt-0.5 max-w-sm text-[13px] text-muted">Build the trip day by day. Days can be dragged into a new order at any time — they are renumbered automatically.</p>
            </div>
        </div>

        <Button v-if="!disabled" class="mt-3" variant="secondary" @click="add"><Plus class="size-4" /> Add day</Button>
    </div>
</template>
