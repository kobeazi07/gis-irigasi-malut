import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny, google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/home-static.css',
                'resources/css/dasher.css',
                'resources/css/dashboard-static.css',
                'resources/css/dashboard-survey-static.css',
                'resources/js/dasher.js',
                'resources/js/dashboard-static.js',
                'resources/js/dashboard-survey-static.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
                google('Google Sans Flex', {
                    alias: 'webgis-body',
                    weights: [400, 500, 600, 700],
                    preload: [{ weight: 400 }],
                    optimizedFallbacks: false,
                }),
                google('Space Grotesk', {
                    alias: 'webgis-display',
                    weights: [700],
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    build: {
        license: true,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
