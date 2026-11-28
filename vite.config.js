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
                // Venture brand fonts, used only inside the Dragon Scale Games and Anee.io cards
                // so those cards match their own websites. Not preloaded: they load on demand.
                bunny('Lilita One', { weights: [400], preload: false, fallbacks: ['system-ui', 'sans-serif'] }),
                bunny('Fredoka', { weights: [400, 500, 600], preload: false, fallbacks: ['system-ui', 'sans-serif'] }),
                bunny('Instrument Sans', { weights: [600, 700], preload: false, fallbacks: ['system-ui', 'sans-serif'] }),
                bunny('Nunito Sans', { weights: [400, 600, 700, 800], preload: false, fallbacks: ['system-ui', 'sans-serif'] }),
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
