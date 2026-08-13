<script setup lang="ts">
import ProductImage from '@/components/catalog/ProductImage.vue';
import { useCurrency } from '@/composables/useCurrency';
import AppLayout from '@/layouts/AppLayout.vue';
import type { OrderSummary, SharedPageProps } from '@/types/marketplace';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps<{ order: OrderSummary; history: Array<{ previousStatus: string | null; newStatus: string; changedBy: string | null; note: string | null; createdAt: string }> }>();
const page = usePage<SharedPageProps>();
const { formatCurrency } = useCurrency();
const statusForm = useForm({ status: '', note: '' });
const transitions: Record<string, Array<{ value: string; label: string }>> = {
    pending: [{ value: 'confirmed', label: 'Confirmar pedido' }, { value: 'cancelled', label: 'Cancelar' }],
    confirmed: [{ value: 'preparing', label: 'Preparar pedido' }, { value: 'cancelled', label: 'Cancelar' }],
    preparing: [{ value: 'shipped', label: 'Marcar como enviado' }, { value: 'cancelled', label: 'Cancelar' }],
    shipped: [{ value: 'delivered', label: 'Marcar como entregado' }],
};
const updateStatus = (): void => statusForm.patch(`/vendedor/pedidos/${props.order.orderNumber}/estado`, { preserveScroll: true, onSuccess: () => statusForm.reset() });
const formatDate = (date: string): string => new Intl.DateTimeFormat('es-MX', { dateStyle: 'long', timeStyle: 'short' }).format(new Date(date));
</script>

<template>
    <Head :title="order.orderNumber" />
    <AppLayout>
        <section class="py-5"><div class="container"><Link href="/pedidos" class="back small fw-bold"><i class="bi bi-arrow-left me-2"></i>Pedidos</Link><div class="d-flex flex-column flex-md-row justify-content-between gap-3 mt-3"><div><h1 class="fw-bold mb-2">{{ page.props.auth.user?.role === 'buyer' ? 'Detalle de tu compra' : order.orderNumber }}</h1><p class="mb-1">{{ page.props.auth.user?.role === 'buyer' ? `Comprado el ${formatDate(order.placedAt)}` : `Pedido de ${order.buyer}` }}</p><small>{{ order.placedAgo }}</small></div><span class="status align-self-start px-3 py-2 fw-bold">{{ order.statusLabel }}</span></div></div></section>
        <section class="pb-5"><div class="container"><div class="row g-4"><div class="col-12 col-lg-8">
            <div class="panel p-4"><h2 class="fs-4 fw-bold mb-4">Productos</h2><div v-for="item in order.items" :key="item.id" class="item d-flex align-items-center gap-3 py-3"><div class="product-thumbnail flex-shrink-0"><ProductImage :src="item.imageUrl" :alt="item.productName" /></div><div class="flex-grow-1"><Link v-if="item.productSlug" :href="`/productos/${item.productSlug}`" class="product-link fw-bold">{{ item.productName }}</Link><strong v-else class="d-block">{{ item.productName }}</strong><small>{{ item.quantity }} × {{ formatCurrency(item.unitPrice) }}</small></div><strong>{{ formatCurrency(item.subtotal) }}</strong></div><div class="total d-flex justify-content-between pt-4 mt-3"><strong>Total</strong><strong class="fs-4">{{ formatCurrency(order.total) }}</strong></div></div>
            <div class="panel p-4 mt-4"><h2 class="fs-4 fw-bold mb-3">Dirección de entrega</h2><p v-if="order.address" class="mb-0">{{ order.address.recipientName }}<br>{{ order.address.street }} {{ order.address.exteriorNumber }}, {{ order.address.neighborhood }}<br>{{ order.address.municipality }}, {{ order.address.state }}, C.P. {{ order.address.postalCode }}<br>{{ order.address.country }}</p></div>
        </div><aside class="col-12 col-lg-4"><div class="panel p-4"><h2 class="fs-5 fw-bold mb-3">Historial</h2><div v-for="entry in history" :key="entry.createdAt" class="history ps-3 pb-4"><strong class="d-block">{{ entry.newStatus }}</strong><small>{{ entry.changedBy }} · {{ new Date(entry.createdAt).toLocaleString('es-MX') }}</small><p v-if="entry.note" class="small mb-0 mt-1">{{ entry.note }}</p></div></div>
            <form v-if="page.props.auth.user?.role === 'seller' && transitions[order.status]?.length" class="panel p-4 mt-4" novalidate @submit.prevent="updateStatus"><h2 class="fs-5 fw-bold mb-3">Actualizar envío</h2><select v-model="statusForm.status" class="control w-100 p-2 mb-3"><option value="" disabled>Selecciona el siguiente paso</option><option v-for="transition in transitions[order.status]" :key="transition.value" :value="transition.value">{{ transition.label }}</option></select><small v-if="statusForm.errors.status" class="text-danger d-block mb-2">{{ statusForm.errors.status }}</small><textarea v-model="statusForm.note" class="control w-100 p-2 mb-3" placeholder="Nota opcional"></textarea><button class="primary w-100 p-2 border-0 fw-bold" :disabled="!statusForm.status || statusForm.processing">Actualizar</button></form>
        </aside></div></div></section>
    </AppLayout>
</template>

<style scoped>
.back,.product-link { color: var(--turquesa-oscuro); } section:first-of-type p,small,.panel p { color: var(--gris-texto); }.status { background: var(--fondo-naranja-suave); border-radius: 999px; }.panel { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1rem; }.item,.total { border-top: 1px solid var(--gris-medio); }.product-thumbnail { width: 5rem; height: 5rem; border-radius: .7rem; overflow: hidden; }.history { border-left: 2px solid var(--turquesa-claro); }.control { border: 1px solid var(--gris-medio); border-radius: .6rem; }.primary { color: var(--blanco); background: var(--turquesa-oscuro); border-radius: .6rem; }
</style>
