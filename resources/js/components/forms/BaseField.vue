<script setup lang="ts">
withDefaults(defineProps<{
    id: string;
    label: string;
    help?: string;
    required?: boolean;
}>(), {
    help: undefined,
    required: false,
});
</script>

<template>
    <div>
        <label :for="id" class="form-label fw-semibold mb-2">
            {{ label }}<span v-if="required" class="field__required ms-1" aria-hidden="true">*</span>
        </label>
        <slot />
        <small v-if="help" class="field__help d-block mt-2">{{ help }}</small>
    </div>
</template>

<style scoped>
.field__required {
    color: var(--rojo);
}

.field__help {
    color: var(--gris-texto);
}

:deep(.field-control) {
    width: 100%;
    min-height: 3rem;
    padding: 0.7rem 0.9rem;
    color: var(--azul-petroleo);
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 0.7rem;
}

:deep(.field-control:focus) {
    border-color: var(--turquesa);
    box-shadow: 0 0 0 0.2rem rgb(26 188 156 / 12%);
    outline: 0;
}
</style>
