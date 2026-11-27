import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                // Raleway is the John Tugare brand typeface (LinkedIn banners, decks).
                bunny('Raleway', {
                    weights: [400, 500, 600, 700, 800, 900],
                    styles: ['normal', 'italic'],
                    preload: [{ weight: 900 }, { weight: 500 }],
                    fallbacks: ['ui-sans-serif', 'system-ui', 'Segoe UI', 'sans-serif'],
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
