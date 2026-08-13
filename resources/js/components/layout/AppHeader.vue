<script setup lang="ts">
import BrandLogo from '@/components/brand/BrandLogo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const menuOpen = ref(false);

const currentPath = computed(() => page.url.split('?')[0]);

const isActive = (path: string): boolean => {
    if (path === '/') return currentPath.value === '/';
    return currentPath.value.startsWith(path);
};

const closeMenu = (): void => {
    menuOpen.value = false;
};
</script>

<template>
    <header class="header sticky-top">
        <div class="container py-3">
            <div class="d-flex align-items-center gap-3">
                <BrandLogo />

                <form action="/productos" method="get" class="header__search d-none d-lg-flex align-items-center ms-auto">
                    <i class="bi bi-search ms-3" aria-hidden="true"></i>
                    <input
                        class="w-100 px-3 py-2 border-0 bg-transparent"
                        type="search"
                        name="buscar"
                        aria-label="Buscar productos"
                        placeholder="¿Qué estás buscando?"
                    >
                    <button class="header__search-button px-4 py-2 border-0 fw-semibold" type="submit">
                        Buscar
                    </button>
                </form>

                <Link href="/carrito" class="header__cart position-relative d-inline-flex align-items-center justify-content-center ms-auto ms-lg-0" aria-label="Ver carrito">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                    <span class="header__badge position-absolute d-inline-flex align-items-center justify-content-center">3</span>
                </Link>

                <button
                    class="header__menu d-lg-none d-inline-flex align-items-center justify-content-center border-0"
                    type="button"
                    :aria-expanded="menuOpen"
                    aria-label="Abrir navegación"
                    @click="menuOpen = !menuOpen"
                >
                    <i :class="menuOpen ? 'bi bi-x-lg' : 'bi bi-list'" aria-hidden="true"></i>
                </button>
            </div>

            <form action="/productos" method="get" class="header__search d-flex d-lg-none align-items-center mt-3">
                <i class="bi bi-search ms-3" aria-hidden="true"></i>
                <input class="w-100 px-3 py-2 border-0 bg-transparent" type="search" name="buscar" aria-label="Buscar productos" placeholder="Buscar productos">
            </form>
        </div>

        <nav :class="['header__navigation', { 'header__navigation--open': menuOpen }]" aria-label="Navegación principal">
            <div class="container d-lg-flex align-items-center justify-content-between">
                <div class="d-flex flex-column flex-lg-row gap-lg-1 py-2">
                    <Link href="/" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/') }]" @click="closeMenu">Inicio</Link>
                    <Link href="/productos" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/productos') }]" @click="closeMenu">Productos</Link>
                    <Link href="/productos?destacados=1" class="header__link px-3 py-2" @click="closeMenu">Destacados</Link>
                    <Link href="/vendedor/productos/crear" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/vendedor') }]" @click="closeMenu">Vender</Link>
                </div>
                <div class="d-flex flex-column flex-lg-row gap-2 pb-3 py-lg-2">
                    <Link href="/acceder" class="header__access px-3 py-2 text-center fw-semibold" @click="closeMenu">Ingresar</Link>
                    <Link href="/registro" class="header__register px-3 py-2 text-center fw-semibold" @click="closeMenu">Crear cuenta</Link>
                </div>
            </div>
        </nav>
    </header>
</template>

<style scoped>
.header {
    z-index: 100;
    background: rgb(255 255 255 / 94%);
    border-bottom: 1px solid var(--gris-medio);
    backdrop-filter: blur(14px);
}

.header__search {
    width: min(100%, 35rem);
    overflow: hidden;
    color: var(--gris-texto);
    background-color: var(--gris-claro);
    border: 1px solid transparent;
    border-radius: 0.8rem;
    transition: border-color 160ms ease, box-shadow 160ms ease;
}

.header__search:focus-within {
    border-color: var(--turquesa);
    box-shadow: 0 0 0 0.2rem rgb(26 188 156 / 12%);
}

.header__search input:focus {
    outline: 0;
}

.header__search-button,
.header__register {
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
}

.header__cart,
.header__menu {
    width: 2.65rem;
    height: 2.65rem;
    flex: 0 0 auto;
    color: var(--azul-petroleo);
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio) !important;
    border-radius: 0.8rem;
    font-size: 1.15rem;
}

.header__badge {
    top: -0.35rem;
    right: -0.35rem;
    min-width: 1.2rem;
    height: 1.2rem;
    padding: 0 0.25rem;
    color: var(--blanco);
    background-color: var(--rojo);
    border: 2px solid var(--blanco);
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
}

.header__navigation {
    border-top: 1px solid var(--gris-claro);
}

.header__link {
    color: var(--gris-texto);
    border-radius: 0.6rem;
}

.header__link:hover,
.header__link--active {
    color: var(--turquesa-oscuro);
    background-color: var(--fondo-verde-suave);
}

.header__access {
    color: var(--azul-petroleo);
}

.header__register {
    border-radius: 0.65rem;
}

@media (max-width: 991.98px) {
    .header__navigation {
        display: none;
    }

    .header__navigation--open {
        display: block;
    }
}
</style>
