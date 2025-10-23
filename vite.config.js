import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: 'localhost', // bisa diganti ke '0.0.0.0' kalau ingin diakses dari jaringan lain
        port: 6660,        // ✅ ubah port ke 6666
    },
});
