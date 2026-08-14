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
        <section class="editor-header py-5"><div class="container"><Link href="/vendedor/productos" class="small"><i class="bi bi-arrow-left me-2"></i>Mis productos</Link><h1 class="fw-bold mt-3 mb-2">Administrar {{ product.name }}</h1><p class="mb-0">Los cambios se aplican a esta misma publicación; no se crea un producto nuevo.</p></div></section>
        <section class="py-5">
            <div class="container">
                <aside class="editor-guide d-flex gap-3 p-4 mb-4">
                    <i class="bi bi-info-circle fs-4" aria-hidden="true"></i>
                    <div><strong class="d-block mb-1">Control de la publicación</strong><span>Puedes corregir el nombre y la información, cambiar el precio, actualizar existencias o usar 0 para marcarla como agotada. También puedes pausarla sin enviarla a la papelera.</span></div>
                </aside>
                <div class="editor-panel p-4 p-md-5"><ProductForm :product="product" :categories="categories" :sellers="sellers" /></div>
            </div>
        </section>
    </AppLayout>
</template>

<style scoped>
.editor-header { background-color: var(--fondo-morado-suave); }
.editor-header a { color: var(--morado-oscuro); }
.editor-header p { color: var(--gris-texto); }
.editor-guide { max-width: 60rem; margin-inline: auto; color: var(--azul-petroleo); background: var(--fondo-azul-suave); border: 1px solid var(--azul-claro); border-radius: 1rem; }
.editor-guide i { color: var(--azul-oscuro); }
.editor-guide span { color: var(--gris-texto); }
.editor-panel { max-width: 60rem; margin-inline: auto; background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1.2rem; }
</style>
