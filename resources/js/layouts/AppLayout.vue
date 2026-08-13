<script setup lang="ts">
import AppFooter from '@/components/layout/AppFooter.vue';
import AppHeader from '@/components/layout/AppHeader.vue';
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
