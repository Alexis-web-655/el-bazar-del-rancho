<script setup lang="ts">
import BaseField from '@/components/forms/BaseField.vue';
import { useNotifier } from '@/composables/useNotifier';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

type AddressData = { id?: number; stateId?: number; label?: string; recipientName?: string; phone?: string; street?: string; exteriorNumber?: string; interiorNumber?: string | null; neighborhood?: string; postalCode?: string; municipality?: string; references?: string | null; isDefault?: boolean };
const props = withDefaults(defineProps<{ states: Array<{ id: number; name: string }>; address?: AddressData | null }>(), { address: null });
const emit = defineEmits<{ saved: [] }>();
const { warning } = useNotifier();
const errors = ref<Record<string, string>>({});
const form = useForm({ state_id: props.address?.stateId ?? '', label: props.address?.label ?? 'Casa', recipient_name: props.address?.recipientName ?? '', phone: props.address?.phone ?? '', street: props.address?.street ?? '', exterior_number: props.address?.exteriorNumber ?? '', interior_number: props.address?.interiorNumber ?? '', neighborhood: props.address?.neighborhood ?? '', postal_code: props.address?.postalCode ?? '', municipality: props.address?.municipality ?? '', country: 'Mexico', references: props.address?.references ?? '', is_default: props.address?.isDefault ?? true });
const fields: Array<[keyof typeof form, string]> = [['recipient_name', 'Ingresa el nombre de quien recibe.'], ['street', 'Ingresa la calle.'], ['exterior_number', 'Ingresa el número exterior.'], ['neighborhood', 'Ingresa la colonia.'], ['municipality', 'Ingresa el municipio.'], ['state_id', 'Selecciona un estado.'], ['label', 'Ingresa una etiqueta.']];
const validate = (): boolean => {
    errors.value = {};
    fields.forEach(([field, message]) => { if (!String(form[field] ?? '').trim()) errors.value[String(field)] = message; });
    if (!/^\d{10}$/.test(form.phone)) errors.value.phone = 'Ingresa exactamente 10 dígitos.';
    if (!/^\d{5}$/.test(form.postal_code)) errors.value.postal_code = 'Ingresa exactamente 5 dígitos.';
    if (Object.keys(errors.value).length) { warning('Revisa los datos de la dirección.'); return false; }
    return true;
};
const submit = (): void => {
    if (!validate()) return;
    const options = { preserveScroll: true, onSuccess: () => { if (!props.address) form.reset(); emit('saved'); } };
    if (props.address?.id) form.put(`/direcciones/${props.address.id}`, options); else form.post('/direcciones', options);
};
</script>

<template><form class="address-form d-flex flex-column gap-3 p-4 mt-4" novalidate @submit.prevent="submit"><div><h3 class="fs-5 fw-bold mb-1">{{ address ? 'Editar dirección' : 'Nueva dirección' }}</h3><p class="small mb-0">Todos los pedidos se realizan dentro de México.</p></div><div class="row g-3">
    <div class="col-12 col-md-8"><BaseField id="recipient" label="Nombre de quien recibe"><input id="recipient" v-model="form.recipient_name" :class="['field-control',{invalid:errors.recipient_name}]"><small v-if="errors.recipient_name" class="text-danger">{{errors.recipient_name}}</small></BaseField></div>
    <div class="col-12 col-md-4"><BaseField id="address-phone" label="Teléfono"><input id="address-phone" v-model="form.phone" :class="['field-control',{invalid:errors.phone}]" inputmode="numeric"><small v-if="errors.phone" class="text-danger">{{errors.phone}}</small></BaseField></div>
    <div class="col-12 col-md-8"><BaseField id="street" label="Calle"><input id="street" v-model="form.street" :class="['field-control',{invalid:errors.street}]"></BaseField></div><div class="col-6 col-md-2"><BaseField id="exterior" label="Núm. exterior"><input id="exterior" v-model="form.exterior_number" :class="['field-control',{invalid:errors.exterior_number}]"></BaseField></div><div class="col-6 col-md-2"><BaseField id="interior" label="Interior"><input id="interior" v-model="form.interior_number" class="field-control"></BaseField></div>
    <div class="col-12 col-md-6"><BaseField id="neighborhood" label="Colonia"><input id="neighborhood" v-model="form.neighborhood" :class="['field-control',{invalid:errors.neighborhood}]"></BaseField></div><div class="col-12 col-md-6"><BaseField id="municipality" label="Municipio"><input id="municipality" v-model="form.municipality" :class="['field-control',{invalid:errors.municipality}]"></BaseField></div>
    <div class="col-12 col-md-6"><BaseField id="state" label="Estado"><select id="state" v-model="form.state_id" :class="['field-control',{invalid:errors.state_id}]"><option value="" disabled>Selecciona un estado</option><option v-for="state in states" :key="state.id" :value="state.id">{{state.name}}</option></select></BaseField></div><div class="col-12 col-md-3"><BaseField id="postal-code" label="Código postal"><input id="postal-code" v-model="form.postal_code" :class="['field-control',{invalid:errors.postal_code}]" inputmode="numeric"><small v-if="errors.postal_code" class="text-danger">{{errors.postal_code}}</small></BaseField></div><div class="col-12 col-md-3"><BaseField id="label" label="Etiqueta"><input id="label" v-model="form.label" :class="['field-control',{invalid:errors.label}]"></BaseField></div>
</div><label class="d-flex gap-2"><input v-model="form.is_default" type="checkbox"> Usar como dirección predeterminada</label><small v-if="Object.keys(form.errors).length" class="text-danger">El servidor encontró datos que deben corregirse.</small><button type="submit" class="address-form__button align-self-start px-4 py-2 border-0 fw-bold" :disabled="form.processing">{{address?'Actualizar':'Guardar'}} dirección</button></form></template>
<style scoped>.address-form{background:var(--fondo-azul-suave);border:1px solid var(--gris-medio);border-radius:1rem}.address-form p{color:var(--gris-texto)}.address-form__button{color:var(--blanco);background:var(--azul-petroleo);border-radius:.7rem}.invalid{border-color:var(--rojo)!important}</style>
