<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(defineProps<{ compact?: boolean }>(), {
    compact: false,
});
</script>

<template>
    <Link href="/" class="brand d-inline-flex align-items-center gap-2" aria-label="Ir al inicio">
        <span class="brand__mark d-inline-flex align-items-center justify-content-center" aria-hidden="true">
            <i class="bi bi-shop-window"></i>
        </span>
        <span v-if="!compact" class="d-flex flex-column">
            <span class="brand__name fw-bold lh-1">El Bazar</span>
            <span class="brand__place text-uppercase">del Rancho</span>
        </span>
    </Link>
</template>

<style scoped>
.brand {
    color: var(--azul-petroleo-oscuro);
}

.brand__mark {
    width: 2.7rem;
    height: 2.7rem;
    color: var(--blanco);
    background: linear-gradient(145deg, var(--turquesa), var(--turquesa-oscuro));
    border-radius: 0.85rem 0.85rem 0.85rem 0.2rem;
    box-shadow: 0 0.45rem 1.2rem rgb(26 188 156 / 24%);
    font-size: 1.25rem;
}

.brand__name {
    font-size: 1.05rem;
}

.brand__place {
    color: var(--gris-texto);
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.12em;
}
</style>
