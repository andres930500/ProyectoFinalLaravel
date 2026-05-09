<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    space: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    nombre: '',
    email: '',
    telefono: '',
    equipo: '',
    fecha: '',
    hora_inicio: '',
    hora_fin: '',
    asistentes: 1,
    comentarios: '',
});

function submit() {
    form.post(route('spaces.reservations.store', props.space.slug), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head :title="`Reservar ${space.nombre}`" />

    <main class="min-h-screen bg-slate-50 px-6 py-10 text-slate-900">
        <div class="mx-auto max-w-3xl">
            <Link :href="route('spaces.show', space.slug)" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">Volver al detalle</Link>

            <section class="mt-6 rounded border border-slate-200 bg-white p-6">
                <h1 class="text-3xl font-semibold">Realizar reserva</h1>
                <p class="mt-2 text-sm text-slate-600">{{ space.nombre }} · {{ space.ubicacion }} · ${{ Number(space.precio_hora).toLocaleString('es-CO') }} por hora</p>

                <form class="mt-8 grid gap-5" @submit.prevent="submit">
                    <label class="text-sm font-medium text-slate-700">
                        Nombre
                        <input v-model="form.nombre" type="text" class="mt-1 w-full rounded border-slate-300 text-sm" />
                        <span v-if="form.errors.nombre" class="mt-1 block text-xs text-red-600">{{ form.errors.nombre }}</span>
                    </label>

                    <label class="text-sm font-medium text-slate-700">
                        Correo electronico
                        <input v-model="form.email" type="email" class="mt-1 w-full rounded border-slate-300 text-sm" />
                        <span v-if="form.errors.email" class="mt-1 block text-xs text-red-600">{{ form.errors.email }}</span>
                    </label>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="text-sm font-medium text-slate-700">
                            Telefono
                            <input v-model="form.telefono" type="text" class="mt-1 w-full rounded border-slate-300 text-sm" />
                            <span v-if="form.errors.telefono" class="mt-1 block text-xs text-red-600">{{ form.errors.telefono }}</span>
                        </label>

                        <label class="text-sm font-medium text-slate-700">
                            Nombre del equipo
                            <input v-model="form.equipo" type="text" class="mt-1 w-full rounded border-slate-300 text-sm" />
                            <span v-if="form.errors.equipo" class="mt-1 block text-xs text-red-600">{{ form.errors.equipo }}</span>
                        </label>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <label class="text-sm font-medium text-slate-700">
                            Fecha
                            <input v-model="form.fecha" type="date" class="mt-1 w-full rounded border-slate-300 text-sm" />
                            <span v-if="form.errors.fecha" class="mt-1 block text-xs text-red-600">{{ form.errors.fecha }}</span>
                        </label>

                        <label class="text-sm font-medium text-slate-700">
                            Inicio
                            <input v-model="form.hora_inicio" type="time" class="mt-1 w-full rounded border-slate-300 text-sm" />
                            <span v-if="form.errors.hora_inicio" class="mt-1 block text-xs text-red-600">{{ form.errors.hora_inicio }}</span>
                        </label>

                        <label class="text-sm font-medium text-slate-700">
                            Fin
                            <input v-model="form.hora_fin" type="time" class="mt-1 w-full rounded border-slate-300 text-sm" />
                            <span v-if="form.errors.hora_fin" class="mt-1 block text-xs text-red-600">{{ form.errors.hora_fin }}</span>
                        </label>
                    </div>

                    <label class="text-sm font-medium text-slate-700">
                        Jugadores
                        <input v-model="form.asistentes" type="number" min="1" :max="space.capacidad" class="mt-1 w-full rounded border-slate-300 text-sm" />
                        <span v-if="form.errors.asistentes" class="mt-1 block text-xs text-red-600">{{ form.errors.asistentes }}</span>
                    </label>

                    <label class="text-sm font-medium text-slate-700">
                        Comentarios
                        <textarea v-model="form.comentarios" rows="4" class="mt-1 w-full rounded border-slate-300 text-sm"></textarea>
                        <span v-if="form.errors.comentarios" class="mt-1 block text-xs text-red-600">{{ form.errors.comentarios }}</span>
                    </label>

                    <button
                        type="submit"
                        class="w-fit rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        Enviar solicitud
                    </button>
                </form>
            </section>
        </div>
    </main>
</template>
