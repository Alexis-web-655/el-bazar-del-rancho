<script setup lang="ts">
import ProductImage from '@/components/catalog/ProductImage.vue';
import { useCurrency } from '@/composables/useCurrency';
import type { Product } from '@/types/marketplace';
import { Link } from '@inertiajs/vue3';

defineProps<{ product: Product }>();

const { formatCurrency } = useCurrency();
</script>

<template>
    <article class="product-card d-flex flex-column h-100">
        <Link :href="`/productos/${product.slug}`" class="product-card__image d-block position-relative">
            <ProductImage :src="product.imageUrl" :alt="product.name" />
            <span v-if="product.featured" class="product-card__featured position-absolute px-2 py-1 fw-bold text-uppercase">
                Destacado
            </span>
        </Link>

        <div class="d-flex flex-column flex-grow-1 p-3 p-xl-4">
            <span class="product-card__category text-uppercase fw-bold mb-2">{{ product.categoryName }}</span>
            <h3 class="product-card__title fs-5 fw-bold mb-2">
                <Link :href="`/productos/${product.slug}`">{{ product.name }}</Link>
            </h3>
            <p class="product-card__seller small mb-3">
                <i class="bi bi-shop me-1" aria-hidden="true"></i>{{ product.seller }}
            </p>
            <div class="d-flex justify-content-between align-items-end gap-2 mt-auto">
                <div>
                    <p class="product-card__price fw-bold mb-0">{{ formatCurrency(product.price) }}</p>
                    <small :class="product.stock > 0 ? 'product-card__stock' : 'text-danger'">
                        {{ product.stock > 0 ? `${product.stock} disponibles` : 'Sin existencia' }}
                    </small>
                </div>
                <Link :href="`/productos/${product.slug}`" class="product-card__action d-inline-flex align-items-center justify-content-center" :aria-label="`Ver ${product.name}`">
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </Link>
            </div>
        </div>
    </article>
</template>

<style scoped>
.product-card {
    overflow: hidden;
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1.15rem;
    transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
}

.product-card:hover {
    transform: translateY(-0.3rem);
    border-color: var(--turquesa-claro);
    box-shadow: 0 1.2rem 2.5rem rgb(44 62 80 / 10%);
}

.product-card__image {
    height: 13rem;
}

.product-card__featured {
    top: 0.8rem;
    left: 0.8rem;
    color: var(--azul-petroleo-oscuro);
    background-color: var(--amarillo-claro);
    border-radius: 999px;
    font-size: 0.65rem;
    letter-spacing: 0.05em;
}

.product-card__category {
    color: var(--turquesa-oscuro);
    font-size: 0.68rem;
    letter-spacing: 0.1em;
}

.product-card__title a:hover {
    color: var(--turquesa-oscuro);
}

.product-card__seller {
    color: var(--gris-texto);
}

.product-card__price {
    color: var(--azul-petroleo-oscuro);
    font-size: 1.35rem;
}

.product-card__stock {
    color: var(--verde-oscuro);
}

.product-card__action {
    width: 2.6rem;
    height: 2.6rem;
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
    border-radius: 0.75rem;
}
</style>
