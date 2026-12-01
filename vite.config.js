import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

/*
 * Only the auth layout (resources/views/layouts/app.blade.php) uses @vite.
 * The storefront is served from static files in public/assets; its Tailwind
 * stylesheet is built with `npm run css:build` (see resources/css/site.css).
 */
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
