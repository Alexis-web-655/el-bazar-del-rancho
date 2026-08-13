<script setup lang="ts">
import AuthPanel from '@/components/forms/AuthPanel.vue';
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const email = ref('');
const password = ref('');
const remember = ref(false);
const showPassword = ref(false);
const { success } = useNotifier();

const submit = (): void => {
    success('Formulario listo para conectarse con la autenticación');
};
</script>

<template>
    <Head title="Ingresar" />
    <AuthPanel title="Bienvenido de nuevo" description="Ingresa tus datos para consultar tu cuenta." alternate-text="¿Todavía no tienes cuenta?" alternate-label="Regístrate" alternate-href="/registro">
        <form class="d-flex flex-column gap-4" @submit.prevent="submit">
            <BaseField id="email" label="Correo electrónico" required>
                <input id="email" v-model="email" class="field-control" type="email" autocomplete="email" placeholder="nombre@correo.com" required>
            </BaseField>

            <BaseField id="password" label="Contraseña" required>
                <div class="password-field position-relative">
                    <input id="password" v-model="password" class="field-control pe-5" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" placeholder="Ingresa tu contraseña" required>
                    <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent" :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'" @click="showPassword = !showPassword">
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'" aria-hidden="true"></i>
                    </button>
                </div>
            </BaseField>

            <div class="d-flex justify-content-between align-items-center gap-3">
                <label class="d-flex align-items-center gap-2"><input v-model="remember" type="checkbox"> Recordarme</label>
                <Link href="#" class="login__link fw-semibold">¿Olvidaste tu contraseña?</Link>
            </div>

            <button type="submit" class="login__button px-4 py-3 border-0 fw-bold">Ingresar</button>
        </form>
    </AuthPanel>
</template>

<style scoped>
label {
    color: var(--gris-texto);
}
input[type='checkbox'] {
    accent-color: var(--turquesa-oscuro);
}
.login__link {
    color: var(--turquesa-oscuro);
}
.login__button {
    color: var(--blanco);
    background-color: var(--turquesa-oscuro);
    border-radius: 0.75rem;
}
.password-field button {
    color: var(--gris-texto);
}
</style>
