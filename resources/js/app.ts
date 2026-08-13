import { createInertiaApp } from '@inertiajs/vue3';

const appName =
    import.meta.env.VITE_APP_NAME || 'El Bazar del Rancho';

createInertiaApp({
    title: (title) =>
        title ? `${title} | ${appName}` : appName,
});
