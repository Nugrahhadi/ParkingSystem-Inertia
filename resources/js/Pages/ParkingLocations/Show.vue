<script setup>
import { ref, computed } from "vue";
import { router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    location: Object,
    spotsByZone: Object,
    availableByZone: Object,
});

const selectedZone = ref(null);
const selectedSpot = ref(null);

const zones = computed(() => Object.keys(props.spotsByZone));

const selectSpot = (spot) => {
    if (spot.status === "available") {
        selectedSpot.value = spot;
    }
};

const proceedToReservation = () => {
    if (selectedSpot.value) {
        router.visit(
            `/reservations/create?location_id=${props.location.id}&spot_id=${selectedSpot.value.id}`
        );
    }
};

const getZoneIcon = (zone) => {
    const icons = {
        "VIP Royal Zone": "👑",
        "Entertainment District": "🎬",
        "Shopping Paradise": "🛍️",
        "Culinary Heaven": "🍽️",
        "Electric Vehicle Station": "⚡",
        "Regular Parking": "🚗",
    };
    return icons[zone] || "🅿️";
};

const getZoneColor = (zone) => {
    const colors = {
        "VIP Royal Zone": "from-yellow-400 to-yellow-600",
        "Entertainment District": "from-purple-400 to-purple-600",
        "Shopping Paradise": "from-pink-400 to-pink-600",
        "Culinary Heaven": "from-orange-400 to-orange-600",
        "Electric Vehicle Station": "from-green-400 to-green-600",
        "Regular Parking": "from-blue-400 to-blue-600",
    };
    return colors[zone] || "from-gray-400 to-gray-600";
};

const getSpotStatusColor = (status) => {
    const colors = {
        available: "bg-green-500 hover:bg-green-600 cursor-pointer",
        occupied: "bg-red-500 cursor-not-allowed opacity-50",
        reserved: "bg-yellow-500 cursor-not-allowed opacity-50",
        maintenance: "bg-gray-500 cursor-not-allowed opacity-50",
    };
    return colors[status] || "bg-gray-500";
};
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8">
            <!-- Back Button -->
            <button
                @click="$inertia.visit('/')"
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
                Back to Locations
            </button>

            <!-- Location Header -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
                <div
                    class="relative h-64 bg-gradient-to-br from-blue-100 to-blue-200"
                >
                    <img
                        v-if="location.image_url"
                        :src="location.image_url"
                        :alt="location.name"
                        class="w-full h-full object-cover"
                        @error="$event.target.style.display = 'none'"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"
                    ></div>
                    <div
                        class="absolute bottom-0 left-0 right-0 p-6 text-white"
                    >
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium"
                            >
                                {{ location.city }}
                            </span>
                        </div>
                        <h1 class="text-3xl font-bold mb-2">
                            {{ location.name }}
                        </h1>
                        <p class="text-white/90 flex items-center gap-2">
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
                            {{ location.address }}
                        </p>
                    </div>
                </div>

                <!-- Stats -->
                <div class="p-6 grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-600">
                            {{ location.total_spots }}
                        </p>
                        <p class="text-sm text-gray-600">Total Spots</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">
                            {{ location.available_spots }}
                        </p>
                        <p class="text-sm text-gray-600">Available</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-600">
                            Rp
                            {{
                                location.price_per_hour.toLocaleString("id-ID")
                            }}
                        </p>
                        <p class="text-sm text-gray-600">Per Hour</p>
                    </div>
                </div>
            </div>

            <!-- Zone Selection -->
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    Select Parking Zone
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <button
                        v-for="zone in zones"
                        :key="zone"
                        @click="selectedZone = zone"
                        :class="[
                            'p-4 rounded-xl text-left transition-all transform hover:scale-105',
                            selectedZone === zone
                                ? `bg-gradient-to-r ${getZoneColor(
                                      zone
                                  )} text-white shadow-lg`
                                : 'bg-white border-2 border-gray-200 hover:border-blue-300',
                        ]"
                    >
                        <div class="text-2xl mb-2">{{ getZoneIcon(zone) }}</div>
                        <h3
                            :class="[
                                'font-bold text-sm mb-1',
                                selectedZone === zone
                                    ? 'text-white'
                                    : 'text-gray-900',
                            ]"
                        >
                            {{ zone }}
                        </h3>
                        <p
                            :class="[
                                'text-xs',
                                selectedZone === zone
                                    ? 'text-white/90'
                                    : 'text-gray-600',
                            ]"
                        >
                            {{ availableByZone[zone] }} /
                            {{ spotsByZone[zone].length }} available
                        </p>
                    </button>
                </div>
            </div>

            <!-- Parking Spots Grid -->
            <div v-if="selectedZone" class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ selectedZone }} - Parking Spots
                    </h2>

                    <!-- Legend -->
                    <div class="flex gap-3 text-xs">
                        <div class="flex items-center gap-1">
                            <div class="w-4 h-4 bg-green-500 rounded"></div>
                            <span>Available</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-4 h-4 bg-red-500 rounded"></div>
                            <span>Occupied</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-4 h-4 bg-yellow-500 rounded"></div>
                            <span>Reserved</span>
                        </div>
                    </div>
                </div>

                <!-- Spots Grid -->
                <div
                    class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3 mb-6"
                >
                    <button
                        v-for="spot in spotsByZone[selectedZone]"
                        :key="spot.id"
                        @click="selectSpot(spot)"
                        :class="[
                            'aspect-square rounded-lg flex flex-col items-center justify-center transition-all transform',
                            getSpotStatusColor(spot.status),
                            selectedSpot?.id === spot.id
                                ? 'ring-4 ring-blue-600 scale-110'
                                : '',
                            spot.status === 'available'
                                ? 'hover:scale-105'
                                : '',
                        ]"
                        :disabled="spot.status !== 'available'"
                    >
                        <svg
                            class="w-6 h-6 text-white mb-1"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"
                            />
                            <path
                                d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"
                            />
                        </svg>
                        <span class="text-xs font-bold text-white">{{
                            spot.spot_number
                        }}</span>
                    </button>
                </div>

                <!-- Selected Spot Info -->
                <div
                    v-if="selectedSpot"
                    class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">
                                Selected Spot: {{ selectedSpot.spot_number }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                Zone: {{ selectedSpot.zone_type }}
                            </p>
                        </div>
                        <button
                            @click="proceedToReservation"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl font-semibold hover:shadow-lg transform hover:scale-105 transition-all"
                        >
                            Reserve This Spot
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="bg-white rounded-2xl shadow-lg p-12 text-center">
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
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                    />
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    Select a Zone
                </h3>
                <p class="text-gray-500">
                    Choose a parking zone above to view available spots
                </p>
            </div>
        </div>
    </AppLayout>
</template>
