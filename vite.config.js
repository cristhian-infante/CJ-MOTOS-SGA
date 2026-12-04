import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';


export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        react(),
        tailwindcss(),
    ],
    server: {
        /*agregado--*/
        // host: '0.0.0.0',  // DESCOMENTAR
        // port: 5173,
        // https: true,
        // hmr: {
        //     host: 'chair-involves-surface-longer.trycloudflare.com',  // <-- URL del túnel
        //     port: 5173,
        //     protocol: 'wss',  // <-- WebSocket seguro
        // },
        /*fin de agredado*/
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
