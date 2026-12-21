<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Globe, LayoutTemplate, Palette, ShieldCheck } from '@lucide/vue';
import Button from '@/Components/ui/Button.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import { route } from '@/lib/route';

const form = useForm({ email: '', password: '', remember: false });

function submit(): void {
    form.post(route('login.store'), { onFinish: () => form.reset('password') });
}

const points = [
    { icon: Globe, title: 'One engine, many websites', text: 'Every agency site is served from a single platform and a shared package catalogue.' },
    { icon: LayoutTemplate, title: 'Four premium themes', text: 'Switch layouts at any time without losing content, packages or leads.' },
    { icon: Palette, title: 'Brand in minutes', text: 'Logo, colours and destinations in — a complete website out.' },
];
</script>

<template>
    <Head title="Sign in" />

    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
        <!-- Brand panel -->
        <aside class="relative hidden overflow-hidden bg-night p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute -left-40 -top-40 size-[520px] rounded-full bg-brand-500/20 blur-[120px]" />
                <div class="absolute -bottom-52 -right-32 size-[560px] rounded-full bg-info/20 blur-[140px]" />
                <svg class="absolute inset-0 size-full opacity-[0.07]" xmlns="http://www.w3.org/2000/svg">
                    <defs><pattern id="grid" width="48" height="48" patternUnits="userSpaceOnUse"><path d="M48 0H0v48" fill="none" stroke="white" stroke-width="1" /></pattern></defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>

            <div class="relative flex items-center gap-3">
                <span class="inline-grid size-10 place-items-center rounded-[11px] bg-gradient-to-br from-brand-300 to-brand-600 text-night">
                    <svg viewBox="0 0 24 24" class="size-5" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4 21 12 3.4 3.6l-.1 6.5L15 12 3.3 13.9z" /></svg>
                </span>
                <span class="text-[15px] font-semibold tracking-tight">Travel Agency Website Factory</span>
            </div>

            <div class="relative max-w-lg">
                <h1 class="text-[40px] font-semibold leading-[1.08] tracking-tight text-white">Launch a complete travel agency website in minutes.</h1>
                <ul class="mt-10 space-y-6">
                    <li v-for="point in points" :key="point.title" class="flex gap-4">
                        <span class="inline-grid size-10 shrink-0 place-items-center rounded-lg bg-white/[0.06] text-brand-300 ring-1 ring-white/10"><component :is="point.icon" class="size-5" aria-hidden="true" /></span>
                        <span>
                            <span class="block text-[15px] font-medium text-white">{{ point.title }}</span>
                            <span class="mt-0.5 block text-[13.5px] leading-relaxed text-night-text">{{ point.text }}</span>
                        </span>
                    </li>
                </ul>
            </div>

            <p class="relative flex items-center gap-2 text-xs text-night-text"><ShieldCheck class="size-4" aria-hidden="true" /> Access is restricted to authorised administrators.</p>
        </aside>

        <!-- Sign-in form -->
        <main class="flex items-center justify-center bg-canvas px-6 py-12">
            <div class="w-full max-w-sm">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="inline-grid size-10 place-items-center rounded-[11px] bg-gradient-to-br from-brand-300 to-brand-600 text-night">
                        <svg viewBox="0 0 24 24" class="size-5" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4 21 12 3.4 3.6l-.1 6.5L15 12 3.3 13.9z" /></svg>
                    </span>
                    <span class="text-[15px] font-semibold tracking-tight text-ink">Website Factory</span>
                </div>

                <h2 class="text-2xl font-semibold tracking-tight text-ink">Sign in</h2>
                <p class="mt-1.5 text-[13.5px] text-muted">Use your administrator account to continue.</p>

                <form class="mt-8 space-y-5" novalidate @submit.prevent="submit">
                    <Field label="Email" :error="form.errors.email" v-slot="field">
                        <Input v-model="form.email" v-bind="field" type="email" autocomplete="username" autofocus required placeholder="you@company.com" />
                    </Field>
                    <Field label="Password" :error="form.errors.password" v-slot="field">
                        <Input v-model="form.password" v-bind="field" type="password" autocomplete="current-password" required />
                    </Field>
                    <Checkbox v-model="form.remember" label="Keep me signed in on this device" />
                    <Button type="submit" variant="primary" size="lg" block :loading="form.processing">Sign in</Button>
                </form>
            </div>
        </main>
    </div>
</template>
