import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    plugins: [
        laravel({
            input: ['../frontend/css/app.css', '../frontend/js/app.js'],
            refresh: [
                '../frontend/views/**',
                '../frontend/css/**',
                '../frontend/js/**',
            ],
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            alpinejs: path.resolve(__dirname, 'node_modules/alpinejs'),
            lucide: path.resolve(__dirname, 'node_modules/lucide'),
        },
    },
    server: {
        fs: {
            allow: ['..'],
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
