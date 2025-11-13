<script setup>
import { ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";

defineProps({
    reservations: Array,
});

const getStatusColor = (status) => {
    const colors = {
        pending: "bg-yellow-100 text-yellow-700",
        active: "bg-green-100 text-green-700",
        completed: "bg-blue-100 text-blue-700",
        cancelled: "bg-red-100 text-red-700",
    };
    return colors[status] || "bg-gray-100 text-gray-700";
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    My Reservations
                </h1>
                <p class="text-gray-600">
                    View and manage your parking reservations
                </p>
            </div>

            <div
                v-if="reservations.length === 0"
                class="bg-white rounded-2xl shadow-md p-12 text-center"
            >
                <svg
                    class="w-20 h-20 mx-auto text-gray-300 mb-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    No Reservations Yet
                </h3>
                <p class="text-gray-500 mb-6">
                    Start by finding a parking spot
                </p>
                <button
                    @click="$inertia.visit('/')"
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors"
                >
                    Find Parking
                </button>
            </div>

            <div v-else class="space-y-4">
                <div
                    v-for="reservation in reservations"
                    :key="reservation.id"
                    @click="$inertia.visit(`/reservations/${reservation.id}`)"
                    class="bg-white rounded-2xl shadow-md hover:shadow-lg transition-all cursor-pointer overflow-hidden"
                >
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3
                                    class="font-bold text-lg text-gray-900 mb-1"
                                >
                                    {{ reservation.location.name }}
                                </h3>
                                <p class="text-sm text-gray-600">
                                    {{ reservation.location.city }}
                                </p>
                            </div>
                            <span
                                :class="[
                                    'px-3 py-1 rounded-full text-xs font-semibold',
                                    getStatusColor(reservation.status),
                                ]"
                            >
                                {{ reservation.status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                            <div>
                                <p class="text-gray-500">Spot</p>
                                <p class="font-semibold">
                                    {{ reservation.spot?.spot_number || "N/A" }}
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-500">Vehicle</p>
                                <p class="font-semibold">
                                    {{ reservation.vehicle.license_plate }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-between pt-3 border-t border-gray-100"
                        >
                            <div class="text-sm">
                                <p class="text-gray-500">Start Time</p>
                                <p class="font-semibold">
                                    {{ formatDate(reservation.start_time) }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-blue-600">
                                    Rp
                                    {{
                                        reservation.total_amount?.toLocaleString(
                                            "id-ID"
                                        )
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
