<script setup lang="ts">
defineProps<{ page: number; pages: number; total: number; start: number; end: number }>();
const emit = defineEmits<{ previous: []; next: []; go: [page: number] }>();
</script>

<template>
    <div class="table-pagination d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3">
        <small>Mostrando {{ total ? start + 1 : 0 }}–{{ end }} de {{ total }} registros</small>
        <div class="d-flex align-items-center gap-2">
            <button type="button" :disabled="page === 1" aria-label="Página anterior" @click="emit('previous')"><i class="bi bi-chevron-left"></i></button>
            <button v-for="number in pages" :key="number" type="button" :class="{ active: number === page }" @click="emit('go', number)">{{ number }}</button>
            <button type="button" :disabled="page === pages || pages === 0" aria-label="Página siguiente" @click="emit('next')"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>
</template>

<style scoped>
.table-pagination { border-top: 1px solid var(--gris-medio); }.table-pagination small { color: var(--gris-texto); }.table-pagination button { min-width: 2.3rem; height: 2.3rem; color: var(--azul-petroleo); background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: .55rem; }.table-pagination button:hover:not(:disabled),.table-pagination button.active { color: var(--blanco); background: var(--turquesa-oscuro); border-color: var(--turquesa-oscuro); }.table-pagination button:disabled { opacity: .4; }
</style>
