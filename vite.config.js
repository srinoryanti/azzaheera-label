import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    build: {
        manifest: 'manifest.json',
        cssCodeSplit: true,
        minify: 'esbuild',
        rollupOptions: {
            output: { manualChunks: { vendor: ['axios', 'bootstrap'] } }
        }
    },
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/chat.js',
            ],
            refresh: true,
        }),
    ],
});
