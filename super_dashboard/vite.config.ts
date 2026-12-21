import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { fileURLToPath, URL } from 'node:url';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Super Admin dashboard (Vue 3 + Inertia)
                'resources/css/admin.css',
                'resources/js/admin/app.ts',
                // Public agency websites: one script, one stylesheet per theme
                'resources/js/site/main.ts',
                'resources/css/themes/luxe-voyage.css',
                'resources/css/themes/nova-travel.css',
                'resources/css/themes/explore-wild.css',
                'resources/css/themes/atlas-elite.css',
                // Optional brand fonts (loaded only when an agency overrides the theme typography)
                ...['fraunces', 'instrument-serif', 'bricolage-grotesque', 'sora', 'plus-jakarta-sans', 'manrope', 'dm-sans', 'instrument-sans', 'inter'].map((font) => `resources/css/fonts/${font}.css`),
            ],
            refresh: ['resources/views/**', 'routes/**'],
        }),
        vue({
            template: { transformAssetUrls: { base: null, includeAbsolute: false } },
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/js/admin', import.meta.url)),
            '@site': fileURLToPath(new URL('./resources/js/site', import.meta.url)),
        },
    },
    build: {
        // Heavy optional libraries are split into their own lazily-loaded chunks.
        chunkSizeWarningLimit: 700,
    },
    server: {
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
});
