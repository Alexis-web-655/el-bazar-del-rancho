<script setup lang="ts">
import AuthPanel from '@/components/forms/AuthPanel.vue';
import BaseField from '@/components/forms/BaseField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useNotifier } from '@/composables/useNotifier';

const form = useForm({ email: '', password: '', remember: false });
const showPassword = ref(false);
const localErrors = ref<Record<string, string>>({});
const { warning } = useNotifier();

const submit = (): void => {
    localErrors.value = {};
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) localErrors.value.email = 'Ingresa un correo electrónico válido.';
    if (!form.password) localErrors.value.password = 'Ingresa tu contraseña.';
    if (Object.keys(localErrors.value).length) return warning('Revisa tus datos para ingresar.');
    form.post('/acceder', { onFinish: () => form.reset('password') });
};
</script>

<template>
    <Head title="Ingresar" />
    <AuthPanel title="Bienvenido de nuevo" description="Ingresa tus datos para consultar tu cuenta." alternate-text="¿Todavía no tienes cuenta?" alternate-label="Regístrate" alternate-href="/registro">
        <form class="d-flex flex-column gap-4" novalidate @submit.prevent="submit">
            <BaseField id="email" label="Correo electrónico" required>
                <input id="email" v-model="form.email" :class="['field-control',{invalid:localErrors.email}]" type="text" inputmode="email" autocomplete="email" placeholder="nombre@correo.com">
                <small v-if="localErrors.email || form.errors.email" class="d-block text-danger mt-2">{{ localErrors.email || form.errors.email }}</small>
            </BaseField>


            <BaseField id="password" label="Contraseña" required>
                <div class="password-field position-relative">
                    <input id="password" v-model="form.password" :class="['field-control pe-5',{invalid:localErrors.password}]" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" placeholder="Ingresa tu contraseña">
                    <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent" :aria-label="showPassword ? 'Ocultar contenido' : 'Mostrar contenido'" @click="showPassword = !showPassword">
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'" aria-hidden="true"></i>
                    </button>
                </div>

                <small v-if="localErrors.password" class="d-block text-danger">{{ localErrors.password }}</small>

            </BaseField>

            <div class="d-flex justify-content-between align-items-center gap-3">
                <label class="d-flex align-items-center gap-2"><input v-model="form.remember" type="checkbox"> Recordarme</label>
                <Link href="#" class="login__link fw-semibold">¿Olvidaste tu contraseña?</Link>
            </div>

            <button type="submit" class="login__button px-4 py-3 border-0 fw-bold" :disabled="form.processing">{{ form.processing ? 'Ingresando...' : 'Ingresar' }}</button>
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
.invalid { border-color: var(--rojo) !important; }
</style>
