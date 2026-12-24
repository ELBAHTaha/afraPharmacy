import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/filament/admin/theme.css'],
            refresh: true,
            // Fonts are downloaded at build time and served from /build: no third-party font CDN at runtime.
            fonts: [
                bunny('Outfit', {
                    weights: [400, 500, 600, 700, 800],
                    subsets: ['latin', 'latin-ext'],
                    preload: [{ weight: 400 }, { weight: 700 }],
                }),
                bunny('Cairo', {
                    weights: [400, 500, 600, 700, 800],
                    subsets: ['arabic', 'latin'],
                    preload: [{ weight: 400 }, { weight: 700 }],
                }),
                bunny('Norican', {
                    weights: [400],
                    subsets: ['latin'],
                    preload: [{ weight: 400 }],
                }),
                bunny('Caveat', {
                    weights: [600],
                    subsets: ['latin'],
                    preload: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
