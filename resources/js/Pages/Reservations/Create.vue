<script setup>
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    location: Object,
    spot: Object,
    vehicles: Array,
});

const form = useForm({
    location_id: props.location.id,
    spot_id: props.spot.id,
    vehicle_id: props.vehicles.find((v) => v.is_default)?.id || null,
    start_time: "",
    duration_hours: 1,
});

const totalAmount = computed(() => {
    return props.location.price_per_hour * form.duration_hours;
});

const submit = () => {
    form.post("/reservations");
};

const minDateTime = new Date().toISOString().slice(0, 16);
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8 max-w-2xl mx-auto">
            <div class="mb-6">
                <button
                    @click="$inertia.visit(`/parking-locations/${location.id}`)"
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
                    Back
                </button>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Create Reservation
                </h1>
                <p class="text-gray-600">
                    Complete the form to reserve your parking spot
                </p>
            </div>

            <div
                class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-2xl p-6 mb-6 shadow-lg"
            >
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold mb-1">
                            {{ location.name }}
                        </h2>
                        <p class="text-blue-100 text-sm">
                            {{ location.address }}
                        </p>
                    </div>
                    <div
                        class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl text-center"
                    >
                        <p class="text-xs text-blue-100">Spot</p>
                        <p class="text-xl font-bold">{{ spot.spot_number }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span
                        class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full"
                    >
                        {{ spot.zone_type }}
                    </span>
                    <span
                        class="px-3 py-1 bg-green-400/30 backdrop-blur-sm rounded-full"
                    >
                        ✓ Available
                    </span>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-3"
                    >
                        Select Vehicle *
                    </label>

                    <div v-if="vehicles.length === 0" class="text-center py-8">
                        <svg
                            class="w-16 h-16 mx-auto text-gray-300 mb-3"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                            />
                        </svg>
                        <p class="text-gray-600 mb-4">
                            No vehicles found. Please add a vehicle first.
                        </p>
                        <button
                            type="button"
                            @click="$inertia.visit('/vehicles')"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            Add Vehicle
                        </button>
                    </div>

                    <div v-else class="space-y-3">
                        <div
                            v-for="vehicle in vehicles"
                            :key="vehicle.id"
                            @click="form.vehicle_id = vehicle.id"
                            :class="[
                                'p-4 rounded-xl border-2 cursor-pointer transition-all',
                                form.vehicle_id === vehicle.id
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-gray-200 hover:border-blue-300',
                            ]"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-full flex items-center justify-center',
                                            form.vehicle_id === vehicle.id
                                                ? 'bg-blue-500'
                                                : 'bg-gray-200',
                                        ]"
                                    >
                                        <svg
                                            :class="[
                                                'w-6 h-6',
                                                form.vehicle_id === vehicle.id
                                                    ? 'text-white'
                                                    : 'text-gray-600',
                                            ]"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"
                                            />
                                            <path
                                                d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3z"
                                            />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">
                                            {{
                                                vehicle.vehicle_name ||
                                                vehicle.vehicle_type
                                            }}
                                            <span
                                                v-if="vehicle.is_default"
                                                class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full"
                                                >Default</span
                                            >
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            {{ vehicle.license_plate }} •
                                            {{ vehicle.vehicle_type }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    v-if="form.vehicle_id === vehicle.id"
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
                    <div
                        v-if="form.errors.vehicle_id"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.vehicle_id }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-3"
                    >
                        Start Time *
                    </label>
                    <input
                        v-model="form.start_time"
                        type="datetime-local"
                        :min="minDateTime"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 transition-colors"
                    />
                    <div
                        v-if="form.errors.start_time"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.start_time }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-3"
                    >
                        Duration (Hours) *
                    </label>
                    <div class="grid grid-cols-4 gap-3">
                        <button
                            v-for="hour in [1, 2, 3, 4, 6, 8, 12, 24]"
                            :key="hour"
                            type="button"
                            @click="form.duration_hours = hour"
                            :class="[
                                'py-3 rounded-xl font-semibold transition-all',
                                form.duration_hours === hour
                                    ? 'bg-blue-500 text-white shadow-lg scale-105'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                            ]"
                        >
                            {{ hour }}h
                        </button>
                    </div>
                    <div
                        v-if="form.errors.duration_hours"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.duration_hours }}
                    </div>
                </div>

                <div
                    class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-6"
                >
                    <h3 class="font-bold text-gray-900 mb-4">
                        Reservation Summary
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price per hour</span>
                            <span class="font-semibold"
                                >Rp
                                {{
                                    location.price_per_hour.toLocaleString(
                                        "id-ID"
                                    )
                                }}</span
                            >
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Duration</span>
                            <span class="font-semibold"
                                >{{ form.duration_hours }} hour(s)</span
                            >
                        </div>
                        <div class="h-px bg-blue-200 my-3"></div>
                        <div class="flex justify-between text-lg">
                            <span class="font-bold text-gray-900"
                                >Total Amount</span
                            >
                            <span class="font-bold text-blue-600"
                                >Rp
                                {{ totalAmount.toLocaleString("id-ID") }}</span
                            >
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing || vehicles.length === 0"
                    class="w-full py-4 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                >
                    <span v-if="form.processing">Processing...</span>
                    <span v-else>Proceed to Payment</span>
                </button>
            </form>
        </div>
    </AppLayout>
</template>
