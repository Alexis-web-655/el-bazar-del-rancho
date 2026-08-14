<script setup lang="ts">
import BrandLogo from '@/components/brand/BrandLogo.vue';
import type { SharedPageProps } from '@/types/marketplace';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useNotifier } from '@/composables/useNotifier';

const page = usePage<SharedPageProps>();
const menuOpen = ref(false);
const notificationsOpen = ref(false);

const currentPath = computed(() => page.url.split('?')[0]);
const user = computed(() => page.props.auth.user);
const cartCount = computed(() => page.props.auth.cartCount);
const notifications = computed(() => page.props.auth.notifications);
const search = ref('');
const { warning, confirm } = useNotifier();

const isActive = (path: string): boolean => {
    if (path === '/') return currentPath.value === '/';
    return currentPath.value.startsWith(path);
};

const closeMenu = (): void => {
    menuOpen.value = false;
};

const logout = (): void => confirm(
    'Cerrar sesión',
    '¿Deseas salir de tu cuenta en El Bazar del Rancho?',
    () => router.post('/salir'),
);
const submitSearch = (): void => {
    const term = search.value.trim();
    if (!term) return warning('Escribe el nombre de un producto antes de buscar.');
    router.get('/productos', { buscar: term });
};
</script>

<template>
    <header class="header sticky-top">
        <div class="container py-3">
            <div class="d-flex align-items-center gap-3">
                <BrandLogo />

                <form class="header__search d-none d-lg-flex align-items-center ms-auto" novalidate @submit.prevent="submitSearch">
                    <i class="bi bi-search ms-3" aria-hidden="true"></i>
                    <input
                        class="w-100 px-3 py-2 border-0 bg-transparent"
                        type="search"
                        v-model="search"
                        aria-label="Buscar productos"
                        placeholder="¿Qué estás buscando?"
                    >
                    <button class="header__search-button px-4 py-2 border-0 fw-semibold" type="submit">
                        Buscar
                    </button>
                </form>

                <Link v-if="user?.role === 'buyer'" href="/carrito" class="header__cart position-relative d-inline-flex align-items-center justify-content-center ms-auto ms-lg-0" aria-label="Ver carrito">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                    <span v-if="cartCount" class="header__badge position-absolute d-inline-flex align-items-center justify-content-center">{{ cartCount }}</span>
                </Link>

                <div v-if="user && ['buyer', 'seller'].includes(user.role)" class="position-relative">
                    <button class="header__cart d-inline-flex align-items-center justify-content-center border-0" type="button" aria-label="Ver notificaciones" @click="notificationsOpen = !notificationsOpen">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        <span v-if="notifications.length" class="header__badge position-absolute d-inline-flex align-items-center justify-content-center">{{ notifications.length }}</span>
                    </button>
                    <div v-if="notificationsOpen" class="notifications position-absolute end-0 mt-2 p-2">
                        <strong class="d-block px-2 py-2">Notificaciones</strong>
                        <p v-if="!notifications.length" class="small px-2 py-3 mb-0">No tienes notificaciones nuevas.</p>
                        <a v-for="notification in notifications" :key="notification.id" :href="notification.url ?? '#'" class="notification d-block p-2" @click="notificationsOpen = false">
                            <strong class="d-block small">{{ notification.title }}</strong>
                            <span class="d-block small">{{ notification.message }}</span>
                            <small>{{ notification.createdAt }}</small>
                        </a>
                    </div>
                </div>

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

            <form class="header__search d-flex d-lg-none align-items-center mt-3" novalidate @submit.prevent="submitSearch">
                <i class="bi bi-search ms-3" aria-hidden="true"></i>
                <input v-model="search" class="w-100 px-3 py-2 border-0 bg-transparent" type="search" aria-label="Buscar productos" placeholder="Buscar productos">
            </form>
        </div>

        <nav :class="['header__navigation', { 'header__navigation--open': menuOpen }]" aria-label="Navegación principal">
            <div class="container d-lg-flex align-items-center justify-content-between">
                <div class="d-flex flex-column flex-lg-row gap-lg-1 py-2">
                    <Link href="/" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/') }]" @click="closeMenu">Inicio</Link>
                    <Link href="/productos" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/productos') }]" @click="closeMenu">Productos</Link>
                    <Link v-if="user?.role === 'seller'" href="/vendedor/productos" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/vendedor') }]" @click="closeMenu">Mis productos</Link>
                    <Link v-if="user" href="/pedidos" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/pedidos') }]" @click="closeMenu">Pedidos</Link>
                    <Link v-if="user?.role === 'admin'" href="/administracion/categorias" class="header__link px-3 py-2" @click="closeMenu">Administración</Link>
                    <Link v-if="user?.role === 'buyer'" href="/perfil" :class="['header__link px-3 py-2', { 'header__link--active': isActive('/perfil') }]" @click="closeMenu">Mi perfil</Link>
                </div>
                <div class="d-flex flex-column flex-lg-row gap-2 pb-3 py-lg-2">
                    <template v-if="user">
                        <span class="header__access px-3 py-2 text-center fw-semibold">Hola, {{ user.name.split(' ')[0] }}</span>
                        <button type="button" class="header__register px-3 py-2 text-center fw-semibold border-0" @click="logout">Salir</button>
                    </template>
                    <template v-else>
                        <Link href="/acceder" class="header__access px-3 py-2 text-center fw-semibold" @click="closeMenu">Ingresar</Link>
                        <Link href="/registro" class="header__register px-3 py-2 text-center fw-semibold" @click="closeMenu">Crear cuenta</Link>
                    </template>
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

.notifications {
    z-index: 110;
    width: min(21rem, 85vw);
    color: var(--azul-petroleo);
    background-color: var(--blanco);
    border: 1px solid var(--gris-medio);
    border-radius: 0.8rem;
    box-shadow: 0 1rem 2.5rem rgb(44 62 80 / 16%);
}

.notifications p,
.notification span,
.notification small { color: var(--gris-texto); }
.notification { border-radius: 0.6rem; }
.notification:hover { background-color: var(--fondo-verde-suave); }

@media (max-width: 991.98px) {
    .header__navigation {
        display: none;
    }

    .header__navigation--open {
        display: block;
    }
}
</style>
