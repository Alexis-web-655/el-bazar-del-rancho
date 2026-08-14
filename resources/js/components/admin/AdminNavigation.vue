<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const path = computed(() => page.url.split('?')[0]);
const items = [
    { href: '/administracion/categorias', icon: 'bi-tags', title: 'Categorías', description: 'Organiza el catálogo' },
    { href: '/administracion/usuarios', icon: 'bi-people', title: 'Usuarios', description: 'Consulta y modera cuentas' },
    { href: '/pedidos', icon: 'bi-receipt', title: 'Pedidos', description: 'Supervisa las operaciones' },
    { href: '/administracion/google-drive', icon: 'bi-cloud-arrow-up', title: 'Google Drive', description: 'Gestiona las imágenes' },
];
</script>

<template>
    <nav class="admin-nav row g-3" aria-label="Módulos de administración">
        <div v-for="item in items" :key="item.href" class="col-12 col-md-6 col-xl-3">
            <Link :href="item.href" :class="['admin-nav__item d-flex align-items-center gap-3 p-3 h-100', { active: path.startsWith(item.href) }]">
                <span class="admin-nav__icon d-inline-flex align-items-center justify-content-center"><i :class="['bi', item.icon]"></i></span>
                <span><strong class="d-block">{{ item.title }}</strong><small>{{ item.description }}</small></span>
                <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
            </Link>
        </div>
    </nav>
</template>

<style scoped>
.admin-nav__item { color: var(--azul-petroleo); background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: .9rem; box-shadow: 0 .35rem 1rem rgb(44 62 80 / 6%); transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease; }
.admin-nav__item:hover { border-color: var(--morado-claro); box-shadow: 0 .65rem 1.5rem rgb(44 62 80 / 11%); transform: translateY(-2px); }
.admin-nav__item.active { color: var(--morado-oscuro); background: var(--fondo-morado-suave); border-color: var(--morado); box-shadow: inset 0 -.2rem var(--morado); }
.admin-nav__icon { width: 2.75rem; height: 2.75rem; flex: 0 0 auto; color: var(--morado-oscuro); background: var(--fondo-morado-suave); border-radius: .7rem; font-size: 1.2rem; }
.admin-nav__item.active .admin-nav__icon { color: var(--blanco); background: var(--morado-oscuro); }
.admin-nav small { color: var(--gris-texto); }
</style>
