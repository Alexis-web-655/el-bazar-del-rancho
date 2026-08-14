<script setup lang="ts">
import ProductImage from '@/components/catalog/ProductImage.vue';
import TablePagination from '@/components/tables/TablePagination.vue';
import { useClientTable } from '@/composables/useClientTable';
import { useCurrency } from '@/composables/useCurrency';
import { useNotifier } from '@/composables/useNotifier';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Product, ProductStatus } from '@/types/marketplace';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{ products: Product[] }>();
const { formatCurrency } = useCurrency();
const { confirm } = useNotifier();
const search = ref('');
const status = ref('');
const view = ref<'active' | 'trash'>('active');

const activeProducts = computed(() => props.products.filter((product) => !product.trashed));
const publishedCount = computed(() => activeProducts.value.filter((product) => product.status === 'published').length);
const outOfStockCount = computed(() => activeProducts.value.filter((product) => product.stock === 0).length);

const filtered = computed(() => {
    const term = search.value.trim().toLocaleLowerCase('es-MX');

    return props.products.filter((product) =>
        (view.value === 'trash' ? product.trashed : !product.trashed)
        && (!term || `${product.name} ${product.categoryName}`.toLocaleLowerCase('es-MX').includes(term))
        && (!status.value || product.status === status.value),
    );
});

const table = useClientTable(() => filtered.value, 10);
const statusLabel = (productStatus: ProductStatus): string => ({ published: 'Publicado', draft: 'Borrador', inactive: 'Pausado' })[productStatus];
const inventoryLabel = (stock: number): string => stock === 0 ? 'Agotado' : stock <= 3 ? `${stock} · Inventario bajo` : `${stock} disponibles`;
const remove = (product: Product): void => confirm(
    'Enviar a la papelera',
    `¿Deseas desactivar ${product.name}? Podrás restaurarlo después.`,
    () => router.delete(`/vendedor/productos/${product.slug}`),
);
const restore = (product: Product): void => router.patch(`/vendedor/productos/${product.slug}/restaurar`);
</script>

<template>
    <Head title="Mis productos" />
    <AppLayout>
        <section class="seller-products py-5">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
                <div>
                    <p class="text-uppercase fw-bold mb-2">Panel del vendedor</p>
                    <h1 class="fw-bold mb-1">Mis productos</h1>
                    <span>Corrige información, actualiza existencias, pausa publicaciones o administra tu papelera.</span>
                </div>
                <Link href="/vendedor/productos/crear" class="primary px-4 py-3 fw-bold"><i class="bi bi-plus-lg me-2"></i>Nueva publicación</Link>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4"><article class="summary p-4"><small>Publicaciones activas</small><strong class="d-block fs-3">{{ activeProducts.length }}</strong></article></div>
                    <div class="col-12 col-md-4"><article class="summary p-4"><small>Visibles en catálogo</small><strong class="d-block fs-3">{{ publishedCount }}</strong></article></div>
                    <div class="col-12 col-md-4"><article :class="['summary p-4', { warning: outOfStockCount }]"><small>Productos agotados</small><strong class="d-block fs-3">{{ outOfStockCount }}</strong></article></div>
                </div>

                <div class="view-tabs d-flex gap-2 mb-4">
                    <button :class="{ active: view === 'active' }" @click="view = 'active'"><i class="bi bi-box-seam me-2"></i>Publicaciones</button>
                    <button :class="{ active: view === 'trash' }" @click="view = 'trash'"><i class="bi bi-trash3 me-2"></i>Papelera</button>
                </div>

                <div class="filters row g-3 p-3 p-md-4 mb-4">
                    <div class="col-12 col-md-8">
                        <label class="form-label fw-bold">Buscar producto</label>
                        <div class="control d-flex align-items-center"><i class="bi bi-search ms-3"></i><input v-model="search" class="border-0 bg-transparent w-100 p-2" placeholder="Nombre o categoría"></div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold">Estado de publicación</label>
                        <select v-model="status" class="control w-100 p-2"><option value="">Todos</option><option value="published">Publicado</option><option value="draft">Borrador</option><option value="inactive">Pausado</option></select>
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <div class="table-title p-4"><h2 class="fs-5 fw-bold mb-1">{{ view === 'trash' ? 'Productos en papelera' : 'Tus publicaciones' }}</h2><p class="mb-0">{{ filtered.length }} registros encontrados.</p></div>
                    <div class="table-responsive">
                        <table class="styled-table w-100">
                            <thead><tr><th>Producto</th><th>Precio</th><th>Inventario</th><th>Actividad</th><th>Estado</th><th>Acciones</th></tr></thead>
                            <tbody>
                                <tr v-for="product in table.visibleRows.value" :key="product.id" :class="{ 'out-of-stock': !product.trashed && product.stock === 0 }">
                                    <td><div class="d-flex align-items-center gap-3"><div class="thumb"><ProductImage :src="product.imageUrl" :alt="product.name" /></div><div><strong class="d-block">{{ product.name }}</strong><small>{{ product.categoryName }}</small></div></div></td>
                                    <td>{{ formatCurrency(product.price) }}</td>
                                    <td><span :class="['inventory fw-semibold', { empty: product.stock === 0, low: product.stock > 0 && product.stock <= 3 }]">{{ inventoryLabel(product.stock) }}</span></td>
                                    <td><small class="d-block">{{ product.viewsCount }} visitas</small><small>{{ product.salesCount }} ventas</small></td>
                                    <td><span :class="['status px-2 py-1', `status--${product.trashed ? 'trash' : product.status}`]">{{ product.trashed ? 'En papelera' : statusLabel(product.status) }}</span></td>
                                    <td>
                                        <button v-if="product.trashed" class="restore border-0" @click="restore(product)"><i class="bi bi-arrow-counterclockwise me-1"></i>Restaurar</button>
                                        <div v-else class="actions d-flex flex-wrap gap-2">
                                            <Link :href="`/vendedor/productos/${product.slug}/editar`" class="action"><i class="bi bi-pencil-square me-1"></i>Administrar</Link>
                                            <Link v-if="product.status === 'published'" :href="`/productos/${product.slug}`" class="view-product"><i class="bi bi-eye me-1"></i>Ver</Link>
                                            <button class="delete border-0" @click="remove(product)"><i class="bi bi-trash3 me-1"></i>Papelera</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!table.visibleRows.value.length"><td colspan="6" class="text-center py-5">No hay productos que coincidan con esta consulta.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <TablePagination :page="table.page.value" :pages="table.pages.value" :total="table.rows.value.length" :start="table.start.value" :end="table.end.value" @previous="table.go(table.page.value - 1)" @next="table.go(table.page.value + 1)" @go="table.go" />
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.seller-products { background: var(--fondo-verde-suave); }
.seller-products p, .action, .restore { color: var(--turquesa-oscuro); }
.seller-products span, .table-title p, small { color: var(--gris-texto); }
.primary { color: var(--blanco); background: var(--turquesa-oscuro); border-radius: .75rem; }
.summary, .filters, .panel { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1rem; }
.summary.warning { background: var(--fondo-naranja-suave); border-color: var(--naranja-claro); }
.view-tabs button { padding: .7rem 1rem; color: var(--gris-texto); background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: .65rem; }
.view-tabs button.active { color: var(--blanco); background: var(--turquesa-oscuro); border-color: var(--turquesa-oscuro); }
.table-title { border-bottom: 1px solid var(--gris-medio); }
.control { border: 1px solid var(--gris-medio); border-radius: .65rem; }
.control:focus-within { border-color: var(--turquesa); }
.control input:focus { outline: 0; }
th, td { padding: 1rem; border-bottom: 1px solid var(--gris-medio); vertical-align: middle; white-space: nowrap; }
th { color: var(--gris-texto); background: var(--gris-claro); }
.styled-table tbody tr:nth-child(even) { background: var(--fondo-azul-suave); }
.styled-table tbody tr:hover { background: var(--fondo-verde-suave); }
.styled-table tbody tr.out-of-stock { box-shadow: inset .3rem 0 0 var(--naranja); }
.thumb { width: 4rem; height: 4rem; overflow: hidden; border-radius: .6rem; }
.status { border-radius: 999px; }
.status--published { color: var(--verde-oscuro); background: var(--fondo-verde-suave); }
.status--draft { color: var(--azul-oscuro); background: var(--fondo-azul-suave); }
.status--inactive, .status--trash { color: var(--gris-texto); background: var(--gris-claro); }
.inventory.empty { color: var(--rojo-oscuro); }
.inventory.low { color: var(--naranja-oscuro); }
.action, .view-product, .delete, .restore { padding: .55rem .7rem; background: var(--blanco); border-radius: .55rem; }
.action { border: 1px solid var(--turquesa-claro); }
.view-product { color: var(--azul-oscuro); border: 1px solid var(--azul-claro); }
.delete { color: var(--rojo); border: 1px solid var(--rojo-claro) !important; }
.restore { border: 1px solid var(--turquesa-claro) !important; }
</style>
