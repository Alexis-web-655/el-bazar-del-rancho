<script setup lang="ts">
import AppFooter from '@/components/layout/AppFooter.vue';
import AppHeader from '@/components/layout/AppHeader.vue';
import { useNotifier } from '@/composables/useNotifier';
import type { SharedPageProps } from '@/types/marketplace';
import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';

const page = usePage<SharedPageProps>();
const notifier = useNotifier();

watch(
    () => page.props.flash,
    (flash) => {
        if (flash.success) notifier.success(flash.success);
        if (flash.warning) notifier.warning(flash.warning);
        if (flash.error) notifier.error(flash.error);
    },
    { immediate: true, deep: true },
);
</script>

<template>
    <div class="app-shell d-flex flex-column min-vh-100">
        <AppHeader />

        <main class="flex-grow-1">
            <slot />
        </main>

        <AppFooter />
    </div>
</template>
