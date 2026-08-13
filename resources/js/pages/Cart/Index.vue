<script setup lang="ts">
import ProductImage from '@/components/catalog/ProductImage.vue';
import QuantitySelector from '@/components/catalog/QuantitySelector.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import AddressForm from '@/components/forms/AddressForm.vue';
import { useCurrency } from '@/composables/useCurrency';
import AppLayout from '@/layouts/AppLayout.vue';
import type { CartItem } from '@/types/marketplace';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useNotifier } from '@/composables/useNotifier';

const props = defineProps<{
    items: Required<CartItem>[];
    addresses: Array<{ id: number; label: string; summary: string; isDefault: boolean }>;
    states: Array<{ id: number; name: string }>;
}>();

const items = ref(props.items.map((item) => ({ ...item })));
const checkout = useForm({ address_id: props.addresses.find((address) => address.isDefault)?.id ?? props.addresses[0]?.id ?? '' });
const { warning } = useNotifier();

const { formatCurrency } = useCurrency();
const subtotal = computed(() => items.value.reduce((total, item) => total + item.product.price * item.quantity, 0));
const shipping = computed(() => 0);
const total = computed(() => subtotal.value + shipping.value);

const removeItem = (productId: number): void => {
    const item = items.value.find((current) => current.product.id === productId);
    if (item) router.delete(`/carrito/articulos/${item.id}`, { preserveScroll: true });
};

const confirmOrder = (): void => {
    if (!checkout.address_id) return warning('Selecciona o registra una dirección de entrega.');
    checkout.post('/pedidos');
};

const updateQuantity = (item: Required<CartItem>, quantity: number): void => {
    item.quantity = quantity;
    router.patch(`/carrito/articulos/${item.id}`, { quantity }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Carrito" />
    <AppLayout>
        <section class="cart-header py-5">
            <div class="container">
                <p class="cart-header__eyebrow text-uppercase fw-bold mb-2">Tu selección</p>
                <h1 class="fw-bold mb-2">Carrito de compras</h1>
                <p class="mb-0">Revisa cantidades y totales antes de generar tu pedido.</p>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <EmptyState v-if="!items.length" icon="bi-bag" title="Tu carrito está vacío" description="Explora el catálogo y agrega los productos que te interesen.">
                    <Link href="/productos" class="cart__primary d-inline-block px-4 py-2 fw-bold">Ver productos</Link>
                </EmptyState>

                <div v-else class="row g-4 align-items-start">
                    <div class="col-12 col-lg-8">
                        <div class="d-flex flex-column gap-3">
                            <article v-for="item in items" :key="item.product.id" class="cart-item p-3 p-md-4">
                                <div class="row g-3 align-items-center">
                                    <div class="col-4 col-md-3">
                                        <div class="cart-item__image"><ProductImage :src="item.product.imageUrl" :alt="item.product.name" /></div>
                                    </div>
                                    <div class="col-8 col-md-4">
                                        <span class="cart-item__category text-uppercase fw-bold">{{ item.product.categoryName }}</span>
                                        <h2 class="fs-5 fw-bold my-1"><Link :href="`/productos/${item.product.slug}`">{{ item.product.name }}</Link></h2>
                                        <span class="cart-item__stock small">{{ item.product.stock }} disponibles</span>
                                    </div>
                                    <div class="col-7 col-md-3">
                                        <QuantitySelector :model-value="item.quantity" :max="item.product.stock" @update:model-value="updateQuantity(item, $event)" />
                                        <small class="d-block mt-2">{{ formatCurrency(item.product.price) }} c/u</small>
                                    </div>
                                    <div class="col-5 col-md-2 text-end">
                                        <strong class="d-block mb-2">{{ formatCurrency(item.product.price * item.quantity) }}</strong>
                                        <button type="button" class="cart-item__remove p-0 border-0 bg-transparent" :aria-label="`Eliminar ${item.product.name}`" @click="removeItem(item.product.id)">
                                            <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Eliminar
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <AddressForm v-if="!addresses.length" :states="states" />
                    </div>

                    <aside class="col-12 col-lg-4">
                        <div class="summary p-4">
                            <h2 class="fs-4 fw-bold mb-4">Resumen del pedido</h2>
                            <div class="d-flex justify-content-between gap-3 mb-3"><span>Subtotal</span><strong>{{ formatCurrency(subtotal) }}</strong></div>
                            <div class="d-flex justify-content-between gap-3 mb-3"><span>Envío</span><strong>{{ shipping === 0 ? 'Sin costo' : formatCurrency(shipping) }}</strong></div>
                            <div class="summary__total d-flex justify-content-between align-items-end gap-3 pt-4 mt-4">
                                <span class="fw-bold">Total</span>
                                <div class="text-end"><strong class="d-block fs-3">{{ formatCurrency(total) }}</strong><small>MXN</small></div>
                            </div>
                            <label for="shipping-address" class="d-block fw-bold mt-4 mb-2">Dirección de entrega</label>
                            <select id="shipping-address" v-model="checkout.address_id" class="summary__select w-100 p-3">
                                <option value="" disabled>Selecciona una dirección</option>
                                <option v-for="address in addresses" :key="address.id" :value="address.id">{{ address.label }} — {{ address.summary }}</option>
                            </select>
                            <small v-if="checkout.errors.address_id" class="d-block text-danger mt-2">{{ checkout.errors.address_id }}</small>
                            <p v-if="!addresses.length" class="summary__note small mt-3 mb-0">Necesitas registrar una dirección antes de confirmar.</p>
                            <button type="button" class="cart__primary w-100 mt-4 px-4 py-3 border-0 fw-bold" :disabled="checkout.processing || !checkout.address_id" @click="confirmOrder">{{ checkout.processing ? 'Generando...' : 'Confirmar pedido' }}</button>
                            <p class="summary__note small text-center mt-3 mb-0"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>El pago se simulará en este proyecto.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.cart-header { background-color: var(--fondo-verde-suave); }
.cart-header h1 { color: var(--azul-petroleo-oscuro); font-size: clamp(2rem, 5vw, 3.5rem); }
.cart-header p:not(.cart-header__eyebrow) { color: var(--gris-texto); }
.cart-header__eyebrow, .cart-item__category { color: var(--turquesa-oscuro); font-size: 0.72rem; letter-spacing: 0.1em; }

.cart-item,
.summary {
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1rem;
}

.cart-item__image { height: 7.5rem; overflow: hidden; border-radius: 0.8rem; }
.cart-item__stock { color: var(--verde-oscuro); }
.cart-item small, .summary span, .summary__note { color: var(--gris-texto); }
.cart-item__remove { color: var(--rojo); font-size: 0.8rem; }

.summary { position: sticky; top: 9.5rem; }
.summary__total { border-top: 1px solid var(--gris-medio); }
.summary__total strong { color: var(--azul-petroleo-oscuro); }
.summary__select { color: var(--azul-petroleo); background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: .7rem; }

.cart__primary {
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
    border-radius: 0.75rem;
}
</style>
