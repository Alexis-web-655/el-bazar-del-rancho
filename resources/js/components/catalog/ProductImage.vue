<script setup lang="ts">
import { ref, watch } from 'vue';

const props = withDefaults(defineProps<{
    src?: string | null;
    alt: string;
    icon?: string;
}>(), {
    src: null,
    icon: 'bi-box-seam',
});

const failed = ref(false);
watch(() => props.src, () => { failed.value = false; });
</script>

<template>
    <div class="product-image d-flex align-items-center justify-content-center w-100 h-100">
        <img v-if="src && !failed" :src="src" :alt="alt" class="w-100 h-100" @error="failed = true">
        <div v-else class="product-image__fallback d-flex flex-column align-items-center gap-2 text-center px-3">
            <i :class="['bi', icon]" aria-hidden="true"></i>
            <span class="small fw-semibold">Imagen próximamente</span>
        </div>
    </div>
</template>

<style scoped>
.product-image {
    overflow: hidden;
    background: linear-gradient(145deg, var(--fondo-azul-suave), var(--fondo-verde-suave));
}

.product-image img {
    object-fit: cover;
}

.product-image__fallback {
    color: var(--azul-petroleo-claro);
}

.product-image__fallback i {
    color: var(--turquesa);
    font-size: clamp(2.5rem, 8vw, 4rem);
}
</style>
