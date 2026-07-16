import { createApp, h } from 'vue';
import { createInertiaApp, Link } from '@inertiajs/vue3';
createInertiaApp({ title: (title) => title ? `${title} · Ecom` : 'Ecom', resolve: (name) => import.meta.glob('./Pages/**/*.vue', { eager: true })[`./Pages/${name}.vue`], setup({ el, App, props, plugin }) { createApp({ render: () => h(App, props) }).use(plugin).component('Link', Link).mount(el); } });
