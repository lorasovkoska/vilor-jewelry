import { defineConfig } from 'vite';
import path from 'path';
import { fileURLToPath } from 'url';
import liveReload from 'vite-plugin-live-reload';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const themeRoot = __dirname;

export default defineConfig({
    plugins: [
        liveReload(['**/*.php'], { root: themeRoot, alwaysReload: true }),
    ],
    root: path.resolve(__dirname, 'assets/src'),
    base: './',
    build: {
        outDir: path.resolve(__dirname, 'assets/dist'),
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                main: path.resolve(__dirname, 'assets/src/js/main.js'),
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

