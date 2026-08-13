<script setup lang="ts">
import BrandLogo from '@/components/brand/BrandLogo.vue';
import { Link } from '@inertiajs/vue3';

defineProps<{
    title: string;
    description: string;
    alternateText: string;
    alternateLabel: string;
    alternateHref: string;
}>();
</script>

<template>
    <div class="auth-page min-vh-100 py-4 py-md-5">
        <div class="container">
            <div class="mb-4"><BrandLogo /></div>
            <div class="row g-4 align-items-stretch">
                <div class="col-12 col-lg-5">
                    <section class="auth-page__intro d-flex flex-column justify-content-end h-100 p-4 p-md-5">
                        <span class="auth-page__icon d-inline-flex align-items-center justify-content-center mb-auto">
                            <i class="bi bi-basket2" aria-hidden="true"></i>
                        </span>
                        <p class="text-uppercase fw-bold mb-2">Comercio local</p>
                        <h1 class="fw-bold mb-3">Compra y vende con confianza.</h1>
                        <p class="mb-0">Una experiencia sencilla diseñada para operaciones dentro de México.</p>
                    </section>
                </div>
                <div class="col-12 col-lg-7">
                    <section class="auth-page__form h-100 p-4 p-md-5">
                        <h2 class="fw-bold mb-2">{{ title }}</h2>
                        <p class="auth-page__description mb-4">{{ description }}</p>
                        <slot />
                        <p class="auth-page__alternate text-center mt-4 mb-0">
                            {{ alternateText }}
                            <Link :href="alternateHref" class="fw-bold">{{ alternateLabel }}</Link>
                        </p>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-page {
    background: linear-gradient(145deg, var(--fondo-azul-suave), var(--fondo-verde-suave));
}

.auth-page__intro,
.auth-page__form {
    min-height: 34rem;
    border-radius: 1.4rem;
}

.auth-page__intro {
    overflow: hidden;
    color: var(--blanco);
    background: linear-gradient(145deg, var(--azul-petroleo), var(--azul-petroleo-oscuro));
}

.auth-page__intro h1 {
    max-width: 28rem;
    font-size: clamp(2.25rem, 6vw, 4rem);
    line-height: 1;
}

.auth-page__intro p {
    color: var(--celeste-claro);
}

.auth-page__icon {
    width: 4rem;
    height: 4rem;
    color: var(--azul-petroleo-oscuro);
    background-color: var(--turquesa-claro);
    border-radius: 1.15rem;
    font-size: 1.7rem;
}

.auth-page__form {
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
}

.auth-page__description,
.auth-page__alternate {
    color: var(--gris-texto);
}

.auth-page__alternate a {
    color: var(--turquesa-oscuro);
}
</style>
