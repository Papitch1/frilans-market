import './bootstrap';
import '../css/app.css';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

// Импортируем Ziggy
import { ZiggyVue } from 'ziggy-js';

createInertiaApp({
    title: (title) => `${title} - Фриланс Платформа`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({ render: () => h(App, props) });

        vueApp.use(plugin);
        // Добавляем Ziggy
        vueApp.use(ZiggyVue);

        vueApp.mount(el);
    },
});
