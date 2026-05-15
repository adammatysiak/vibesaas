import { defineConfig } from 'vitest/config';

export default defineConfig({
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    test: {
        include: ['resources/js/**/*.{test,spec}.{ts,tsx}'],
        environment: 'node',
    },
});
