/*
 * "npm run build" reads the files under "input" and writes small copies of them to public/build.
 * أمر البناء يقرأ الملفات المذكورة هنا، ويكتب نسخًا مضغوطة منها في المجلد العام
 */

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/fonts.css', 'resources/js/app.js'],
            // With "npm run dev" the page reloads by itself when a Blade file changes.
            // مع أمر التطوير تتحدث الصفحة وحدها عند تعديل ملف عرض
            refresh: true,
        }),
    ],
    server: {
        watch: {
            // Laravel writes these files itself, so a change there is no reason to reload.
            // هذه الملفات يكتبها لارافيل بنفسه، فلا داعي لتحديث الصفحة عند تغيّرها
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
