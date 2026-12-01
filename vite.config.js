import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            assets: ['resources/images/**'],
            fonts: [
                bunny('Plus Jakarta Sans', {
                    weights: [400, 500, 600, 700],
                    optimizedFallbacks: false,
                    preload: [
                        { weight: 400 },
                        { weight: 600 },
                    ],
                }),
                bunny('Cormorant Garamond', {
                    weights: [500, 600],
                    styles: ['normal', 'italic'],
                    optimizedFallbacks: false,
                    preload: false,
                }),
                bunny('IBM Plex Mono', {
                    weights: [400, 500],
                    optimizedFallbacks: false,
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
