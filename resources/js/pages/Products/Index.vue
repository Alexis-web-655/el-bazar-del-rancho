<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import SectionHeading from '@/components/ui/SectionHeading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Category, Product } from '@/types/marketplace';
import { Head } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps<{
    categories: Category[];
    products: Product[];
    filters: { search: string; category: string; minimumPrice: string | number; maximumPrice: string | number; availability: boolean; sort: string };
}>();

const form = reactive({ ...props.filters });
const activeSearch = computed(() => form.search.trim());
const filteredProducts = computed(() => {
    const search = form.search.trim().toLocaleLowerCase('es-MX');
    const minimum = Number(form.minimumPrice || 0);
    const maximum = form.maximumPrice === '' ? Number.POSITIVE_INFINITY : Number(form.maximumPrice);
    const items = props.products.filter((product) =>
        (!search || `${product.name} ${product.description}`.toLocaleLowerCase('es-MX').includes(search))
        && (!form.category || product.categorySlug === form.category)
        && product.price >= minimum && product.price <= maximum
        && (!form.availability || product.stock > 0),
    );

    return items.sort((a, b) => {
        if (form.sort === 'price-asc') return a.price - b.price;
        if (form.sort === 'price-desc') return b.price - a.price;
        if (form.sort === 'name') return a.name.localeCompare(b.name, 'es-MX');
        return (b.salesCount - a.salesCount) || (b.viewsCount - a.viewsCount);
    });
});

const clearFilters = (): void => {
    Object.assign(form, { search: '', category: '', minimumPrice: '', maximumPrice: '', availability: true, sort: 'popular' });
};
</script>

<template>
    <Head title="Productos" />
    <AppLayout>
        <section class="catalog-header py-5"><div class="container"><SectionHeading tag="h1" eyebrow="Catálogo nacional" title="Encuentra tu próximo producto" description="Los filtros se aplican al instante sin recargar la página." /></div></section>
        <section class="pb-5"><div class="container"><div class="row g-4">
            <aside class="col-12 col-lg-3"><div class="filters p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-4"><h2 class="fs-5 fw-bold mb-0">Filtros</h2><button type="button" class="filters__clear p-0 border-0 bg-transparent fw-semibold" @click="clearFilters">Limpiar</button></div>
                <div class="d-flex flex-column gap-4">
                    <div><label for="catalog-search" class="form-label fw-semibold">Nombre</label><div class="filters__input d-flex align-items-center"><i class="bi bi-search ms-3"></i><input id="catalog-search" v-model="form.search" type="search" class="w-100 p-2 border-0 bg-transparent" placeholder="Buscar producto"></div></div>
                    <div><label for="category" class="form-label fw-semibold">Categoría</label><select id="category" v-model="form.category" class="filters__control w-100 p-2"><option value="">Todas</option><option v-for="item in categories" :key="item.id" :value="item.slug">{{ item.name }}</option></select></div>
                    <div><span class="form-label d-block fw-semibold">Rango de precio</span><div class="row g-2"><div class="col-6"><input v-model="form.minimumPrice" class="filters__control w-100 p-2" inputmode="decimal" placeholder="Mínimo"></div><div class="col-6"><input v-model="form.maximumPrice" class="filters__control w-100 p-2" inputmode="decimal" placeholder="Máximo"></div></div></div>
                    <label class="filters__check d-flex align-items-center gap-2"><input v-model="form.availability" type="checkbox"><span>Solo con existencia</span></label>
                </div>
            </div></aside>
            <div class="col-12 col-lg-9">
                <div v-if="activeSearch" class="search-summary d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3 p-md-4 mb-4">
                    <div><small class="d-block text-uppercase fw-bold mb-1">Búsqueda activa</small><h2 class="fs-4 fw-bold mb-1">Resultados para “{{ activeSearch }}”</h2><p class="mb-0">Encontramos {{ filteredProducts.length }} {{ filteredProducts.length === 1 ? 'producto' : 'productos' }}.</p></div>
                    <button type="button" class="search-summary__clear px-3 py-2 fw-bold" @click="form.search = ''"><i class="bi bi-x-lg me-2"></i>Quitar búsqueda</button>
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4"><p class="mb-0"><strong>{{ filteredProducts.length }}</strong> productos encontrados</p><select v-model="form.sort" class="catalog-sort px-3 py-2"><option value="popular">Más populares</option><option value="price-asc">Menor precio</option><option value="price-desc">Mayor precio</option><option value="name">Nombre</option></select></div>
                <div v-if="filteredProducts.length" class="row g-4"><div v-for="product in filteredProducts" :key="product.id" class="col-12 col-md-6 col-xl-4"><ProductCard :product="product" /></div></div>
                <EmptyState v-else icon="bi-search" :title="activeSearch ? `No encontramos resultados para “${activeSearch}”` : 'No encontramos coincidencias'" description="Modifica o elimina algunos filtros."><button type="button" class="catalog-button px-4 py-2 border-0 fw-bold" @click="clearFilters">Restablecer filtros</button></EmptyState>
            </div>
        </div></div></section>
    </AppLayout>
</template>

<style scoped>
.catalog-header { background: linear-gradient(135deg, var(--fondo-azul-suave), var(--fondo-verde-suave)); }
.filters { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1rem; }
.filters__clear { color: var(--turquesa-oscuro); }
.filters__input, .filters__control, .catalog-sort { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: .65rem; }
.filters__input:focus-within, .filters__control:focus, .catalog-sort:focus { border-color: var(--turquesa); box-shadow: 0 0 0 .2rem rgb(26 188 156 / 12%); outline: 0; }
.filters__input input:focus { outline: 0; }
.filters__check { color: var(--gris-texto); }
.filters__check input { accent-color: var(--turquesa-oscuro); }
.catalog-button { color: var(--blanco); background: var(--turquesa-oscuro); border-radius: .7rem; }
.search-summary { background: var(--fondo-verde-suave); border: 1px solid var(--turquesa-claro); border-radius: 1rem; }.search-summary small { color: var(--turquesa-oscuro); letter-spacing: .08em; }.search-summary p { color: var(--gris-texto); }.search-summary__clear { color: var(--turquesa-oscuro); background: var(--blanco); border: 1px solid var(--turquesa); border-radius: .65rem; }
@media (min-width: 992px) { .filters { position: sticky; top: 9.5rem; } }
</style>
