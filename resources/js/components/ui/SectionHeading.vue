<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
    tag?: 'h1' | 'h2';
}>();
</script>

<template>
    <div class="heading">
        <p v-if="eyebrow" class="heading__eyebrow mb-2 text-uppercase fw-bold">{{ eyebrow }}</p>
        <component :is="tag ?? 'h2'" class="heading__title fw-bold mb-2">{{ title }}</component>
        <p v-if="description" class="heading__description mb-0">{{ description }}</p>
    </div>
</template>

<style scoped>
.heading__eyebrow {
    color: var(--turquesa-oscuro);
    font-size: 0.75rem;
    letter-spacing: 0.12em;
}

.heading__title {
    color: var(--azul-petroleo-oscuro);
    font-size: clamp(1.75rem, 4vw, 2.5rem);
}

.heading__description {
    max-width: 42rem;
    color: var(--gris-texto);
}
</style>
