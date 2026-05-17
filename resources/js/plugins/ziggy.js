import { ZiggyVue } from 'ziggy-js';
import { plugin as InertiaPlugin } from '@inertiajs/vue3';

export function setupZiggy(app) {
  app.use(InertiaPlugin);
  app.use(ZiggyVue, Ziggy);
}
