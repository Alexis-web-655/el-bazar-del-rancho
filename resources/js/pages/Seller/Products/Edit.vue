<script setup lang="ts">
import ProductForm from '@/components/forms/ProductForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Category, Product } from '@/types/marketplace';
import { Head, Link } from '@inertiajs/vue3';

withDefaults(defineProps<{ product: Product; categories: Category[]; sellers?: Array<{ id: number; name: string }> }>(), { sellers: () => [] });
</script>

<template>
    <Head :title="`Editar ${product.name}`" />
    <AppLayout>
        <section class="editor-header py-5"><div class="container"><Link href="/vendedor/productos" class="small"><i class="bi bi-arrow-left me-2"></i>Mis productos</Link><h1 class="fw-bold mt-3 mb-2">Editar producto</h1><p class="mb-0">Actualiza la información que verá el comprador.</p></div></section>
        <section class="py-5"><div class="container"><div class="editor-panel p-4 p-md-5"><ProductForm :product="product" :categories="categories" :sellers="sellers" /></div></div></section>
    </AppLayout>
</template>

<style scoped>
.editor-header { background-color: var(--fondo-morado-suave); }
.editor-header a { color: var(--morado-oscuro); }
.editor-header p { color: var(--gris-texto); }
.editor-panel { max-width: 60rem; margin-inline: auto; background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1.2rem; }
</style>
