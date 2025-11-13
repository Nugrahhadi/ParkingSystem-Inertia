<script setup>
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    reservation: Object,
});

const form = useForm({
    reservation_id: props.reservation.id,
    payment_method: "ewallet",
});

const paymentMethods = [
    {
        value: "ewallet",
        label: "E-Wallet",
        icon: "📱",
        description: "GoPay, OVO, DANA, ShopeePay",
    },
    {
        value: "card",
        label: "Credit/Debit Card",
        icon: "💳",
        description: "Visa, Mastercard, JCB",
    },
    {
        value: "bank_transfer",
        label: "Bank Transfer",
        icon: "🏦",
        description: "BCA, Mandiri, BNI, BRI",
    },
    {
        value: "cash",
        label: "Cash",
        icon: "💵",
        description: "Pay at location",
    },
];

const submit = () => {
    form.post("/payments");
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
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8 max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Complete Payment
                </h1>
                <p class="text-gray-600">
                    Choose your preferred payment method
                </p>
            </div>

            <!-- Reservation Details -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="font-bold text-lg mb-4 text-gray-900">
                    Reservation Details
                </h2>

                <div class="space-y-3">
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Location</span>
                        <span class="font-semibold text-right">{{
                            reservation.location.name
                        }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Parking Spot</span>
                        <span class="font-semibold">{{
                            reservation.spot.spot_number
                        }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Zone</span>
                        <span class="font-semibold">{{
                            reservation.spot.zone_type
                        }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Vehicle</span>
                        <span class="font-semibold">{{
                            reservation.vehicle.license_plate
                        }}</span>
                    </div>

                    <div class="h-px bg-gray-200 my-3"></div>

                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Start Time</span>
                        <span class="font-semibold text-right text-sm">{{
                            formatDate(reservation.start_time)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">End Time</span>
                        <span class="font-semibold text-right text-sm">{{
                            formatDate(reservation.end_time)
                        }}</span>
                    </div>

                    <div class="h-px bg-gray-200 my-3"></div>

                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-gray-900"
                            >Total Amount</span
                        >
                        <span class="text-2xl font-bold text-blue-600">
                            Rp
                            {{
                                reservation.total_amount.toLocaleString("id-ID")
                            }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <form @submit.prevent="submit">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="font-bold text-lg mb-4 text-gray-900">
                        Payment Method
                    </h2>

                    <div class="space-y-3">
                        <div
                            v-for="method in paymentMethods"
                            :key="method.value"
                            @click="form.payment_method = method.value"
                            :class="[
                                'p-4 rounded-xl border-2 cursor-pointer transition-all',
                                form.payment_method === method.value
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-gray-200 hover:border-blue-300',
                            ]"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-full flex items-center justify-center text-2xl',
                                            form.payment_method === method.value
                                                ? 'bg-blue-500'
                                                : 'bg-gray-100',
                                        ]"
                                    >
                                        {{ method.icon }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">
                                            {{ method.label }}
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            {{ method.description }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    v-if="form.payment_method === method.value"
                                    class="text-blue-500"
                                >
                                    <svg
                                        class="w-6 h-6"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-4 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                >
                    <span v-if="form.processing">Processing Payment...</span>
                    <span v-else>Confirm Payment</span>
                </button>

                <!-- Info Note -->
                <p class="text-center text-sm text-gray-500 mt-4">
                    🔒 Your payment is secure and encrypted
                </p>
            </form>
        </div>
    </AppLayout>
</template>
