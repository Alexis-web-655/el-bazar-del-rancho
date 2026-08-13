<script setup lang="ts">
import ProductImage from '@/components/catalog/ProductImage.vue';
import QuantitySelector from '@/components/catalog/QuantitySelector.vue';
import { useCurrency } from '@/composables/useCurrency';
import { useNotifier } from '@/composables/useNotifier';
import { products } from '@/data/marketplace';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{ slug: string }>();
const product = computed(() => products.find((item) => item.slug === props.slug) ?? products[0]);
const quantity = ref(1);
const { formatCurrency } = useCurrency();
const { success } = useNotifier();

const addToCart = (): void => {
    success(`${quantity.value} producto(s) agregado(s) al carrito`);
};
</script>

<template>
    <Head :title="product.name" />
    <AppLayout>
        <div class="container py-4 py-md-5">
            <nav class="breadcrumb-nav d-flex flex-wrap gap-2 mb-4 small" aria-label="Ruta de navegación">
                <Link href="/">Inicio</Link><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <Link href="/productos">Productos</Link><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span>{{ product.name }}</span>
            </nav>

            <div class="row g-4 g-xl-5">
                <div class="col-12 col-lg-6">
                    <div class="product-detail__image">
                        <ProductImage :src="product.imageUrl" :alt="product.name" />
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="product-detail__content">
                        <span class="product-detail__category d-inline-block text-uppercase fw-bold mb-3">{{ product.categoryName }}</span>
                        <h1 class="product-detail__title fw-bold mb-3">{{ product.name }}</h1>
                        <p class="product-detail__price fw-bold mb-1">{{ formatCurrency(product.price) }}</p>
                        <p class="product-detail__currency mb-4">Precio expresado en pesos mexicanos</p>

                        <p class="product-detail__description fs-5 mb-4">{{ product.description }}</p>

                        <div class="product-detail__meta d-flex flex-column gap-3 p-3 p-md-4 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-box-seam" aria-hidden="true"></i>
                                <div><strong class="d-block">Existencia</strong><span>{{ product.stock }} unidades disponibles</span></div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-shop" aria-hidden="true"></i>
                                <div><strong class="d-block">Vendido por</strong><span>{{ product.seller }}</span></div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                <div><strong class="d-block">Ubicación</strong><span>{{ product.location }}</span></div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                            <QuantitySelector v-model="quantity" :max="product.stock" />
                            <button type="button" class="product-detail__button flex-grow-1 px-4 py-3 border-0 fw-bold" @click="addToCart">
                                <i class="bi bi-bag-plus me-2" aria-hidden="true"></i>Agregar al carrito
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.breadcrumb-nav { color: var(--gris-texto); }
.breadcrumb-nav a:hover { color: var(--turquesa-oscuro); }
.breadcrumb-nav i { font-size: 0.7rem; }

.product-detail__image {
    height: clamp(22rem, 55vw, 36rem);
    overflow: hidden;
    border: 1px solid var(--gris-medio);
    border-radius: 1.4rem;
}

.product-detail__category {
    color: var(--turquesa-oscuro);
    font-size: 0.75rem;
    letter-spacing: 0.12em;
}

.product-detail__title {
    color: var(--azul-petroleo-oscuro);
    font-size: clamp(2.25rem, 6vw, 4rem);
    line-height: 1;
}

.product-detail__price {
    color: var(--azul-petroleo-oscuro);
    font-size: 2rem;
}

.product-detail__currency,
.product-detail__description,
.product-detail__meta span { color: var(--gris-texto); }

.product-detail__meta {
    background-color: var(--fondo-azul-suave);
    border-radius: 1rem;
}

.product-detail__meta i {
    color: var(--turquesa-oscuro);
    font-size: 1.35rem;
}

.product-detail__button {
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
    border-radius: 0.75rem;
}

.product-detail__button:hover { background-color: var(--azul-petroleo); }
</style>
