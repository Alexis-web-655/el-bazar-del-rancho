<script setup lang="ts">
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import type { Category, Product } from '@/types/marketplace';
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = withDefaults(defineProps<{ categories: Category[]; product?: Product | null; sellers?: Array<{ id: number; name: string }> }>(), { product: null, sellers: () => [] });
const { warning } = useNotifier();
const localErrors = ref<Record<string, string>>({});
const previews = ref<string[]>([]);
const form = useForm({
    seller_id: (props.product?.sellerId ?? props.sellers[0]?.id) as number | undefined,
    name: props.product?.name ?? '', category_id: props.product?.categoryId ?? '',
    description: props.product?.description ?? '', price: props.product?.price ?? '',
    stock: props.product?.stock ?? '', status: props.product?.status ?? 'draft', images: [] as File[],
});
const descriptionCount = computed(() => form.description.length);
const limitDescription = (event: Event): void => {
    form.description = (event.target as HTMLTextAreaElement).value.slice(0, 1500);
};
const fieldError = (field: string): string | undefined => localErrors.value[field] || form.errors[field as keyof typeof form.errors];

const selectImages = (event: Event): void => {
    const files = Array.from((event.target as HTMLInputElement).files ?? []);
    localErrors.value.images = '';
    if (files.length > 5) localErrors.value.images = 'Puedes seleccionar un máximo de 5 imágenes.';
    else if (files.some((file) => !['image/jpeg', 'image/png', 'image/webp'].includes(file.type))) localErrors.value.images = 'Sólo se permiten imágenes JPG, PNG o WEBP.';
    else if (files.some((file) => file.size > 5 * 1024 * 1024)) localErrors.value.images = 'Cada imagen puede pesar como máximo 5 MB.';
    form.images = localErrors.value.images ? [] : files;
    previews.value.forEach(URL.revokeObjectURL);
    previews.value = form.images.map(URL.createObjectURL);
};

const validate = (): boolean => {
    localErrors.value = {};
    if (!form.name.trim()) localErrors.value.name = 'Ingresa el nombre del producto.';
    else if (form.name.length > 150) localErrors.value.name = 'El nombre no puede superar 150 caracteres.';
    if (!form.category_id) localErrors.value.category_id = 'Selecciona una categoría.';
    if (!form.description.trim()) localErrors.value.description = 'Ingresa una descripción.';
    else if (descriptionCount.value > 1500) localErrors.value.description = 'La descripción superó el máximo de 1500 caracteres.';
    if (form.price === '' || Number.isNaN(Number(form.price)) || Number(form.price) < 0) localErrors.value.price = 'Ingresa un precio válido.';
    if (form.stock === '' || !Number.isInteger(Number(form.stock)) || Number(form.stock) < 0) localErrors.value.stock = 'Ingresa una existencia válida.';
    if (!props.product && !form.images.length) localErrors.value.images = 'Selecciona al menos una imagen.';
    if (Object.keys(localErrors.value).length) { warning('Revisa los campos marcados antes de guardar.'); return false; }
    return true;
};

const submit = (): void => {
    if (!validate()) return;
    if (props.product) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(`/vendedor/productos/${props.product.slug}`, { preserveScroll: true, forceFormData: true });
    } else form.post('/vendedor/productos', { forceFormData: true });
};
</script>

<template>
    <form class="d-flex flex-column gap-4" novalidate @submit.prevent="submit">
        <BaseField v-if="sellers.length" id="product-seller" label="Vendedor"><select id="product-seller" v-model="form.seller_id" class="field-control"><option v-for="seller in sellers" :key="seller.id" :value="seller.id">{{ seller.name }}</option></select></BaseField>
        <div class="row g-4"><div class="col-12 col-md-8"><BaseField id="product-name" label="Nombre del producto"><input id="product-name" v-model="form.name" :class="['field-control', { 'field-control--error': fieldError('name') }]" type="text" placeholder="Ej. Audífonos inalámbricos"><small v-if="fieldError('name')" class="d-block text-danger mt-2">{{ fieldError('name') }}</small></BaseField></div>
        <div class="col-12 col-md-4"><BaseField id="product-category" label="Categoría"><select id="product-category" v-model="form.category_id" :class="['field-control', { 'field-control--error': fieldError('category_id') }]"><option value="" disabled>Selecciona una opción</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option></select><small v-if="fieldError('category_id')" class="d-block text-danger mt-2">{{ fieldError('category_id') }}</small></BaseField></div></div>
        <BaseField id="product-description" label="Descripción"><div class="textarea-wrap position-relative"><textarea id="product-description" :value="form.description" :class="['field-control pb-4', { 'field-control--error': fieldError('description') }]" rows="5" @input="limitDescription"></textarea><small class="counter position-absolute end-0 bottom-0 me-3 mb-2">{{ descriptionCount }}/1500</small></div><small v-if="fieldError('description')" class="d-block text-danger mt-2">{{ fieldError('description') }}</small></BaseField>
        <div class="row g-4">
            <div class="col-12 col-md-4"><BaseField id="product-price" label="Precio en MXN"><input id="product-price" v-model="form.price" :class="['field-control', { 'field-control--error': fieldError('price') }]" inputmode="decimal" placeholder="0.00"><small v-if="fieldError('price')" class="d-block text-danger mt-2">{{ fieldError('price') }}</small></BaseField></div>
            <div class="col-12 col-md-4"><BaseField id="product-stock" label="Existencia" help="Usa 0 cuando el producto se haya agotado."><input id="product-stock" v-model="form.stock" :class="['field-control', { 'field-control--error': fieldError('stock') }]" inputmode="numeric" placeholder="0"><small v-if="fieldError('stock')" class="d-block text-danger mt-2">{{ fieldError('stock') }}</small></BaseField></div>
            <div class="col-12 col-md-4"><BaseField id="product-status" label="Estado" help="Publicado aparece en el catálogo; Borrador y Pausado permanecen ocultos."><select id="product-status" v-model="form.status" class="field-control"><option value="draft">Borrador</option><option value="published">Publicado</option><option value="inactive">Pausado</option></select></BaseField></div>
        </div>
        <BaseField id="product-images" label="Imágenes" :help="product ? 'Seleccionar archivos nuevos reemplazará todas las imágenes actuales. Máximo 5 MB por imagen.' : 'De 1 a 5 archivos JPG, PNG o WEBP; máximo 5 MB por imagen.'"><div v-if="product?.imageUrls?.length && !previews.length" class="mb-3"><small class="d-block fw-bold mb-2">Imágenes actuales en Google Drive</small><div class="d-flex flex-wrap gap-2"><img v-for="(image, index) in product.imageUrls" :key="image" :src="image" class="preview" :alt="`Imagen actual ${index + 1} de ${product.name}`"></div></div><label for="product-images" :class="['image-picker d-flex flex-column align-items-center p-4 text-center', { 'field-control--error': fieldError('images') }]"><i class="bi bi-images fs-2"></i><strong>{{ product ? 'Reemplazar imágenes' : 'Seleccionar imágenes' }}</strong><span>{{ form.images.length ? `${form.images.length} archivo(s) seleccionado(s)` : 'Haz clic para elegir archivos' }}</span></label><input id="product-images" class="visually-hidden" type="file" accept="image/jpeg,image/png,image/webp" multiple @change="selectImages"><small v-if="fieldError('images')" class="d-block text-danger mt-2">{{ fieldError('images') }}</small><div v-if="previews.length" class="d-flex flex-wrap gap-2 mt-3"><img v-for="preview in previews" :key="preview" :src="preview" class="preview" alt="Vista previa de la nueva imagen"></div></BaseField>
        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-3 pt-2"><button type="button" class="product-form__secondary px-4 py-3 fw-bold" @click="router.visit('/vendedor/productos')">Cancelar</button><button type="submit" class="product-form__primary px-4 py-3 border-0 fw-bold" :disabled="form.processing">{{ form.processing ? 'Guardando...' : product ? 'Guardar cambios' : 'Crear producto' }}</button></div>
    </form>
</template>

<style scoped>
.field-control--error { border-color: var(--rojo) !important; box-shadow: 0 0 0 .15rem rgb(231 76 60 / 12%); }.counter { color: var(--gris-texto); }.image-picker { color: var(--gris-texto); background: var(--fondo-azul-suave); border: 2px dashed var(--gris-medio); border-radius: .8rem; cursor: pointer; }.image-picker:hover { border-color: var(--turquesa); }.image-picker i { color: var(--turquesa-oscuro); }.preview { width: 5rem; height: 5rem; object-fit: cover; border-radius: .6rem; }.product-form__primary,.product-form__secondary{border-radius:.75rem}.product-form__primary{color:var(--blanco);background:var(--turquesa-oscuro)}.product-form__secondary{color:var(--azul-petroleo);background:var(--blanco);border:1px solid var(--gris-medio)}
</style>
