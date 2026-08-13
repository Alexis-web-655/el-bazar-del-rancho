<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Inicio" />

    <main
        class="welcome min-vh-100 d-flex align-items-center py-5"
    >
        <div class="container">
            <section class="welcome__panel mx-auto p-4 p-md-5">
                <div
                    class="d-flex align-items-center gap-2 mb-4"
                >
                    <span
                        class="welcome__icon d-inline-flex align-items-center justify-content-center"
                    >
                        <i class="bi bi-shop" aria-hidden="true"></i>
                    </span>

                    <span class="fw-semibold text-uppercase">
                        Marketplace local
                    </span>
                </div>

                <p class="welcome__eyebrow mb-2">
                    Compra, vende y descubre
                </p>

                <h1 class="welcome__title fw-bold mb-3">
                    El Bazar del Rancho
                </h1>

                <p class="welcome__description fs-5 mb-0">
                    Un espacio para encontrar productos y apoyar
                    a vendedores de la comunidad.
                </p>
            </section>
        </div>
    </main>
</template>

<style scoped>
.welcome {
    background:
        radial-gradient(
            circle at top right,
            var(--fondo-verde-suave),
            transparent 38%
        ),
        var(--gris-claro);
    color: var(--azul-petroleo);
}

.welcome__panel {
    max-width: 58rem;
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 1.5rem;
    box-shadow: 0 1.25rem 3.5rem rgb(44 62 80 / 10%);
}

.welcome__icon {
    width: 2.75rem;
    height: 2.75rem;
    color: var(--blanco);
    background-color: var(--turquesa);
    border-radius: 0.8rem;
    font-size: 1.25rem;
}

.welcome__eyebrow {
    color: var(--turquesa-oscuro);
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.welcome__title {
    font-size: clamp(2.5rem, 8vw, 5.5rem);
    line-height: 0.95;
}

.welcome__description {
    max-width: 42rem;
    color: var(--gris-texto);
    line-height: 1.7;
}
</style>
