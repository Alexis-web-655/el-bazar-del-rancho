<script setup lang="ts">
import AuthPanel from '@/components/forms/AuthPanel.vue';
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import { Head } from '@inertiajs/vue3';
import { reactive } from 'vue';

const form = reactive({
    role: 'buyer',
    name: '',
    email: '',
    phone: '',
    password: '',
    passwordConfirmation: '',
    terms: false,
});

const { success } = useNotifier();

const submit = (): void => {
    success('Formulario listo para conectarse con el registro');
};
</script>

<template>
    <Head title="Crear cuenta" />
    <AuthPanel title="Crea tu cuenta" description="Elige cómo participarás y completa tus datos." alternate-text="¿Ya tienes una cuenta?" alternate-label="Ingresa" alternate-href="/acceder">
        <form class="d-flex flex-column gap-4" @submit.prevent="submit">
            <fieldset>
                <legend class="fs-6 fw-semibold mb-2">Tipo de cuenta</legend>
                <div class="row g-2">
                    <div class="col-6">
                        <label :class="['role-option d-flex align-items-center gap-3 p-3 h-100', { 'role-option--active': form.role === 'buyer' }]">
                            <input v-model="form.role" class="visually-hidden" type="radio" value="buyer">
                            <i class="bi bi-bag" aria-hidden="true"></i><span><strong class="d-block">Comprador</strong><small>Quiero comprar</small></span>
                        </label>
                    </div>
                    <div class="col-6">
                        <label :class="['role-option d-flex align-items-center gap-3 p-3 h-100', { 'role-option--active': form.role === 'seller' }]">
                            <input v-model="form.role" class="visually-hidden" type="radio" value="seller">
                            <i class="bi bi-shop" aria-hidden="true"></i><span><strong class="d-block">Vendedor</strong><small>Quiero publicar</small></span>
                        </label>
                    </div>
                </div>
            </fieldset>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <BaseField id="name" label="Nombre completo" required><input id="name" v-model="form.name" class="field-control" type="text" autocomplete="name" required></BaseField>
                </div>
                <div class="col-12 col-md-6">
                    <BaseField id="phone" label="Teléfono" help="Ingresa 10 dígitos." required><input id="phone" v-model="form.phone" class="field-control" type="tel" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" required></BaseField>
                </div>
            </div>

            <BaseField id="register-email" label="Correo electrónico" required><input id="register-email" v-model="form.email" class="field-control" type="email" autocomplete="email" required></BaseField>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <BaseField id="register-password" label="Contraseña" help="Mínimo 8 caracteres." required><input id="register-password" v-model="form.password" class="field-control" type="password" autocomplete="new-password" minlength="8" required></BaseField>
                </div>
                <div class="col-12 col-md-6">
                    <BaseField id="password-confirmation" label="Confirmar contraseña" required><input id="password-confirmation" v-model="form.passwordConfirmation" class="field-control" type="password" autocomplete="new-password" required></BaseField>
                </div>
            </div>

            <label class="terms d-flex align-items-start gap-2"><input v-model="form.terms" class="mt-1" type="checkbox" required><span>Acepto el uso de mis datos para esta simulación académica.</span></label>
            <button type="submit" class="register__button px-4 py-3 border-0 fw-bold">Crear cuenta</button>
        </form>
    </AuthPanel>
</template>

<style scoped>
.role-option { cursor: pointer; border: 1px solid var(--gris-medio); border-radius: 0.8rem; }
.role-option i { color: var(--turquesa-oscuro); font-size: 1.35rem; }
.role-option small, .terms { color: var(--gris-texto); }
.role-option--active { background-color: var(--fondo-verde-suave); border-color: var(--turquesa); box-shadow: 0 0 0 0.15rem rgb(26 188 156 / 10%); }
.terms input { accent-color: var(--turquesa-oscuro); }
.register__button { color: var(--blanco); background-color: var(--turquesa-oscuro); border-radius: 0.75rem; }
</style>
