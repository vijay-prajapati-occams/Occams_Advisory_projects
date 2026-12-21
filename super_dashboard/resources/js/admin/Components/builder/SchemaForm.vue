<script setup lang="ts">
/**
 * Generic, schema-driven form: renders every field type a SectionDefinition can declare
 * (see App\Sections\Field) and reports server validation errors next to the field they belong to.
 *
 *   <SchemaForm v-model="data" :fields="definition.fields" :errors="errors" path="data"
 *               :agency-id="agency.id" :media="media" :options="options" @media="remember" />
 *
 * `errors` is keyed by Laravel field path ("data.slides.0.cta_url"); `path` is this form's own prefix,
 * which is how nested repeater rows find their errors.
 */
import { Link2 } from '@lucide/vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import RichTextEditor from '@/Components/ui/RichTextEditor.vue';
import Select from '@/Components/ui/Select.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import ImageField from '@/Components/media/ImageField.vue';
import { uniqueId } from '@/lib/utils';
import type { MediaSummary } from '@/types';
import IconSelect from './IconSelect.vue';
import RecordPicker from './RecordPicker.vue';
import RepeaterField from './RepeaterField.vue';
import type { BuilderOptions, FieldDef, MediaMap, SectionData } from './types';

const model = defineModel<SectionData>({ required: true });

const props = defineProps<{
    fields: FieldDef[];
    errors: Record<string, string>;
    /** Laravel path of this object, e.g. "data" or "data.slides.2". */
    path: string;
    agencyId: number;
    media: MediaMap;
    options: BuilderOptions;
}>();

const emit = defineEmits<{ media: [asset: MediaSummary] }>();

const linksId = uniqueId('links');

function set(key: string, value: unknown): void {
    model.value = { ...model.value, [key]: value };
}

const error = (field: FieldDef): string | undefined => props.errors[`${props.path}.${field.key}`] ?? firstChildError(field);

/** List fields report item-level errors ("data.package_ids.3") on the field itself. */
function firstChildError(field: FieldDef): string | undefined {
    if (field.type !== 'packages' && field.type !== 'destinations') return undefined;
    const prefix = `${props.path}.${field.key}.`;
    const key = Object.keys(props.errors).find((candidate) => candidate.startsWith(prefix));
    return key ? props.errors[key] : undefined;
}

/** show_when: every listed sibling must currently hold the given value. */
function visible(field: FieldDef): boolean {
    return Object.entries(field.show_when ?? {}).every(([key, expected]) => String(model.value[key] ?? '') === String(expected));
}

const selectOptions = (field: FieldDef) => Object.entries(field.options ?? {}).map(([value, label]) => ({ value, label }));

/** Icon selects list icon names as both value and label. */
const isIconSelect = (field: FieldDef): boolean => field.key === 'icon' && Object.entries(field.options ?? {}).every(([value, label]) => value === label);

const length = (key: string): number => String(model.value[key] ?? '').length;
const nearLimit = (field: FieldDef): boolean => Boolean(field.max) && length(field.key) >= (field.max as number) * 0.8;

function setNumber(key: string, value: string | number | null | undefined): void {
    set(key, value === '' || value === null || value === undefined || Number.isNaN(Number(value)) ? null : Number(value));
}

const placeholders: Partial<Record<FieldDef['type'], string>> = {
    link: '/packages or https://…',
    video_file: 'https://…/film.mp4',
    video_embed: 'https://www.youtube.com/watch?v=…',
};
</script>

<template>
    <div class="space-y-4">
        <template v-for="field in fields" :key="field.key">
            <template v-if="visible(field)">
                <!-- Repeater: nested rows, each rendered by this same component -->
                <RepeaterField v-if="field.type === 'repeater'" :model-value="model[field.key] ?? []" :field="field" :errors="errors" :path="`${path}.${field.key}`"
                               :agency-id="agencyId" :media="media" :options="options"
                               @update:model-value="set(field.key, $event)" @media="emit('media', $event)" />

                <!-- Toggle: the switch carries its own label -->
                <div v-else-if="field.type === 'toggle'">
                    <Switch :model-value="Boolean(model[field.key])" :label="field.label" :description="field.help" @update:model-value="set(field.key, $event)" />
                    <p v-if="error(field)" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ error(field) }}</p>
                </div>

                <Field v-else :label="field.label" :error="error(field)" :hint="field.help">
                    <template #default="f">
                    <Input v-if="field.type === 'text'" :model-value="model[field.key]" v-bind="f" :maxlength="field.max" @update:model-value="set(field.key, $event ?? '')" />

                    <Textarea v-else-if="field.type === 'textarea'" :model-value="model[field.key]" v-bind="f" :rows="3" :maxlength="field.max" @update:model-value="set(field.key, $event ?? '')" />

                    <RichTextEditor v-else-if="field.type === 'richtext'" :model-value="model[field.key]" :placeholder="field.help ?? 'Write here…'" @update:model-value="set(field.key, $event ?? '')" />

                    <Input v-else-if="field.type === 'link'" :model-value="model[field.key]" v-bind="f" :maxlength="field.max" :placeholder="placeholders.link" :list="linksId"
                           inputmode="url" autocapitalize="off" spellcheck="false" @update:model-value="set(field.key, $event ?? '')">
                        <template #leading><Link2 class="size-4" aria-hidden="true" /></template>
                    </Input>

                    <Input v-else-if="field.type === 'video_file' || field.type === 'video_embed'" :model-value="model[field.key]" v-bind="f" type="url" :maxlength="field.max"
                           :placeholder="placeholders[field.type]" autocapitalize="off" spellcheck="false" @update:model-value="set(field.key, $event ?? '')" />

                    <ImageField v-else-if="field.type === 'image'" :model-value="model[field.key] ?? null" :preview="media[model[field.key]] ?? null" :agency-id="agencyId"
                                :class="error(field) ? 'border-danger' : ''" @update:model-value="set(field.key, $event ?? null)" @change="$event && emit('media', $event)" />

                    <IconSelect v-else-if="field.type === 'select' && isIconSelect(field)" :id="f.id" :model-value="model[field.key]" :options="Object.keys(field.options ?? {})" @update:model-value="set(field.key, $event)" />

                    <Select v-else-if="field.type === 'select'" :model-value="model[field.key]" v-bind="f" :options="selectOptions(field)" @update:model-value="set(field.key, $event)" />

                    <Input v-else-if="field.type === 'number'" :model-value="model[field.key]" v-bind="f" type="number" inputmode="numeric" :min="field.min" :max="field.max" step="1"
                           class="max-w-32" @update:model-value="setNumber(field.key, $event)" />

                    <RecordPicker v-else-if="field.type === 'packages'" :model-value="model[field.key] ?? []" :options="options.packages" noun="package" :invalid="Boolean(error(field))" @update:model-value="set(field.key, $event)" />

                    <RecordPicker v-else-if="field.type === 'destinations'" :model-value="model[field.key] ?? []" :options="options.destinations" noun="destination" :invalid="Boolean(error(field))" @update:model-value="set(field.key, $event)" />

                    <Select v-else-if="field.type === 'destination'" :model-value="model[field.key]" v-bind="f" placeholder="Choose a destination…"
                            :options="options.destinations.map((option) => ({ value: option.id, label: option.available ? option.label : `${option.label} (inactive)` }))"
                            @update:model-value="set(field.key, $event === null || $event === '' ? null : Number($event))" />
                    </template>

                    <template v-if="(field.type === 'text' || field.type === 'textarea') && nearLimit(field)" #action>
                        <span class="text-[11px] tabular-nums" :class="length(field.key) >= (field.max ?? 0) ? 'font-medium text-warning' : 'text-faint'">{{ length(field.key) }} / {{ field.max }}</span>
                    </template>
                </Field>
            </template>
        </template>

        <datalist :id="linksId">
            <option v-for="link in options.links" :key="link.path" :value="link.path">{{ link.label }}</option>
        </datalist>
    </div>
</template>
