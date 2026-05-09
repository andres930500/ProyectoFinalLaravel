<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    space: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.space.name,
    slug: props.space.slug,
    type: props.space.type,
    capacity: props.space.capacity,
    description: props.space.description,
    usage_rules: props.space.usage_rules,
    availability: props.space.availability,
    location: props.space.location,
    price_per_hour: props.space.price_per_hour,
    has_lighting: props.space.has_lighting,
    is_available: props.space.is_available,
});

function submit() {
    form.put(route('admin.spaces.update', props.space.slug));
}
</script>

<template>
    <AppLayout :title="`Editar ${space.name}`">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Editar espacio</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form class="rounded border border-gray-200 bg-white p-6" @submit.prevent="submit">
                    <div class="grid gap-5">
                        <label class="text-sm font-medium text-gray-700">
                            Nombre
                            <input v-model="form.name" type="text" class="mt-1 w-full rounded border-gray-300 text-sm" />
                            <span v-if="form.errors.name" class="mt-1 block text-xs text-red-600">{{ form.errors.name }}</span>
                        </label>

                        <label class="text-sm font-medium text-gray-700">
                            Slug
                            <input v-model="form.slug" type="text" class="mt-1 w-full rounded border-gray-300 text-sm" />
                            <span v-if="form.errors.slug" class="mt-1 block text-xs text-red-600">{{ form.errors.slug }}</span>
                        </label>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="text-sm font-medium text-gray-700">
                                Tipo
                                <input v-model="form.type" type="text" class="mt-1 w-full rounded border-gray-300 text-sm" />
                                <span v-if="form.errors.type" class="mt-1 block text-xs text-red-600">{{ form.errors.type }}</span>
                            </label>

                            <label class="text-sm font-medium text-gray-700">
                                Capacidad
                                <input v-model="form.capacity" type="number" min="1" class="mt-1 w-full rounded border-gray-300 text-sm" />
                                <span v-if="form.errors.capacity" class="mt-1 block text-xs text-red-600">{{ form.errors.capacity }}</span>
                            </label>
                        </div>

                        <label class="text-sm font-medium text-gray-700">
                            Descripcion
                            <textarea v-model="form.description" rows="4" class="mt-1 w-full rounded border-gray-300 text-sm"></textarea>
                            <span v-if="form.errors.description" class="mt-1 block text-xs text-red-600">{{ form.errors.description }}</span>
                        </label>

                        <label class="text-sm font-medium text-gray-700">
                            Reglas de uso
                            <textarea v-model="form.usage_rules" rows="4" class="mt-1 w-full rounded border-gray-300 text-sm"></textarea>
                            <span v-if="form.errors.usage_rules" class="mt-1 block text-xs text-red-600">{{ form.errors.usage_rules }}</span>
                        </label>

                        <label class="text-sm font-medium text-gray-700">
                            Disponibilidad
                            <input v-model="form.availability" type="text" class="mt-1 w-full rounded border-gray-300 text-sm" />
                            <span v-if="form.errors.availability" class="mt-1 block text-xs text-red-600">{{ form.errors.availability }}</span>
                        </label>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="text-sm font-medium text-gray-700">
                                Ubicacion
                                <input v-model="form.location" type="text" class="mt-1 w-full rounded border-gray-300 text-sm" />
                                <span v-if="form.errors.location" class="mt-1 block text-xs text-red-600">{{ form.errors.location }}</span>
                            </label>

                            <label class="text-sm font-medium text-gray-700">
                                Precio por hora
                                <input v-model="form.price_per_hour" type="number" min="0" step="1000" class="mt-1 w-full rounded border-gray-300 text-sm" />
                                <span v-if="form.errors.price_per_hour" class="mt-1 block text-xs text-red-600">{{ form.errors.price_per_hour }}</span>
                            </label>
                        </div>

                        <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            <input v-model="form.has_lighting" type="checkbox" class="rounded border-gray-300 text-gray-900" />
                            Tiene iluminacion
                        </label>

                        <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            <input v-model="form.is_available" type="checkbox" class="rounded border-gray-300 text-gray-900" />
                            Disponible para reservas
                        </label>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700" :disabled="form.processing">
                            Actualizar
                        </button>
                        <Link :href="route('admin.spaces.index')" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancelar</Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
