<script setup lang="ts">
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import { categories } from '@/data/marketplace';
import { reactive } from 'vue';

const form = reactive({
    name: '',
    category: '',
    description: '',
    price: '',
    stock: '',
    status: 'draft',
    featured: false,
    driveUrl: '',
});

const { success } = useNotifier();

const submit = (): void => {
    success('Formulario listo para guardar el producto');
};
</script>

<template>
    <form class="d-flex flex-column gap-4" @submit.prevent="submit">
        <div class="row g-4">
            <div class="col-12 col-md-8">
                <BaseField id="product-name" label="Nombre del producto" required>
                    <input id="product-name" v-model="form.name" class="field-control" type="text" maxlength="150" placeholder="Ej. Audífonos inalámbricos" required>
                </BaseField>
            </div>
            <div class="col-12 col-md-4">
                <BaseField id="product-category" label="Categoría" required>
                    <select id="product-category" v-model="form.category" class="field-control" required>
                        <option value="" disabled>Selecciona una opción</option>
                        <option v-for="category in categories" :key="category.id" :value="category.slug">{{ category.name }}</option>
                    </select>
                </BaseField>
            </div>
        </div>

        <BaseField id="product-description" label="Descripción" help="Explica las características más importantes." required>
            <textarea id="product-description" v-model="form.description" class="field-control" rows="5" maxlength="2000" required></textarea>
        </BaseField>

        <div class="row g-4">
            <div class="col-12 col-md-4">
                <BaseField id="product-price" label="Precio en MXN" required>
                    <div class="input-prefix position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ms-3 fw-bold">$</span>
                        <input id="product-price" v-model="form.price" class="field-control ps-5" type="number" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                </BaseField>
            </div>
            <div class="col-12 col-md-4">
                <BaseField id="product-stock" label="Existencia" required>
                    <input id="product-stock" v-model="form.stock" class="field-control" type="number" min="0" step="1" placeholder="0" required>
                </BaseField>
            </div>
            <div class="col-12 col-md-4">
                <BaseField id="product-status" label="Estado" required>
                    <select id="product-status" v-model="form.status" class="field-control" required>
                        <option value="draft">Borrador</option>
                        <option value="published">Publicado</option>
                        <option value="inactive">Inactivo</option>
                    </select>
                </BaseField>
            </div>
        </div>

        <BaseField id="drive-url" label="Referencia de Google Drive" help="En el video 6 conectaremos esta referencia con el archivo almacenado en Drive.">
            <div class="drive-field d-flex align-items-center">
                <i class="bi bi-google ms-3" aria-hidden="true"></i>
                <input id="drive-url" v-model="form.driveUrl" class="field-control border-0" type="url" placeholder="https://drive.google.com/...">
            </div>
        </BaseField>

        <label class="featured-option d-flex align-items-center gap-3 p-3">
            <input v-model="form.featured" type="checkbox">
            <span><strong class="d-block">Mostrar como destacado</strong><small>El producto aparecerá en la sección principal.</small></span>
        </label>

        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-3 pt-2">
            <button type="button" class="product-form__secondary px-4 py-3 fw-bold">Cancelar</button>
            <button type="submit" class="product-form__primary px-4 py-3 border-0 fw-bold">Guardar producto</button>
        </div>
    </form>
</template>

<style scoped>
.drive-field { border: 1px solid var(--gris-medio); border-radius: 0.7rem; }
.drive-field:focus-within { border-color: var(--turquesa); box-shadow: 0 0 0 0.2rem rgb(26 188 156 / 12%); }
.drive-field i { color: var(--turquesa-oscuro); }
.drive-field :deep(.field-control:focus) { box-shadow: none; }

.featured-option { background-color: var(--fondo-verde-suave); border: 1px solid var(--gris-medio); border-radius: 0.8rem; }
.featured-option input { width: 1.1rem; height: 1.1rem; accent-color: var(--turquesa-oscuro); }
.featured-option small { color: var(--gris-texto); }

.product-form__primary,
.product-form__secondary { border-radius: 0.75rem; }
.product-form__primary { color: var(--blanco); background-color: var(--turquesa-oscuro); }
.product-form__secondary { color: var(--azul-petroleo); background-color: var(--blanco); border: 1px solid var(--gris-medio); }
</style>
