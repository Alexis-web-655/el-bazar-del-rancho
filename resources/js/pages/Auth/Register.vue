<script setup lang="ts">
import AuthPanel from '@/components/forms/AuthPanel.vue';
import BaseField from '@/components/forms/BaseField.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useNotifier } from '@/composables/useNotifier';

const form = useForm({
    role: 'buyer',
    name: '',
    store_name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    terms: false,
});
const localErrors = ref<Record<string,string>>({});
const { warning } = useNotifier();

const submit = (): void => {
    localErrors.value = {};
    if (!form.name.trim()) localErrors.value.name='Ingresa tu nombre.';
    if (form.role==='seller'&&!form.store_name.trim()) localErrors.value.store_name='Ingresa el nombre de tu tienda.';
    if (!/^\d{10}$/.test(form.phone)) localErrors.value.phone='Ingresa exactamente 10 dígitos.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) localErrors.value.email='Ingresa un correo válido.';
    if (form.password.length<8||!/[A-Za-z]/.test(form.password)||!/\d/.test(form.password)) localErrors.value.password='Usa al menos 8 caracteres, letras y números.';
    if (form.password!==form.password_confirmation) localErrors.value.password_confirmation='Las contraseñas no coinciden.';
    if (!form.terms) localErrors.value.terms='Debes aceptar el uso de datos.';
    if(Object.keys(localErrors.value).length)return warning('Revisa los campos marcados para crear tu cuenta.');
    form.post('/registro', { onFinish: () => form.reset('password', 'password_confirmation') });
};
</script>

<template>
    <Head title="Crear cuenta" />
    <AuthPanel title="Crea tu cuenta" description="Elige cómo participarás y completa tus datos." alternate-text="¿Ya tienes una cuenta?" alternate-label="Ingresa" alternate-href="/acceder">
        <form class="d-flex flex-column gap-4" novalidate @submit.prevent="submit">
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

            <BaseField v-if="form.role === 'seller'" id="store-name" label="Nombre de la tienda" required>
                <input id="store-name" v-model="form.store_name" :class="['field-control',{invalid:localErrors.store_name}]" type="text">
                <small v-if="form.errors.store_name" class="d-block text-danger mt-2">{{ form.errors.store_name }}</small>
            </BaseField>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <BaseField id="name" label="Nombre completo" required><input id="name" v-model="form.name" :class="['field-control',{invalid:localErrors.name}]" type="text" autocomplete="name"><small v-if="localErrors.name || form.errors.name" class="d-block text-danger mt-2">{{ localErrors.name || form.errors.name }}</small></BaseField>
                </div>
                <div class="col-12 col-md-6">
                    <BaseField id="phone" label="Teléfono" help="Ingresa 10 dígitos." required><input id="phone" v-model="form.phone" :class="['field-control',{invalid:localErrors.phone}]" type="text" inputmode="numeric"><small v-if="localErrors.phone || form.errors.phone" class="d-block text-danger mt-2">{{ localErrors.phone || form.errors.phone }}</small></BaseField>
                </div>
            </div>

            <BaseField id="register-email" label="Correo electrónico" required><input id="register-email" v-model="form.email" :class="['field-control',{invalid:localErrors.email}]" type="text" inputmode="email" autocomplete="email"><small v-if="localErrors.email || form.errors.email" class="d-block text-danger mt-2">{{ localErrors.email || form.errors.email }}</small></BaseField>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <BaseField id="register-password" label="Contraseña" help="Mínimo 8 caracteres." required><input id="register-password" v-model="form.password" :class="['field-control',{invalid:localErrors.password}]" type="password" autocomplete="new-password"><small v-if="localErrors.password || form.errors.password" class="d-block text-danger mt-2">{{ localErrors.password || form.errors.password }}</small></BaseField>
                </div>
                <div class="col-12 col-md-6">
                    <BaseField id="password-confirmation" label="Confirmar contraseña" required><input id="password-confirmation" v-model="form.password_confirmation" :class="['field-control',{invalid:localErrors.password_confirmation}]" type="password" autocomplete="new-password"><small v-if="localErrors.password_confirmation" class="text-danger">{{localErrors.password_confirmation}}</small></BaseField>
                </div>
            </div>

            <label class="terms d-flex align-items-start gap-2"><input v-model="form.terms" class="mt-1" type="checkbox"><span>Acepto el uso de mis datos para esta simulación académica.</span></label><small v-if="localErrors.terms" class="text-danger">{{localErrors.terms}}</small>
            <button type="submit" class="register__button px-4 py-3 border-0 fw-bold" :disabled="form.processing">{{ form.processing ? 'Creando cuenta...' : 'Crear cuenta' }}</button>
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
.invalid { border-color: var(--rojo) !important; }
</style>
