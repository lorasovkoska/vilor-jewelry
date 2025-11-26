import { defineConfig } from 'vite';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    root: path.resolve(__dirname, 'assets/src'),
    base: './',
    build: {
        outDir: path.resolve(__dirname, 'assets/dist'),
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                main: path.resolve(__dirname, 'assets/src/js/main.js'),
                style: path.resolve(__dirname, 'assets/src/scss/main.scss'),
            },
            output: {
                entryFileNames: 'main.js',
                chunkFileNames: 'chunks/[name]-[hash].js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name.endsWith('.css')) {
                        return 'main.css';
                    }
                    return 'assets/[name].[ext]';
                },
            },
        },
    },
    server: {
        port: 3000,
        strictPort: true,
        cors: true,
    },
});

