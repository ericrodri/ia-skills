import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    build: {
        // No vaciar public/build al empezar a compilar: en producción, mientras
        // `npm run build` trabajaba, el manifest no existía y todas las
        // páginas daban 500 ("Vite manifest not found"). Así se sigue
        // sirviendo la versión anterior hasta que la nueva está escrita. Los
        // archivos viejos los limpia el deploy (.github/workflows/deploy.yml).
        emptyOutDir: false,
        rolldownOptions: {
            output: {
                // Las librerías, en un archivo aparte. Antes iban dentro de
                // app.js y casi todas las páginas lo importan: tocar una sola
                // cambiaba el nombre de 45 de los 50 archivos y Google los
                // volvía a descargar en cada publicación. Así cambian 2.
                codeSplitting: {
                    groups: [
                        { name: 'vendor', test: /node_modules|vendor[\\/]tightenco|plugin-vue|vite[\\/]preload/ },
                    ],
                },
            },
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/prompt-generator.js', 'resources/js/guides.js', 'resources/js/guide-copy.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
