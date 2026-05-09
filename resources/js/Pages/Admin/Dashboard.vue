<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    metrics: {
        type: Object,
        required: true,
    },
    latestReservations: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <AppLayout title="Panel administrativo">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Panel administrativo</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">Canchas</p>
                        <p class="mt-2 text-3xl font-semibold">{{ metrics.spaces }}</p>
                    </article>
                    <article class="rounded border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">Disponibles</p>
                        <p class="mt-2 text-3xl font-semibold">{{ metrics.available_spaces }}</p>
                    </article>
                    <article class="rounded border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">Reservas</p>
                        <p class="mt-2 text-3xl font-semibold">{{ metrics.reservations }}</p>
                    </article>
                    <article class="rounded border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">Pendientes</p>
                        <p class="mt-2 text-3xl font-semibold">{{ metrics.pending_reservations }}</p>
                    </article>
                </section>

                <section class="mt-8 rounded border border-gray-200 bg-white">
                    <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">Reservas recientes</h3>
                        <Link :href="route('admin.reservations.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Ver todas</Link>
                    </div>

                    <div class="divide-y divide-gray-200">
                        <div v-for="reservation in latestReservations" :key="reservation.id" class="grid gap-2 px-5 py-4 text-sm sm:grid-cols-4">
                            <div>
                                <p class="font-medium text-gray-900">{{ reservation.requester_name }}</p>
                                <p class="text-gray-500">{{ reservation.team_name || 'Sin equipo' }}</p>
                            </div>
                            <p class="text-gray-700">{{ reservation.space.name }}</p>
                            <p class="text-gray-700">{{ reservation.reservation_date }} · {{ reservation.starts_at }} - {{ reservation.ends_at }}</p>
                            <p class="font-medium text-gray-700">{{ reservation.status }}</p>
                        </div>
                        <p v-if="latestReservations.length === 0" class="px-5 py-8 text-center text-sm text-gray-500">Aun no hay reservas.</p>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
