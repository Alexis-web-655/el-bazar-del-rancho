<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import SectionHeading from '@/components/ui/SectionHeading.vue';
import { categories, products } from '@/data/marketplace';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const searchParams = new URLSearchParams(window.location.search);
const search = ref(searchParams.get('buscar') ?? '');
const category = ref(searchParams.get('categoria') ?? '');
const minimumPrice = ref('');
const maximumPrice = ref('');
const availability = ref('available');
const featuredOnly = ref(searchParams.get('destacados') === '1');
const sort = ref('featured');

const filteredProducts = computed(() => {
    const normalizedSearch = search.value.trim().toLocaleLowerCase('es-MX');
    const minimum = Number(minimumPrice.value) || 0;
    const maximum = Number(maximumPrice.value) || Number.POSITIVE_INFINITY;

    const result = products.filter((product) => {
        const matchesSearch = !normalizedSearch
            || product.name.toLocaleLowerCase('es-MX').includes(normalizedSearch)
            || product.description.toLocaleLowerCase('es-MX').includes(normalizedSearch);
        const matchesCategory = !category.value || product.categorySlug === category.value;
        const matchesPrice = product.price >= minimum && product.price <= maximum;
        const matchesAvailability = availability.value !== 'available' || product.stock > 0;
        const matchesFeatured = !featuredOnly.value || product.featured;

        return matchesSearch && matchesCategory && matchesPrice && matchesAvailability && matchesFeatured;
    });

    return [...result].sort((first, second) => {
        if (sort.value === 'price-asc') return first.price - second.price;
        if (sort.value === 'price-desc') return second.price - first.price;
        if (sort.value === 'name') return first.name.localeCompare(second.name, 'es');
        return Number(second.featured) - Number(first.featured);
    });
});

const clearFilters = (): void => {
    search.value = '';
    category.value = '';
    minimumPrice.value = '';
    maximumPrice.value = '';
    availability.value = 'available';
    featuredOnly.value = false;
    sort.value = 'featured';
};
</script>

<template>
    <Head title="Productos" />
    <AppLayout>
        <section class="catalog-header py-5">
            <div class="container">
                <SectionHeading tag="h1" eyebrow="Catálogo nacional" title="Encuentra tu próximo producto" description="Busca por nombre y combina categorías, rango de precio y disponibilidad." />
            </div>
        </section>

        <section class="pb-5">
            <div class="container">
                <div class="row g-4">
                    <aside class="col-12 col-lg-3">
                        <div class="filters p-3 p-md-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2 class="fs-5 fw-bold mb-0">Filtros</h2>
                                <button type="button" class="filters__clear p-0 border-0 bg-transparent fw-semibold" @click="clearFilters">Limpiar</button>
                            </div>

                            <div class="d-flex flex-column gap-4">
                                <div>
                                    <label for="catalog-search" class="form-label fw-semibold">Nombre</label>
                                    <div class="filters__input d-flex align-items-center">
                                        <i class="bi bi-search ms-3" aria-hidden="true"></i>
                                        <input id="catalog-search" v-model="search" type="search" class="w-100 p-2 border-0 bg-transparent" placeholder="Buscar producto">
                                    </div>
                                </div>

                                <div>
                                    <label for="category" class="form-label fw-semibold">Categoría</label>
                                    <select id="category" v-model="category" class="filters__control w-100 p-2">
                                        <option value="">Todas las categorías</option>
                                        <option v-for="item in categories" :key="item.id" :value="item.slug">{{ item.name }}</option>
                                    </select>
                                </div>

                                <div>
                                    <span class="form-label d-block fw-semibold">Rango de precio</span>
                                    <div class="row g-2">
                                        <div class="col-6"><input v-model="minimumPrice" class="filters__control w-100 p-2" type="number" min="0" placeholder="Mínimo" aria-label="Precio mínimo"></div>
                                        <div class="col-6"><input v-model="maximumPrice" class="filters__control w-100 p-2" type="number" min="0" placeholder="Máximo" aria-label="Precio máximo"></div>
                                    </div>
                                </div>

                                <label class="filters__check d-flex align-items-center gap-2">
                                    <input v-model="availability" type="checkbox" true-value="available" false-value="all">
                                    <span>Solo con existencia</span>
                                </label>

                                <label class="filters__check d-flex align-items-center gap-2">
                                    <input v-model="featuredOnly" type="checkbox">
                                    <span>Solo destacados</span>
                                </label>
                            </div>
                        </div>
                    </aside>

                    <div class="col-12 col-lg-9">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                            <p class="mb-0"><strong>{{ filteredProducts.length }}</strong> productos encontrados</p>
                            <select v-model="sort" class="catalog-sort px-3 py-2" aria-label="Ordenar productos">
                                <option value="featured">Destacados primero</option>
                                <option value="price-asc">Menor precio</option>
                                <option value="price-desc">Mayor precio</option>
                                <option value="name">Nombre</option>
                            </select>
                        </div>

                        <div v-if="filteredProducts.length" class="row g-4">
                            <div v-for="product in filteredProducts" :key="product.id" class="col-12 col-md-6 col-xl-4">
                                <ProductCard :product="product" />
                            </div>
                        </div>
                        <EmptyState v-else icon="bi-search" title="No encontramos coincidencias" description="Modifica o elimina algunos filtros para consultar más productos.">
                            <button type="button" class="catalog-button px-4 py-2 border-0 fw-bold" @click="clearFilters">Restablecer filtros</button>
                        </EmptyState>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.catalog-header {
    background: linear-gradient(135deg, var(--fondo-azul-suave), var(--fondo-verde-suave));
}

.filters {
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1rem;
}

.filters__clear { color: var(--turquesa-oscuro); }

.filters__input,
.filters__control,
.catalog-sort {
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 0.65rem;
}

.filters__input:focus-within,
.filters__control:focus,
.catalog-sort:focus {
    border-color: var(--turquesa);
    box-shadow: 0 0 0 0.2rem rgb(26 188 156 / 12%);
    outline: 0;
}

.filters__input input:focus { outline: 0; }
.filters__check { color: var(--gris-texto); }
.filters__check input { accent-color: var(--turquesa-oscuro); }

.catalog-button {
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
    border-radius: 0.7rem;
}

@media (min-width: 992px) {
    .filters { position: sticky; top: 9.5rem; }
}
</style>
