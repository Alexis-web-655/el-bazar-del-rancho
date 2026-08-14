<script setup lang="ts">
import AdminNavigation from '@/components/admin/AdminNavigation.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{ configured: boolean; connected: boolean; rootFolderId: string | null; redirectUri: string }>();
</script>

<template>
    <Head title="Google Drive" />
    <AppLayout>
        <section class="drive-header py-5"><div class="container"><AdminNavigation /><div class="mt-5"><p class="eyebrow text-uppercase fw-bold mb-2">Almacenamiento institucional</p><h1 class="fw-bold mb-2">Google Drive</h1><span>Autoriza la cuenta que almacenará las imágenes de los productos.</span></div></div></section>
        <section class="py-5"><div class="container"><div class="row g-4"><div class="col-12 col-lg-7"><article class="panel p-4 p-md-5"><div class="d-flex align-items-center gap-3 mb-4"><span :class="['status-icon d-inline-flex align-items-center justify-content-center', { connected }]"><i :class="['bi', connected ? 'bi-cloud-check' : 'bi-cloud-slash']"></i></span><div><small class="text-uppercase fw-bold">Estado de la integración</small><h2 class="fs-4 fw-bold mb-0">{{ connected ? 'Cuenta conectada' : configured ? 'Pendiente de autorización' : 'Faltan credenciales' }}</h2></div></div><p v-if="connected">La aplicación puede crear carpetas, cargar imágenes y consultarlas desde Google Drive.</p><p v-else-if="configured">Las credenciales están configuradas. Autoriza el acceso utilizando exclusivamente tu cuenta institucional.</p><p v-else>Agrega el Client ID y Client Secret de OAuth en el archivo <code>.env</code> antes de continuar.</p><a v-if="configured && !connected" href="/administracion/google-drive/conectar" class="primary d-inline-flex align-items-center gap-2 px-4 py-3 fw-bold"><i class="bi bi-google"></i>Conectar cuenta institucional</a><a v-if="connected && rootFolderId" :href="`https://drive.google.com/drive/folders/${rootFolderId}`" target="_blank" rel="noopener" class="secondary d-inline-flex align-items-center gap-2 px-4 py-3 fw-bold"><i class="bi bi-box-arrow-up-right"></i>Abrir carpeta en Drive</a></article></div><div class="col-12 col-lg-5"><aside class="panel p-4"><h2 class="fs-5 fw-bold mb-3">Configuración de OAuth</h2><p class="small mb-2">URI de redirección autorizada:</p><code class="redirect d-block p-3">{{ redirectUri }}</code><hr><p class="small mb-0">Permiso solicitado: crear y administrar únicamente los archivos generados por esta aplicación.</p></aside></div></div></div></section>
    </AppLayout>
</template>

<style scoped>
.drive-header { background: var(--fondo-morado-suave); }.eyebrow { color: var(--morado-oscuro); }.drive-header span,.panel p,.panel small { color: var(--gris-texto); }.panel { background: var(--blanco); border: 1px solid var(--gris-medio); border-radius: 1rem; }.status-icon { width: 3.5rem; height: 3.5rem; color: var(--rojo); background: var(--fondo-rojo-suave); border-radius: .85rem; font-size: 1.5rem; }.status-icon.connected { color: var(--verde-oscuro); background: var(--fondo-verde-suave); }.primary,.secondary { border-radius: .7rem; }.primary { color: var(--blanco); background: var(--morado-oscuro); }.secondary { color: var(--morado-oscuro); background: var(--fondo-morado-suave); }.redirect { overflow-wrap: anywhere; color: var(--azul-petroleo); background: var(--gris-claro); border-radius: .6rem; }
</style>
