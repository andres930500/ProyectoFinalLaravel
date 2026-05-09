<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    spaces: {
        type: Array,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    types: {
        type: Array,
        required: true,
    },
});

function updateFilter(key, value) {
    router.get(route('spaces.index'), {
        ...props.filters,
        [key]: value || undefined,
    }, {
        preserveScroll: true,
        preserveState: true,
    });
}
</script>

<template>
    <Head title="Espacios disponibles" />

    <main class="min-h-screen bg-slate-50 px-6 py-10 text-slate-900">
        <div class="mx-auto max-w-6xl">
            <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold">Canchas de futbol 5</h1>
                    <p class="mt-2 text-sm text-slate-600">Consulta canchas, filtra por tipo y revisa disponibilidad para reservar.</p>
                </div>
                <Link :href="route('login')" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">Ingresar</Link>
            </header>

            <section class="mb-6 grid gap-4 rounded border border-slate-200 bg-white p-4 sm:grid-cols-2">
                <label class="text-sm font-medium text-slate-700">
                    Tipo
                    <select
                        class="mt-1 w-full rounded border-slate-300 text-sm"
                        :value="filters.tipo || ''"
                        @change="updateFilter('tipo', $event.target.value)"
                    >
                        <option value="">Todos</option>
                        <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                    </select>
                </label>

                <label class="text-sm font-medium text-slate-700">
                    Disponibilidad
                    <select
                        class="mt-1 w-full rounded border-slate-300 text-sm"
                        :value="filters.disponibilidad || ''"
                        @change="updateFilter('disponibilidad', $event.target.value)"
                    >
                        <option value="">Todos</option>
                        <option value="disponible">Disponibles</option>
                    </select>
                </label>
            </section>

            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <article v-for="space in spaces" :key="space.slug" class="rounded border border-slate-200 bg-white p-5">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold">{{ space.nombre }}</h2>
                            <p class="text-sm capitalize text-slate-500">{{ space.tipo }}</p>
                        </div>
                        <span
                            class="rounded px-2 py-1 text-xs font-medium"
                            :class="space.disponible ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                        >
                            {{ space.disponible ? 'Disponible' : 'No disponible' }}
                        </span>
                    </div>

                    <p class="text-sm text-slate-600">{{ space.descripcion }}</p>
                    <p class="mt-4 text-sm"><strong>Capacidad:</strong> {{ space.capacidad }} jugadores</p>
                    <p class="mt-1 text-sm"><strong>Horario:</strong> {{ space.disponibilidad }}</p>
                    <p class="mt-1 text-sm"><strong>Ubicacion:</strong> {{ space.ubicacion || 'Por definir' }}</p>
                    <p class="mt-1 text-sm"><strong>Precio/hora:</strong> ${{ Number(space.precio_hora).toLocaleString('es-CO') }}</p>

                    <div class="mt-5 flex gap-3">
                        <Link :href="route('spaces.show', space.slug)" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">Ver detalle</Link>
                        <Link v-if="space.disponible" :href="route('spaces.reservations.create', space.slug)" class="text-sm font-medium text-slate-700 hover:text-slate-950">Reservar cancha</Link>
                    </div>
                </article>
            </section>
        </div>
    </main>
</template>
