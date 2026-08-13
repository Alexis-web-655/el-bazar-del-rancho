<script setup lang="ts">
const props = withDefaults(defineProps<{
    modelValue: number;
    min?: number;
    max?: number;
}>(), {
    min: 1,
    max: 99,
});

const emit = defineEmits<{ 'update:modelValue': [value: number] }>();

const update = (value: number): void => {
    emit('update:modelValue', Math.min(props.max, Math.max(props.min, value)));
};
</script>

<template>
    <div class="quantity d-inline-flex align-items-center">
        <button type="button" aria-label="Disminuir cantidad" :disabled="modelValue <= min" @click="update(modelValue - 1)">
            <i class="bi bi-dash" aria-hidden="true"></i>
        </button>
        <input :value="modelValue" type="number" :min="min" :max="max" aria-label="Cantidad" @input="update(Number(($event.target as HTMLInputElement).value))">
        <button type="button" aria-label="Aumentar cantidad" :disabled="modelValue >= max" @click="update(modelValue + 1)">
            <i class="bi bi-plus" aria-hidden="true"></i>
        </button>
    </div>
</template>

<style scoped>
.quantity {
    overflow: hidden;
    border: 1px solid var(--gris-medio);
    border-radius: 0.7rem;
}

.quantity button,
.quantity input {
    width: 2.5rem;
    height: 2.5rem;
    text-align: center;
    background-color: var(--blanco);
    border: 0;
}

.quantity input {
    border-right: 1px solid var(--gris-medio);
    border-left: 1px solid var(--gris-medio);
    appearance: textfield;
}

.quantity input::-webkit-inner-spin-button {
    appearance: none;
}

.quantity button:hover:not(:disabled) {
    color: var(--turquesa-oscuro);
    background-color: var(--fondo-verde-suave);
}

.quantity button:disabled {
    color: var(--gris-medio);
}
</style>
