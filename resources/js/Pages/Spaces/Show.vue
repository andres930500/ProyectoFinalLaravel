<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    space: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="space.nombre" />

    <main class="min-h-screen bg-slate-50 px-6 py-10 text-slate-900">
        <div class="mx-auto max-w-4xl">
            <Link :href="route('spaces.index')" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">Volver al listado</Link>

            <section class="mt-6 rounded border border-slate-200 bg-white p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-semibold">{{ space.nombre }}</h1>
                        <p class="mt-2 text-sm capitalize text-slate-500">{{ space.tipo }}</p>
                    </div>
                    <span
                        class="w-fit rounded px-2 py-1 text-xs font-medium"
                        :class="space.disponible ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                    >
                        {{ space.disponible ? 'Disponible' : 'No disponible' }}
                    </span>
                </div>

                <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Capacidad</dt>
                        <dd class="mt-1 text-base">{{ space.capacidad }} jugadores</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Disponibilidad</dt>
                        <dd class="mt-1 text-base">{{ space.disponibilidad }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Ubicacion</dt>
                        <dd class="mt-1 text-base">{{ space.ubicacion || 'Por definir' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Precio por hora</dt>
                        <dd class="mt-1 text-base">${{ Number(space.precio_hora).toLocaleString('es-CO') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Iluminacion</dt>
                        <dd class="mt-1 text-base">{{ space.iluminacion ? 'Disponible' : 'No disponible' }}</dd>
                    </div>
                </dl>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold">Descripcion</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ space.descripcion }}</p>
                </div>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold">Reglas de uso</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-600">
                        <li v-for="rule in space.reglas_uso" :key="rule">{{ rule }}</li>
                    </ul>
                </div>

                <div class="mt-8">
                    <Link
                        v-if="space.disponible"
                        :href="route('spaces.reservations.create', space.slug)"
                        class="inline-flex rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700"
                    >
                        Reservar cancha
                    </Link>
                </div>
            </section>
        </div>
    </main>
</template>
