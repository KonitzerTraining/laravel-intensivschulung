// Vite baut CSS und JavaScript – alles lokal, kein CDN, keine externen Schriften
// → Handbuch 4.4 „Bootstrap lokal über Vite“
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
