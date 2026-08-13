<script setup lang="ts">
import AdminNavigation from '@/components/admin/AdminNavigation.vue';
import ProductImage from '@/components/catalog/ProductImage.vue';
import TablePagination from '@/components/tables/TablePagination.vue';
import { useClientTable } from '@/composables/useClientTable';
import { useCurrency } from '@/composables/useCurrency';
import AppLayout from '@/layouts/AppLayout.vue';
import type { OrderSummary, SharedPageProps } from '@/types/marketplace';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{ orders: OrderSummary[] }>();
const pageProps = usePage<SharedPageProps>();
const { formatCurrency } = useCurrency();
const search = ref('');
const year = ref('');
const status = ref('');
const role = computed(() => pageProps.props.auth.user?.role);
const isBuyer = computed(() => role.value === 'buyer');
const years = computed(() => [...new Set(props.orders.map((order) => new Date(order.placedAt).getFullYear()))].sort((a, b) => b - a));
const filtered = computed(() => {
    const term = search.value.trim().toLocaleLowerCase('es-MX');
    return props.orders.filter((order) => {
        const products = order.items?.map((item) => item.productName).join(' ') ?? '';
        const searchable = `${order.orderNumber} ${order.buyer} ${products}`.toLocaleLowerCase('es-MX');
        return (!term || searchable.includes(term))
            && (!year.value || String(new Date(order.placedAt).getFullYear()) === year.value)
            && (!status.value || order.status === status.value);
    });
});
const table = useClientTable(() => filtered.value, 10);
const total = computed(() => filtered.value.reduce((sum, order) => sum + order.total, 0));
const formatDate = (date: string): string => new Intl.DateTimeFormat('es-MX', { dateStyle: 'long' }).format(new Date(date));
</script>

<template>
    <Head title="Pedidos" />
    <AppLayout>
        <section :class="['orders-header py-5', { admin: role === 'admin' }]">
            <div class="container">
                <AdminNavigation v-if="role === 'admin'" />
                <div :class="{ 'mt-5': role === 'admin' }">
                    <p class="eyebrow text-uppercase fw-bold mb-2">{{ role === 'seller' ? 'Ventas' : role === 'admin' ? 'Operaciones' : 'Compras' }}</p>
                    <h1 class="fw-bold mb-2">{{ role === 'seller' ? 'Historial de ventas' : role === 'admin' ? 'Supervisión de pedidos' : 'Mis pedidos' }}</h1>
                    <span>{{ role === 'seller' ? 'Analiza tus ventas por año, estado o comprador.' : role === 'admin' ? 'Consulta las operaciones sin intervenir en el flujo del envío.' : 'Consulta los productos que compraste y su estado actual.' }}</span>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4"><article class="metric p-4"><small>{{ isBuyer ? 'Compras encontradas' : 'Registros filtrados' }}</small><strong class="d-block fs-3">{{ filtered.length }}</strong></article></div>
                    <div class="col-12 col-md-4"><article class="metric p-4"><small>{{ role === 'seller' ? 'Ventas' : isBuyer ? 'Total comprado' : 'Importe' }} en la consulta</small><strong class="d-block fs-3">{{ formatCurrency(total) }}</strong></article></div>
                    <div class="col-12 col-md-4"><article class="metric p-4"><small>Años con actividad</small><strong class="d-block fs-3">{{ years.length }}</strong></article></div>
                </div>

                <div class="filters row g-3 p-3 p-md-4 mb-4">
                    <div class="col-12 col-lg-6"><label class="form-label fw-bold">Buscar</label><div class="control d-flex align-items-center"><i class="bi bi-search ms-3"></i><input v-model="search" class="border-0 bg-transparent w-100 p-2" :placeholder="isBuyer ? 'Nombre del producto' : 'Número de pedido o comprador'"></div></div>
                    <div class="col-6 col-lg-3"><label class="form-label fw-bold">Año</label><select v-model="year" class="control w-100 p-2"><option value="">Todos</option><option v-for="item in years" :key="item" :value="String(item)">{{ item }}</option></select></div>
                    <div class="col-6 col-lg-3"><label class="form-label fw-bold">Estado</label><select v-model="status" class="control w-100 p-2"><option value="">Todos</option><option value="pending">Pendiente</option><option value="confirmed">Confirmado</option><option value="preparing">Preparando</option><option value="shipped">Enviado</option><option value="delivered">Entregado</option><option value="cancelled">Cancelado</option></select></div>
                </div>

                <div v-if="isBuyer" class="d-grid gap-4">
                    <article v-for="order in table.visibleRows.value" :key="order.id" class="buyer-order overflow-hidden">
                        <header class="order-meta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 p-3 p-md-4">
                            <div><span class="d-block fw-bold">Comprado el {{ formatDate(order.placedAt) }}</span><small>{{ order.placedAgo }}</small></div>
                            <span class="status-badge align-self-start px-3 py-2 fw-bold">{{ order.statusLabel }}</span>
                        </header>
                        <div v-for="item in order.items" :key="item.id" class="buyer-product d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 p-md-4">
                            <div class="product-thumbnail flex-shrink-0"><ProductImage :src="item.imageUrl" :alt="item.productName" /></div>
                            <div class="flex-grow-1">
                                <Link v-if="item.productSlug" :href="`/productos/${item.productSlug}`" class="product-link fs-5 fw-bold">{{ item.productName }}</Link>
                                <strong v-else class="d-block fs-5">{{ item.productName }}</strong>
                                <small>{{ item.quantity }} {{ item.quantity === 1 ? 'pieza' : 'piezas' }} × {{ formatCurrency(item.unitPrice) }}</small>
                            </div>
                            <strong class="fs-5">{{ formatCurrency(item.subtotal) }}</strong>
                        </div>
                        <footer class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3 p-md-4">
                            <Link :href="`/pedidos/${order.orderNumber}`" class="detail fw-bold">Ver detalle de la compra <i class="bi bi-arrow-right ms-1"></i></Link>
                            <span>Total: <strong class="fs-5 ms-1">{{ formatCurrency(order.total) }}</strong></span>
                        </footer>
                    </article>
                    <div v-if="!table.visibleRows.value.length" class="empty text-center p-5"><i class="bi bi-bag-x d-block mb-3"></i><p class="mb-0">No hay compras que coincidan con los filtros.</p></div>
                </div>

                <div v-else class="orders-panel overflow-hidden">
                    <div class="table-responsive"><table class="styled-table w-100"><thead><tr><th>Número</th><th>Comprador</th><th>Fecha</th><th>Estado</th><th>Total</th><th></th></tr></thead><tbody><tr v-for="order in table.visibleRows.value" :key="order.id"><td class="fw-bold">{{ order.orderNumber }}</td><td>{{ order.buyer }}</td><td>{{ formatDate(order.placedAt) }}<small class="d-block">{{ order.placedAgo }}</small></td><td><span class="status-badge px-2 py-1">{{ order.statusLabel }}</span></td><td class="fw-bold">{{ formatCurrency(order.total) }}</td><td class="text-end"><Link :href="`/pedidos/${order.orderNumber}`" class="detail fw-bold">Ver detalle</Link></td></tr><tr v-if="!table.visibleRows.value.length"><td colspan="6" class="text-center py-5">No hay pedidos que coincidan con los filtros.</td></tr></tbody></table></div>
                </div>
                <TablePagination :page="table.page.value" :pages="table.pages.value" :total="table.rows.value.length" :start="table.start.value" :end="table.end.value" @previous="table.go(table.page.value - 1)" @next="table.go(table.page.value + 1)" @go="table.go" />
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.orders-header { background: var(--fondo-azul-suave); }.orders-header.admin { background: var(--fondo-morado-suave); }.eyebrow,.detail,.product-link { color: var(--turquesa-oscuro); }.orders-header span,.metric small,th,.order-meta small,.buyer-product small,td small { color: var(--gris-texto); }.metric,.filters,.orders-panel,.buyer-order,.empty { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1rem; }.metric strong { color: var(--azul-petroleo); }.control { border: 1px solid var(--gris-medio); border-radius: .65rem; }.control:focus-within { border-color: var(--turquesa); }.control input:focus { outline: 0; }.order-meta { background: var(--fondo-azul-suave); border-bottom: 1px solid var(--gris-medio); }.buyer-product + .buyer-product { border-top: 1px solid var(--gris-medio); }.buyer-product:hover { background: var(--fondo-verde-suave); }.product-thumbnail { width: 6rem; height: 6rem; border-radius: .75rem; overflow: hidden; }.buyer-order footer { background: var(--gris-claro); border-top: 1px solid var(--gris-medio); }.empty i { color: var(--gris-texto); font-size: 2.5rem; }th,td { padding: 1rem; border-bottom: 1px solid var(--gris-medio); white-space: nowrap; }th { background: var(--gris-claro); }.styled-table tbody tr:nth-child(even) { background: var(--fondo-azul-suave); }.styled-table tbody tr:hover { background: var(--fondo-verde-suave); }.status-badge { background: var(--fondo-naranja-suave); border-radius: 999px; }
</style>
