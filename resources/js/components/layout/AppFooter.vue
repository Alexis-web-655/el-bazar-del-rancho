<script setup lang="ts">
import BrandLogo from '@/components/brand/BrandLogo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import type { SharedPageProps } from '@/types/marketplace';
const page = usePage<SharedPageProps>();
</script>

<template>
    <footer class="footer mt-auto py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-5">
                    <BrandLogo />
                    <p class="footer__description mt-3 mb-0">
                        Un punto de encuentro para comprar y vender productos dentro de México.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer__title fs-6 fw-bold mb-3">Explorar</h2>
                    <div class="d-flex flex-column gap-2">
                        <Link href="/productos">Catálogo</Link>
                        <Link href="/productos">Productos populares</Link>
                        <Link v-if="page.props.auth.user?.role === 'seller'" href="/vendedor/productos">Administrar mis productos</Link>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <h2 class="footer__title fs-6 fw-bold mb-3">Compra dentro de México</h2>
                    <p class="footer__description mb-0">
                        Precios expresados en pesos mexicanos. El proceso de pago es una simulación académica.
                    </p>
                </div>
            </div>
            <div class="footer__bottom d-flex flex-column flex-md-row justify-content-between gap-2 mt-5 pt-4">
                <small>© 2026 El Bazar del Rancho</small>
                <small>Marketplace desarrollado con Laravel, Inertia y Vue</small>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.footer {
    color: var(--gris-medio);
    background-color: var(--azul-petroleo-oscuro);
}

.footer :deep(.brand),
.footer :deep(.brand__name) {
    color: var(--blanco);
}

.footer__description,
.footer__bottom {
    color: var(--azul-petroleo-claro);
}

.footer__description {
    max-width: 31rem;
}

.footer__title {
    color: var(--blanco);
}

.footer a:not(.brand):hover {
    color: var(--turquesa-claro);
}

.footer__bottom {
    border-top: 1px solid rgb(255 255 255 / 10%);
}
</style>
