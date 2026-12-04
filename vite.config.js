import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
               laravel({
               input: [
                        'resources/css/app.css',
                        'resources/css/free-audit.css',
                        'resources/css/marketing-agency-in-bahrain.css',
                        'resources/js/app.js',
                        'resources/css/admin.css',
                        'resources/js/admin.js',
                       ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
