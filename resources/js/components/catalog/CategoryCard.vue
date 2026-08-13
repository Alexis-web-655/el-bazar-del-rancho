<script setup lang="ts">
import type { Category } from '@/types/marketplace';
import { Link } from '@inertiajs/vue3';

defineProps<{ category: Category }>();
</script>

<template>
    <Link :href="`/productos?categoria=${category.slug}`" class="category-card d-flex align-items-center gap-3 h-100 p-3 p-md-4">
        <span class="category-card__icon d-inline-flex align-items-center justify-content-center flex-shrink-0">
            <i :class="['bi', category.icon]" aria-hidden="true"></i>
        </span>
        <span>
            <span class="d-block fw-bold">{{ category.name }}</span>
            <small class="category-card__description">{{ category.description }}</small>
        </span>
    </Link>
</template>

<style scoped>
.category-card {
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1rem;
    transition: border-color 160ms ease, background-color 160ms ease;
}


.category-card:hover {
    background-color: var(--fondo-verde-suave);
    border-color: var(--turquesa-claro);
}

.category-card__icon {
    width: 3.2rem;
    height: 3.2rem;
    color: var(--turquesa-oscuro);
    background-color: var(--fondo-verde-suave);
    border-radius: 0.9rem;
    font-size: 1.35rem;
}

.category-card__description {
    color: var(--gris-texto);
}
</style>
