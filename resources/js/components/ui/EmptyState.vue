<script setup lang="ts">
defineProps<{ icon: string; title: string; description: string }>();
</script>

<template>
    <div class="empty-state p-4 p-md-5 text-center">
        <span class="empty-state__icon d-inline-flex align-items-center justify-content-center mb-3">
            <i :class="['bi', icon]" aria-hidden="true"></i>
        </span>
        <h2 class="fs-4 fw-bold mb-2">{{ title }}</h2>
        <p class="mb-0 mx-auto">{{ description }}</p>
        <div v-if="$slots.default" class="mt-4"><slot /></div>
    </div>
</template>

<style scoped>
.empty-state {
    background-color: var(--blanco);
    border: 1px dashed var(--gris-medio);
    border-radius: 1.25rem;
}

.empty-state__icon {
    width: 4rem;
    height: 4rem;
    color: var(--turquesa-oscuro);
    background-color: var(--fondo-verde-suave);
    border-radius: 1.2rem;
    font-size: 1.75rem;
}

.empty-state p {
    max-width: 31rem;
    color: var(--gris-texto);
}
</style>
