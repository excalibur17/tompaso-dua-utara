import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Menyederhanakan input menjadi dua entry utama (CSS dan JS)
            // Asumsikan resources/css/style.css dan resources/js/script.js diimpor 
            // di dalam app.css atau app.js
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    // Hapus baris 'server' jika ada!
});
