<script setup lang="ts">
import CategoryCard from '@/components/catalog/CategoryCard.vue';
import ProductCard from '@/components/catalog/ProductCard.vue';
import SectionHeading from '@/components/ui/SectionHeading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Category, Product } from '@/types/marketplace';
import { Head, Link, usePage } from '@inertiajs/vue3';
import type { SharedPageProps } from '@/types/marketplace';
const page = usePage<SharedPageProps>();

defineProps<{
    categories: Category[];
    featuredProducts: Product[];
}>();
</script>

<template>
    <Head title="Inicio" />
    <AppLayout>
        <section class="hero py-5">
            <div class="container py-lg-4">
                <div class="hero__panel position-relative overflow-hidden p-4 p-md-5">
                    <div class="row g-5 align-items-center position-relative">
                        <div class="col-12 col-lg-7">
                            <p class="hero__eyebrow text-uppercase fw-bold mb-3">Productos de nuestra comunidad</p>
                            <h1 class="hero__title fw-bold mb-4">Lo que buscas, más cerca de ti.</h1>
                            <p class="hero__description fs-5 mb-4">
                                Descubre productos publicados por vendedores de México en una plataforma clara, cercana y segura.
                            </p>
                            <div class="d-flex flex-column flex-sm-row gap-3">
                                <Link href="/productos" class="hero__primary px-4 py-3 text-center fw-bold">
                                    Explorar productos <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                                </Link>
                                <Link v-if="!page.props.auth.user || page.props.auth.user.role === 'seller'" href="/vendedor/productos/crear" class="hero__secondary px-4 py-3 text-center fw-bold">Quiero vender</Link>
                            </div>
                        </div>
                        <div class="col-12 col-lg-5">
                            <div class="hero__visual position-relative mx-auto">
                                <div class="hero__circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-shop-window" aria-hidden="true"></i>
                                </div>
                                <div class="hero__note hero__note--top position-absolute d-flex align-items-center gap-2 px-3 py-2">
                                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span class="fw-semibold">En México</span>
                                </div>
                                <div class="hero__note hero__note--bottom position-absolute d-flex align-items-center gap-2 px-3 py-2">
                                    <i class="bi bi-shield-check" aria-hidden="true"></i><span class="fw-semibold">Compra simulada</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pb-5">
            <div class="container py-lg-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <SectionHeading eyebrow="Encuentra más rápido" title="Explora por categoría" description="Navega entre distintas secciones y descubre productos para cada necesidad." />
                    <Link href="/productos" class="home-link fw-bold text-nowrap">Ver catálogo <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></Link>
                </div>
                <div class="row g-3">
                    <div v-for="category in categories" :key="category.id" class="col-12 col-md-6 col-xl-3">
                        <CategoryCard :category="category" />
                    </div>
                </div>
            </div>
        </section>

        <section class="featured py-5">
            <div class="container py-lg-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <SectionHeading eyebrow="Preferidos de la comunidad" title="Productos populares" description="Se ordenan automáticamente según sus compras y visitas." />
                    <Link href="/productos" class="home-link fw-bold text-nowrap">Ver catálogo <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></Link>
                </div>
                <div class="row g-4">
                    <div v-for="product in featuredProducts" :key="product.id" class="col-12 col-md-6 col-xl-3">
                        <ProductCard :product="product" />
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container py-lg-4">
                <div class="about p-4 p-md-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-lg-7">
                            <SectionHeading eyebrow="El Bazar del Rancho" title="Un espacio pensado para el comercio cercano" description="Nuestro propósito es facilitar que compradores y vendedores se encuentren en un catálogo organizado, con precios en pesos mexicanos y pedidos dentro del país." />
                        </div>
                        <div class="col-12 col-lg-5">
                            <div class="row g-3">
                                <div class="col-6"><div class="about__stat p-3"><strong class="d-block fs-3">MXN</strong><span>Moneda nacional</span></div></div>
                                <div class="col-6"><div class="about__stat p-3"><strong class="d-block fs-3">32</strong><span>Estados disponibles</span></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.hero__panel {
    color: var(--blanco);
    background: linear-gradient(125deg, var(--azul-petroleo-oscuro), var(--azul-petroleo));
    border-radius: 1.75rem;
}

.hero__panel::after {
    position: absolute;
    width: 20rem;
    height: 20rem;
    right: -7rem;
    bottom: -10rem;
    background-color: rgb(118 215 196 / 12%);
    border-radius: 50%;
    content: '';
}

.hero__eyebrow {
    color: var(--turquesa-claro);
    font-size: 0.78rem;
    letter-spacing: 0.13em;
}

.hero__title {
    max-width: 48rem;
    font-size: clamp(2.8rem, 7vw, 5.6rem);
    line-height: 0.95;
}

.hero__description {
    max-width: 42rem;
    color: var(--celeste-claro);
}

.hero__primary,
.hero__secondary {
    border-radius: 0.8rem;
}

.hero__primary {
    color: var(--azul-petroleo-oscuro);
    background-color: var(--turquesa-claro);
}

.hero__secondary {
    color: var(--blanco);
    border: 1px solid rgb(255 255 255 / 30%);
}

.hero__visual {
    width: min(100%, 22rem);
    aspect-ratio: 1;
}

.hero__circle {
    width: 100%;
    height: 100%;
    color: var(--azul-petroleo-oscuro);
    background: linear-gradient(145deg, var(--turquesa-claro), var(--turquesa));
    border: 1.2rem solid rgb(255 255 255 / 8%);
    border-radius: 50%;
    font-size: clamp(5rem, 14vw, 9rem);
}

.hero__note {
    color: var(--azul-petroleo-oscuro);
    background-color: var(--blanco);
    border-radius: 0.75rem;
    box-shadow: 0 1rem 2rem rgb(0 0 0 / 18%);
}

.hero__note i,
.home-link {
    color: var(--turquesa-oscuro);
}

.hero__note--top { top: 12%; right: -5%; }
.hero__note--bottom { bottom: 10%; left: -5%; }

.featured {
    background-color: var(--gris-claro);
}

.about {
    background: linear-gradient(135deg, var(--fondo-verde-suave), var(--fondo-azul-suave));
    border: 1px solid var(--gris-medio);
    border-radius: 1.5rem;
}

.about__stat {
    height: 100%;
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1rem;
}

.about__stat strong { color: var(--turquesa-oscuro); }
.about__stat span { color: var(--gris-texto); }

@media (max-width: 575.98px) {
    .hero__note { font-size: 0.8rem; }
    .hero__note--top { right: 0; }
    .hero__note--bottom { left: 0; }
}
</style>
