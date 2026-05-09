<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    spaces: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    types: {
        type: Array,
        default: () => [],
    },
});

function updateFilter(key, value) {
    router.get(route('admin.spaces.index'), {
        ...props.filters,
        [key]: value || undefined,
    }, {
        preserveScroll: true,
        preserveState: true,
    });
}

function destroy(space) {
    if (confirm(`Eliminar ${space.name}?`)) {
        router.delete(route('admin.spaces.destroy', space.slug));
    }
}
</script>

<template>
    <AppLayout title="Administrar espacios">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Espacios</h2>
                <Link :href="route('admin.spaces.create')" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Nuevo espacio
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <section class="mb-6 grid gap-4 rounded border border-gray-200 bg-white p-4 sm:grid-cols-3">
                    <label class="text-sm font-medium text-gray-700">
                        Buscar
                        <input
                            type="search"
                            class="mt-1 w-full rounded border-gray-300 text-sm"
                            :value="filters.buscar || ''"
                            @change="updateFilter('buscar', $event.target.value)"
                        />
                    </label>

                    <label class="text-sm font-medium text-gray-700">
                        Tipo
                        <select class="mt-1 w-full rounded border-gray-300 text-sm" :value="filters.tipo || ''" @change="updateFilter('tipo', $event.target.value)">
                            <option value="">Todos</option>
                            <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </label>

                    <label class="text-sm font-medium text-gray-700">
                        Disponibilidad
                        <select class="mt-1 w-full rounded border-gray-300 text-sm" :value="filters.disponibilidad ?? ''" @change="updateFilter('disponibilidad', $event.target.value)">
                            <option value="">Todos</option>
                            <option value="1">Disponible</option>
                            <option value="0">No disponible</option>
                        </select>
                    </label>
                </section>

                <section class="overflow-hidden rounded border border-gray-200 bg-white">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tipo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Capacidad</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Precio</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Reservas</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="space in spaces.data" :key="space.id">
                                <td class="px-4 py-4">
                                    <div class="font-medium text-gray-900">{{ space.name }}</div>
                                    <div class="text-sm text-gray-500">{{ space.slug }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ space.type }}</td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ space.capacity }} jugadores</td>
                                <td class="px-4 py-4 text-sm text-gray-600">${{ Number(space.price_per_hour).toLocaleString('es-CO') }}</td>
                                <td class="px-4 py-4">
                                    <span class="rounded px-2 py-1 text-xs font-medium" :class="space.is_available ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">
                                        {{ space.is_available ? 'Disponible' : 'No disponible' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ space.reservations_count }}</td>
                                <td class="px-4 py-4 text-right text-sm font-medium">
                                    <Link :href="route('spaces.show', space.slug)" class="mr-3 text-gray-600 hover:text-gray-900">Ver</Link>
                                    <Link :href="route('admin.spaces.edit', space.slug)" class="mr-3 text-indigo-600 hover:text-indigo-900">Editar</Link>
                                    <button type="button" class="text-red-600 hover:text-red-900" @click="destroy(space)">Eliminar</button>
                                </td>
                            </tr>
                            <tr v-if="spaces.data.length === 0">
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No hay canchas registradas.</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <nav v-if="spaces.links.length > 3" class="mt-6 flex flex-wrap gap-2">
                    <Link
                        v-for="link in spaces.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        class="rounded border px-3 py-2 text-sm"
                        :class="[link.active ? 'border-gray-900 bg-gray-900 text-white' : 'border-gray-300 bg-white text-gray-700', !link.url ? 'pointer-events-none opacity-50' : '']"
                        v-html="link.label"
                    />
                </nav>
            </div>
        </div>
    </AppLayout>
</template>
