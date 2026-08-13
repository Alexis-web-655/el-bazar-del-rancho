<script setup lang="ts">
import AdminNavigation from '@/components/admin/AdminNavigation.vue';
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Category } from '@/types/marketplace';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{ categories: Category[] }>();
const iconGroups = [
    { name: 'Tecnología', icon: 'bi-cpu', icons: ['bi-tv','bi-laptop','bi-phone','bi-tablet','bi-headphones','bi-camera','bi-speaker','bi-controller','bi-dpad','bi-joystick'] },
    { name: 'Hogar y estilo', icon: 'bi-house', icons: ['bi-house','bi-lamp','bi-cup-hot','bi-basket','bi-bag','bi-handbag','bi-watch','bi-gem','bi-gift','bi-stars'] },
    { name: 'Deporte y transporte', icon: 'bi-bicycle', icons: ['bi-bicycle','bi-trophy','bi-dribbble','bi-heart-pulse','bi-car-front','bi-truck','bi-tools','bi-fuel-pump','bi-backpack'] },
    { name: 'Cultura y naturaleza', icon: 'bi-book', icons: ['bi-book','bi-journal-bookmark','bi-pencil','bi-music-note-beamed','bi-palette','bi-film','bi-camera-reels','bi-flower1','bi-tree','bi-paw'] },
    { name: 'Comercio y otros', icon: 'bi-shop', icons: ['bi-grid','bi-briefcase','bi-box-seam','bi-shop','bi-cart','bi-tag'] },
];
const activeCategories = computed(() => props.categories.filter((category) => !category.trashed));
const trashedCategories = computed(() => props.categories.filter((category) => category.trashed));
const editingId = ref<number | null>(null);
const openGroup = ref<string | null>('Tecnología');
const localErrors = ref<Record<string, string>>({});
const { warning, confirm } = useNotifier();
const form = useForm({ name: '', description: '', icon: 'bi-grid', is_active: true });
const descriptionCount = computed(() => form.description.length);
const displayedPosition = computed(() => props.categories.find((item) => item.id === editingId.value)?.position ?? activeCategories.value.length + 1);
const limitDescription = (event: Event): void => { form.description = (event.target as HTMLTextAreaElement).value.slice(0, 1000); };
const edit = (category: Category): void => { editingId.value = category.id; form.defaults({ name: category.name, description: category.description, icon: category.icon, is_active: category.isActive ?? true }); form.reset(); localErrors.value = {}; };
const cancel = (): void => { editingId.value = null; form.defaults({ name: '', description: '', icon: 'bi-grid', is_active: true }); form.reset(); localErrors.value = {}; };
const submit = (): void => {
    localErrors.value = {};
    if (!form.name.trim()) localErrors.value.name = 'Ingresa el nombre de la categoría.';
    if (Object.keys(localErrors.value).length) return warning('Revisa los campos marcados antes de guardar.');
    const category = props.categories.find((item) => item.id === editingId.value);
    if (category) form.put(`/administracion/categorias/${category.slug}`, { onSuccess: cancel }); else form.post('/administracion/categorias', { onSuccess: cancel });
};
const remove = (category: Category): void => confirm('Enviar a la papelera', `¿Deseas enviar ${category.name} a la papelera?`, () => router.delete(`/administracion/categorias/${category.slug}`));
const restore = (category: Category): void => router.patch(`/administracion/categorias/${category.slug}/restaurar`);
</script>

<template><Head title="Administrar categorías"/><AppLayout>
    <section class="admin-header py-5"><div class="container"><AdminNavigation/><div class="mt-5"><p class="eyebrow text-uppercase fw-bold mb-2">Catálogo</p><h1 class="fw-bold mb-1">Administrar categorías</h1><p class="mb-0">Crea, edita y recupera categorías sin mezclar los registros eliminados.</p></div></div></section>
    <section class="py-5"><div class="container"><div class="row g-4">
        <div class="col-12 col-xl-5"><form class="panel p-4 d-flex flex-column gap-3" novalidate @submit.prevent="submit"><h2 class="fs-4 fw-bold">{{editingId?'Editar categoría seleccionada':'Nueva categoría'}}</h2>
            <BaseField id="category-name" label="Nombre"><input id="category-name" v-model="form.name" :class="['field-control',{invalid:localErrors.name}]" type="text"><small v-if="localErrors.name" class="text-danger">{{localErrors.name}}</small><small class="d-block mt-2">La URL se genera automáticamente a partir del nombre.</small></BaseField>
            <BaseField id="category-description" label="Descripción"><div class="position-relative"><textarea id="category-description" :value="form.description" class="field-control pb-4" rows="5" @input="limitDescription"></textarea><small class="counter position-absolute end-0 bottom-0 me-3 mb-2">{{descriptionCount}}/1000</small></div></BaseField>
            <div><span class="d-block fw-semibold mb-2">Icono de la categoría</span><div class="icon-accordion d-flex flex-column gap-2"><section v-for="group in iconGroups" :key="group.name"><button type="button" :class="['icon-group d-flex align-items-center w-100 gap-2 p-3',{active:openGroup===group.name}]" @click="openGroup=openGroup===group.name?null:group.name"><i :class="['bi',group.icon]"></i><strong>{{group.name}}</strong><i :class="['bi ms-auto',openGroup===group.name?'bi-chevron-up':'bi-chevron-down']"></i></button><div v-if="openGroup===group.name" class="icon-grid d-grid gap-2 p-3"><button v-for="icon in group.icons" :key="icon" type="button" :class="['icon-option p-3',{active:form.icon===icon}]" :aria-label="`Seleccionar ${icon}`" @click="form.icon=icon"><i :class="['bi',icon]"></i></button></div></section></div></div>
            <BaseField id="category-position" label="Posición automática" help="Se asigna según el orden de creación y no puede modificarse manualmente."><input id="category-position" :value="displayedPosition" class="field-control" type="text" disabled></BaseField>
            <label class="d-flex gap-2"><input v-model="form.is_active" type="checkbox">Categoría activa</label><div class="d-flex gap-2"><button class="primary flex-grow-1 p-2 border-0 fw-bold">Guardar</button><button v-if="editingId" type="button" class="secondary p-2" @click="cancel">Cancelar</button></div>
        </form></div>
        <div class="col-12 col-xl-7 d-flex flex-column gap-4"><section class="panel overflow-hidden"><div class="table-title p-3 p-md-4"><h2 class="fs-5 fw-bold mb-1">Categorías disponibles</h2><p class="mb-0">Registros activos e inactivos dentro del catálogo.</p></div><div class="table-responsive"><table class="styled-table w-100"><thead><tr><th>Categoría</th><th>Productos</th><th>Estado</th><th></th></tr></thead><tbody><tr v-for="category in activeCategories" :key="category.id" :class="{'editing-row':editingId===category.id}"><td><i :class="['bi',category.icon,'me-2']"></i><strong>{{category.name}}</strong><small v-if="editingId===category.id" class="editing-label d-block mt-1">Editando esta fila</small></td><td>{{category.productsCount}}</td><td>{{category.isActive?'Activa':'Inactiva'}}</td><td class="text-end"><button class="link-button" @click="edit(category)">Editar</button><button class="delete ms-2" @click="remove(category)">Papelera</button></td></tr></tbody></table></div></section>
            <section class="trash-panel overflow-hidden"><div class="trash-title d-flex align-items-center gap-3 p-3 p-md-4"><i class="bi bi-trash3 fs-4"></i><div><h2 class="fs-5 fw-bold mb-1">Papelera</h2><p class="mb-0">{{trashedCategories.length}} registros disponibles para restaurar.</p></div></div><div v-if="trashedCategories.length" class="table-responsive"><table class="styled-table w-100"><thead><tr><th>Categoría eliminada</th><th>Productos</th><th></th></tr></thead><tbody><tr v-for="category in trashedCategories" :key="category.id"><td><i :class="['bi',category.icon,'me-2']"></i>{{category.name}}</td><td>{{category.productsCount}}</td><td class="text-end"><button class="restore" @click="restore(category)">Restaurar</button></td></tr></tbody></table></div><p v-else class="empty-trash p-4 mb-0">La papelera está vacía.</p></section>
        </div>
    </div></div></section>
</AppLayout></template>

<style scoped>
.admin-header{background:var(--fondo-morado-suave)}.admin-header p,.counter,.table-title p,.trash-title p,.empty-trash,small{color:var(--gris-texto)}.eyebrow,.link-button{color:var(--morado-oscuro)}.panel,.trash-panel{background:var(--blanco);border:1px solid var(--gris-medio);border-radius:1rem}.trash-panel{border-color:var(--rojo-claro)}.trash-title{background:var(--fondo-rojo-suave);border-bottom:1px solid var(--rojo-claro)}.trash-title i,.delete{color:var(--rojo)}.table-title{border-bottom:1px solid var(--gris-medio)}th,td{padding:1rem;border-bottom:1px solid var(--gris-medio);white-space:nowrap}th{color:var(--gris-texto);background:var(--gris-claro)}.styled-table tbody tr:nth-child(even){background:var(--fondo-azul-suave)}.styled-table tbody tr:hover{background:var(--fondo-verde-suave)}.primary{color:var(--blanco);background:var(--morado-oscuro);border-radius:.6rem}.secondary{background:var(--blanco);border:1px solid var(--gris-medio);border-radius:.6rem}.link-button,.delete,.restore{background:transparent;border:0}.restore{color:var(--verde-oscuro)}input[type=checkbox]{accent-color:var(--morado-oscuro)}.invalid{border-color:var(--rojo)!important}.icon-accordion section{border:1px solid var(--gris-medio);border-radius:.7rem;overflow:hidden}.icon-group{color:var(--azul-petroleo);background:var(--gris-claro);border:0}.icon-group.active{color:var(--morado-oscuro);background:var(--fondo-morado-suave)}.icon-grid{grid-template-columns:repeat(5,1fr)}.icon-option{background:var(--blanco);border:1px solid var(--gris-medio);border-radius:.6rem}.icon-option:hover{border-color:var(--morado-claro)}.icon-option.active{color:var(--blanco);background:var(--morado-oscuro);border-color:var(--morado-oscuro)}.editing-row{background:var(--fondo-morado-suave)!important;box-shadow:inset .3rem 0 var(--morado)}.editing-label{color:var(--morado-oscuro)}
</style>
