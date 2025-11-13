<script setup>
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    reservation: Object,
});

const form = useForm({});

const cancelReservation = () => {
    if (confirm("Are you sure you want to cancel this reservation?")) {
        form.post(`/reservations/${props.reservation.id}/cancel`);
    }
};

const formatDate = (date) => {
    return new Date(date).toLocaleString("id-ID", {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};

const getStatusColor = (status) => {
    const colors = {
        pending: "bg-yellow-100 text-yellow-700 border-yellow-300",
        active: "bg-green-100 text-green-700 border-green-300",
        completed: "bg-blue-100 text-blue-700 border-blue-300",
        cancelled: "bg-red-100 text-red-700 border-red-300",
    };
    return colors[status] || "bg-gray-100 text-gray-700 border-gray-300";
};
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8 max-w-2xl mx-auto">
            <button
                @click="$inertia.visit('/reservations')"
                class="flex items-center gap-2 text-blue-600 hover:text-blue-800 mb-4 font-medium"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 19l-7-7 7-7"
                    />
                </svg>
                Back to Reservations
            </button>

            <div class="text-center mb-6">
                <span
                    :class="[
                        'inline-block px-6 py-2 rounded-full text-sm font-bold border-2',
                        getStatusColor(reservation.status),
                    ]"
                >
                    {{ reservation.status.toUpperCase() }}
                </span>
            </div>

            <div
                v-if="
                    reservation.payment &&
                    reservation.payment.payment_status === 'completed'
                "
                class="bg-green-50 border-2 border-green-200 rounded-2xl p-6 mb-6 text-center"
            >
                <svg
                    class="w-16 h-16 mx-auto text-green-600 mb-3"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                </svg>
                <h2 class="text-2xl font-bold text-green-900 mb-2">
                    Reservation Confirmed!
                </h2>
                <p class="text-green-700">
                    Your parking spot has been reserved successfully.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="font-bold text-xl mb-4 text-gray-900">
                    Parking Location
                </h2>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                    {{ reservation.location.name }}
                </h3>
                <p class="text-gray-600 flex items-center gap-2 mb-4">
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                    </svg>
                    {{ reservation.location.address }}
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-sm text-gray-600 mb-1">Parking Spot</p>
                        <p class="text-2xl font-bold text-blue-600">
                            {{ reservation.spot?.spot_number }}
                        </p>
                    </div>
                    <div class="bg-purple-50 rounded-xl p-4">
                        <p class="text-sm text-gray-600 mb-1">Zone</p>
                        <p class="text-sm font-bold text-purple-600">
                            {{ reservation.spot?.zone_type }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="font-bold text-xl mb-4 text-gray-900">
                    Reservation Details
                </h2>

                <div class="space-y-3">
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Vehicle</span>
                        <span class="font-semibold">{{
                            reservation.vehicle.license_plate
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Vehicle Type</span>
                        <span class="font-semibold">{{
                            reservation.vehicle.vehicle_type
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Start Time</span>
                        <span class="font-semibold text-right text-sm">{{
                            formatDate(reservation.start_time)
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">End Time</span>
                        <span class="font-semibold text-right text-sm">{{
                            formatDate(reservation.end_time)
                        }}</span>
                    </div>
                </div>
            </div>

            <div
                v-if="reservation.payment"
                class="bg-white rounded-2xl shadow-lg p-6 mb-6"
            >
                <h2 class="font-bold text-xl mb-4 text-gray-900">
                    Payment Information
                </h2>

                <div class="space-y-3">
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Amount</span>
                        <span class="font-semibold"
                            >Rp
                            {{
                                reservation.payment.amount.toLocaleString(
                                    "id-ID"
                                )
                            }}</span
                        >
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Payment Method</span>
                        <span class="font-semibold capitalize">{{
                            reservation.payment.payment_method.replace("_", " ")
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Transaction ID</span>
                        <span class="font-semibold text-sm">{{
                            reservation.payment.transaction_id
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Payment Status</span>
                        <span
                            :class="[
                                'px-3 py-1 rounded-full text-xs font-semibold',
                                reservation.payment.payment_status ===
                                'completed'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700',
                            ]"
                        >
                            {{ reservation.payment.payment_status }}
                        </span>
                    </div>
                </div>
            </div>

            <div
                v-if="
                    reservation.status === 'pending' ||
                    reservation.status === 'active'
                "
                class="flex gap-3"
            >
                <button
                    @click="cancelReservation"
                    :disabled="form.processing"
                    class="flex-1 py-4 bg-red-50 text-red-700 rounded-xl hover:bg-red-100 transition-colors font-semibold disabled:opacity-50"
                >
                    Cancel Reservation
                </button>
            </div>

            <button
                v-if="reservation.status === 'completed'"
                @click="
                    $inertia.visit(
                        `/parking-locations/${reservation.location.id}`
                    )
                "
                class="w-full py-4 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-semibold mt-6"
            >
                Book Again
            </button>
        </div>
    </AppLayout>
</template>
