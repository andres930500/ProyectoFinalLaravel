<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    reservations: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    statuses: {
        type: Array,
        required: true,
    },
    spaces: {
        type: Array,
        default: () => [],
    },
});

function updateFilter(key, value) {
    router.get(route('admin.reservations.index'), {
        ...props.filters,
        [key]: value || undefined,
    }, {
        preserveScroll: true,
        preserveState: true,
    });
}

function updateStatus(reservation, status) {
    router.patch(route('admin.reservations.update-status', reservation.id), { status }, {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Reservas">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Reservas</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <section class="mb-6 grid gap-4 rounded border border-gray-200 bg-white p-4 sm:grid-cols-2">
                    <label class="text-sm font-medium text-gray-700">
                        Estado
                        <select class="mt-1 w-full rounded border-gray-300 text-sm" :value="filters.estado || ''" @change="updateFilter('estado', $event.target.value)">
                            <option value="">Todos</option>
                            <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                        </select>
                    </label>

                    <label class="text-sm font-medium text-gray-700">
                        Cancha
                        <select class="mt-1 w-full rounded border-gray-300 text-sm" :value="filters.espacio || ''" @change="updateFilter('espacio', $event.target.value)">
                            <option value="">Todas</option>
                            <option v-for="space in spaces" :key="space.slug" :value="space.slug">{{ space.name }}</option>
                        </select>
                    </label>
                </section>

                <section class="overflow-hidden rounded border border-gray-200 bg-white">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Solicitante</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Equipo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Espacio</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Fecha</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Horario</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Asistentes</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="reservation in reservations.data" :key="reservation.id">
                                <td class="px-4 py-4">
                                    <div class="font-medium text-gray-900">{{ reservation.requester_name }}</div>
                                    <div class="text-sm text-gray-500">{{ reservation.requester_email }}</div>
                                    <div class="text-sm text-gray-500">{{ reservation.requester_phone || 'Sin telefono' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ reservation.team_name || 'Sin equipo' }}</td>
                                <td class="px-4 py-4">
                                    <Link :href="route('admin.spaces.edit', reservation.space.slug)" class="font-medium text-indigo-600 hover:text-indigo-900">
                                        {{ reservation.space.name }}
                                    </Link>
                                    <div class="text-sm text-gray-500">{{ reservation.space.type }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ reservation.reservation_date }}</td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ reservation.starts_at }} - {{ reservation.ends_at }}</td>
                                <td class="px-4 py-4 text-sm text-gray-600">{{ reservation.attendees }}</td>
                                <td class="px-4 py-4">
                                    <select class="rounded border-gray-300 text-sm" :value="reservation.status" @change="updateStatus(reservation, $event.target.value)">
                                        <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                                    </select>
                                </td>
                            </tr>
                            <tr v-if="reservations.data.length === 0">
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No hay reservas registradas.</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <nav v-if="reservations.links.length > 3" class="mt-6 flex flex-wrap gap-2">
                    <Link
                        v-for="link in reservations.links"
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
