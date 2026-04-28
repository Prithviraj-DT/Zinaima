import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/home.css',
                'resources/css/about.css',
                'resources/css/blog.css',
                'resources/css/services.css',
                'resources/css/contact.css',
                'resources/js/app.js',
                'resources/js/home.js',
                'resources/js/about.js',
                'resources/js/blog.js',
                'resources/js/services.js',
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
