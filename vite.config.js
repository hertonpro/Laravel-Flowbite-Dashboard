import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Site public (layout components/layouts/public.blade.php)
                'resources/css/style.css',
                'resources/js/script.js',
            ],
            refresh: true,
        }),
    ],
});
