<script setup lang="ts">
/**
 * Label + control + hint + error wrapper. The default slot receives `id`, `describedBy`
 * and `invalid` so the control can be wired up accessibly:
 *
 *   <Field label="Agency name" :error="form.errors.name" required v-slot="f">
 *       <Input v-model="form.name" v-bind="f" />
 *   </Field>
 */
import { computed } from 'vue';
import { uniqueId } from '@/lib/utils';

const props = defineProps<{
    label?: string;
    error?: string | null;
    hint?: string;
    required?: boolean;
    optional?: boolean;
    for?: string;
}>();

const id = props.for ?? uniqueId('field');
const describedBy = computed(() => (props.error ? `${id}-error` : props.hint ? `${id}-hint` : undefined));
</script>

<template>
    <div class="min-w-0">
        <div v-if="label || $slots.action" class="mb-1.5 flex items-center justify-between gap-3">
            <label v-if="label" :for="id" class="text-[13px] font-medium text-ink">
                {{ label }}
                <span v-if="required" class="text-brand-600" aria-hidden="true">*</span>
                <span v-if="optional" class="font-normal text-faint">(optional)</span>
            </label>
            <slot name="action" />
        </div>
        <slot :id="id" :aria-describedby="describedBy" :aria-invalid="error ? 'true' : undefined" />
        <p v-if="error" :id="`${id}-error`" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ error }}</p>
        <p v-else-if="hint" :id="`${id}-hint`" class="hint">{{ hint }}</p>
    </div>
</template>
