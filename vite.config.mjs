import { defineConfig, loadEnv } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig(({ command, mode }) => {
    const isBuild = command === 'build';
    const env = loadEnv(mode, process.cwd(), '');
    const devPort = Number.parseInt(env.VITE_DEV_PORT || '3000', 10);

    return {
        base: isBuild ? (env.VITE_THEME_BASE || '/wp-content/themes/web/dist/') : '/',
        server: {
            port: Number.isNaN(devPort) ? 3000 : devPort,
            cors: true,
            origin: env.VITE_DEV_ORIGIN || env.MYLABS_LOCAL_URL || 'http://mylabs.test',
        },
        build: {
            manifest: true,
            outDir: 'dist',
            rollupOptions: {
                input: [
                    'resources/js/app.js',
                    'resources/css/app.css',
                    'resources/css/editor-style.css'
                ],
            },
        },
        plugins: [
            tailwindcss(),
        ],
    }
});
