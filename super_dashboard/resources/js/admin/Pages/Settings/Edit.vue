<script setup lang="ts">
/**
 * Platform Settings: platform-wide defaults, the default lead-notification behaviour and a read-only
 * view of how this installation is configured (values that come from the server environment).
 */
import { useForm } from '@inertiajs/vue3';
import { BellRing, Info, Server } from '@lucide/vue';
import { computed } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import Switch from '@/Components/ui/Switch.vue';
import TagInput from '@/Components/ui/TagInput.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';

interface NotificationDefault {
    enabled: boolean;
    recipients: string[];
}

const props = defineProps<{
    settings: {
        platform_name: string;
        support_email: string | null;
        default_currency: string;
        new_sites_demo: boolean;
        notifications: Record<string, NotificationDefault>;
    };
    currencies: string[];
    events: Array<{ event: string; label: string }>;
    environment: Array<{ group: string; items: Array<{ label: string; value: string; hint?: string; mono?: boolean }> }>;
}>();

const form = useForm({
    platform_name: props.settings.platform_name,
    support_email: props.settings.support_email ?? '',
    default_currency: props.settings.default_currency,
    new_sites_demo: props.settings.new_sites_demo,
    notifications: Object.fromEntries(
        props.events.map(({ event }) => [event, { enabled: props.settings.notifications[event]?.enabled ?? true, recipients: [...(props.settings.notifications[event]?.recipients ?? [])] }]),
    ) as Record<string, NotificationDefault>,
});

const EVENT_HELP: Record<string, string> = {
    inquiry_received: 'Sent when a visitor submits a contact or package inquiry on any website.',
    quotation_requested: 'Sent when a visitor asks for a quotation.',
};

const currencyNames = new Intl.DisplayNames(['en'], { type: 'currency' });
const currencyOptions = computed(() => props.currencies.map((code) => {
    let name: string | undefined;
    try {
        name = currencyNames.of(code);
    } catch { /* unknown to this browser: show the code only */ }
    return { value: code, label: name && name !== code ? `${code} — ${name}` : code };
}));

/** Laravel reports list errors per item ("notifications.x.recipients.1"); show the first one under the field. */
function recipientsError(event: string): string | undefined {
    const prefix = `notifications.${event}.recipients`;
    const errors = form.errors as Record<string, string>;
    return Object.entries(errors).find(([key]) => key === prefix || key.startsWith(`${prefix}.`))?.[1];
}

function submit(): void {
    form.put(route('admin.settings.update'), { preserveScroll: true, onSuccess: () => form.defaults() });
}
</script>

<template>
    <AdminLayout title="Platform Settings" :breadcrumbs="[{ label: 'Platform Settings' }]">
        <PageHeader title="Platform Settings" description="Defaults that apply across the platform. Each website can still be adjusted individually." />

        <div class="grid gap-6 xl:grid-cols-3">
            <form id="settings-form" class="space-y-6 xl:col-span-2" novalidate @submit.prevent="submit">
                <Card title="General">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field label="Platform name" :error="form.errors.platform_name" required v-slot="f" hint="Shown to your team, for example in notification e-mails.">
                            <Input v-model="form.platform_name" v-bind="f" maxlength="80" />
                        </Field>
                        <Field label="Support e-mail" :error="form.errors.support_email" optional v-slot="f" hint="Where admins can ask for help.">
                            <Input v-model="form.support_email" type="email" v-bind="f" maxlength="190" placeholder="support@example.com" spellcheck="false" autocapitalize="none" />
                        </Field>
                    </div>
                </Card>

                <Card title="New websites" description="Starting values for websites created from now on. Existing websites are not changed.">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <Field label="Default currency" :error="form.errors.default_currency" required v-slot="f" hint="Prices on a new website are shown in this currency.">
                            <Select v-model="form.default_currency" :options="currencyOptions" v-bind="f" />
                        </Field>
                        <div>
                            <Switch v-model="form.new_sites_demo" label="Start as demo website" description="Demo websites send “noindex”, so search engines never list them. Switch it off per website when the agency goes live." />
                            <p v-if="form.errors.new_sites_demo" class="mt-2 text-xs font-medium text-danger" role="alert">{{ form.errors.new_sites_demo }}</p>
                        </div>
                    </div>
                </Card>

                <Card :padded="false">
                    <template #header>
                        <div class="flex items-start gap-3">
                            <BellRing class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
                            <div>
                                <h2 class="text-[15px] font-semibold text-ink">Default lead notifications</h2>
                                <p class="mt-0.5 text-[13px] text-muted">Platform-wide behaviour for every website that has no setting of its own. E-mails always go to the agency’s own notification addresses; recipients added here receive a copy.</p>
                            </div>
                        </div>
                    </template>

                    <div class="divide-y divide-line">
                        <div v-for="item in events" :key="item.event" class="grid gap-4 px-5 py-5 md:grid-cols-[minmax(0,260px)_minmax(0,1fr)]">
                            <div>
                                <Switch v-model="form.notifications[item.event].enabled" :label="item.label" :description="EVENT_HELP[item.event]" />
                                <p v-if="(form.errors as Record<string, string>)[`notifications.${item.event}.enabled`]" class="mt-2 text-xs font-medium text-danger" role="alert">{{ (form.errors as Record<string, string>)[`notifications.${item.event}.enabled`] }}</p>
                            </div>
                            <Field label="Extra recipients" :error="recipientsError(item.event)" optional v-slot="f"
                                   :hint="form.notifications[item.event].enabled ? 'Up to 10 e-mail addresses. Press Enter after each one.' : 'Switched off — no e-mail is sent for this event unless a website overrides it.'">
                                <div :class="!form.notifications[item.event].enabled && 'opacity-60'">
                                    <TagInput v-model="form.notifications[item.event].recipients" :id="f.id" :max="10" placeholder="name@example.com" />
                                </div>
                            </Field>
                        </div>
                    </div>
                </Card>

                <div class="flex items-center justify-end gap-3">
                    <span v-if="form.isDirty" class="text-[13px] text-muted">Unsaved changes</span>
                    <Button variant="secondary" :disabled="!form.isDirty || form.processing" @click="form.reset(); form.clearErrors()">Discard</Button>
                    <Button type="submit" variant="primary" :loading="form.processing" :disabled="!form.isDirty">Save settings</Button>
                </div>
            </form>

            <!-- Environment (read-only) -->
            <Card :padded="false" class="self-start">
                <template #header>
                    <div class="flex items-start gap-3">
                        <Server class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
                        <div>
                            <h2 class="text-[15px] font-semibold text-ink">Environment</h2>
                            <p class="mt-0.5 text-[13px] text-muted">How this installation is configured. Read-only.</p>
                        </div>
                    </div>
                </template>

                <div class="divide-y divide-line">
                    <section v-for="group in environment" :key="group.group" class="px-5 py-4">
                        <h3 class="eyebrow mb-3">{{ group.group }}</h3>
                        <dl class="space-y-3 text-[13px]">
                            <div v-for="item in group.items" :key="item.label">
                                <div class="flex items-baseline justify-between gap-4">
                                    <dt class="shrink-0 text-muted">{{ item.label }}</dt>
                                    <dd class="min-w-0 break-words text-right font-medium text-ink" :class="item.mono && 'font-mono text-[12px]'">{{ item.value }}</dd>
                                </div>
                                <p v-if="item.hint" class="mt-0.5 text-right text-[11.5px] leading-snug text-faint">{{ item.hint }}</p>
                            </div>
                        </dl>
                    </section>
                </div>

                <p class="flex items-start gap-2 border-t border-line bg-canvas/60 px-5 py-3 text-xs leading-relaxed text-muted">
                    <Info class="mt-px size-3.5 shrink-0" aria-hidden="true" />
                    These values come from the server’s environment file and can only be changed there, followed by a config cache refresh.
                </p>
            </Card>
        </div>
    </AdminLayout>
</template>
