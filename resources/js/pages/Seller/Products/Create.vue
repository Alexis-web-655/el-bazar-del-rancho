<script setup lang="ts">
import ProductForm from '@/components/forms/ProductForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Category } from '@/types/marketplace';
import { Head, Link } from '@inertiajs/vue3';

withDefaults(defineProps<{
    categories: Category[];
    sellers?: Array<{ id: number; name: string }>;
}>(), { sellers: () => [] });
</script>

<template>
    <Head title="Publicar producto" />
    <AppLayout>
        <section class="seller-header py-5">
            <div class="container">
                <nav class="d-flex gap-2 mb-3 small" aria-label="Ruta de navegación">
                    <Link href="/">Inicio</Link><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Publicar producto</span>
                </nav>
                <div class="row">
                    <div class="col-12 col-xl-8">
                        <p class="seller-header__eyebrow text-uppercase fw-bold mb-2">Panel del vendedor</p>
                        <h1 class="fw-bold mb-3">Publica un nuevo producto</h1>
                        <p class="fs-5 mb-0">Completa la información que verá el comprador dentro del catálogo.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-12 col-xl-8">
                        <div class="product-panel p-4 p-md-5">
                            <ProductForm :categories="categories" :sellers="sellers" />
                        </div>
                    </div>
                    <aside class="col-12 col-xl-4">
                        <div class="tips p-4">
                            <span class="tips__icon d-inline-flex align-items-center justify-content-center mb-3"><i class="bi bi-lightbulb" aria-hidden="true"></i></span>
                            <h2 class="fs-5 fw-bold">Consejos para publicar</h2>
                            <ul class="d-flex flex-column gap-3 ps-3 mb-0">
                                <li>Usa un nombre fácil de reconocer.</li>
                                <li>Describe el estado y características.</li>
                                <li>Registra el precio en pesos mexicanos.</li>
                                <li>Confirma que la existencia sea correcta.</li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.seller-header { background: linear-gradient(135deg, var(--fondo-morado-suave), var(--fondo-azul-suave)); }
.seller-header nav, .seller-header p:not(.seller-header__eyebrow), .tips li { color: var(--gris-texto); }
.seller-header nav i { font-size: 0.7rem; }
.seller-header__eyebrow { color: var(--morado-oscuro); font-size: 0.75rem; letter-spacing: 0.12em; }
.seller-header h1 { color: var(--azul-petroleo-oscuro); font-size: clamp(2.2rem, 5vw, 3.75rem); }

.product-panel,
.tips { background-color: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1.15rem; }
.tips__icon { width: 3rem; height: 3rem; color: var(--naranja-oscuro); background-color: var(--fondo-naranja-suave); border-radius: 0.8rem; font-size: 1.3rem; }
</style>
