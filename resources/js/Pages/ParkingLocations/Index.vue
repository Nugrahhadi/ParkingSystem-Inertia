<script setup>
import { ref, computed } from "vue";
import { router } from "@inertiajs/vue3";
import PublicLayout from "@/Layouts/PublicLayout.vue";

const props = defineProps({
    locations: Array,
    cities: Array,
    filters: Object,
});

const selectedCity = ref(props.filters?.city || "");
const searchQuery = ref(props.filters?.search || "");

const filteredLocations = computed(() => {
    let result = props.locations;

    if (selectedCity.value) {
        result = result.filter((loc) => loc.city === selectedCity.value);
    }

    if (searchQuery.value) {
        result = result.filter((loc) =>
            loc.name.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }

    return result;
});

const filterByCity = (city) => {
    selectedCity.value = city === selectedCity.value ? "" : city;
    applyFilters();
};

const applyFilters = () => {
    router.get(
        "/",
        {
            city: selectedCity.value,
            search: searchQuery.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const getAvailableSpots = (location) => {
    return (
        location.parking_spots?.filter((spot) => spot.status === "available")
            .length || 0
    );
};
</script>

<template>
    <PublicLayout>
        <div class="pb-20 md:pb-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Find Your Perfect
                    <span
                        class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent"
                        >Parking Spot</span
                    >
                </h1>
                <p class="text-gray-600">
                    Choose from premium locations across Indonesia's major
                    cities
                </p>
            </div>

            <!-- Search Bar -->
            <div class="mb-6">
                <div class="relative">
                    <input
                        v-model="searchQuery"
                        @input="applyFilters"
                        type="text"
                        placeholder="Search parking locations..."
                        class="w-full pl-12 pr-4 py-4 rounded-2xl border-2 border-gray-200 focus:border-blue-500 focus:ring-0 transition-colors shadow-sm"
                    />
                    <svg
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </div>
            </div>

            <!-- City Filter -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    Filter by City
                </h3>
                <div
                    class="flex gap-2 overflow-x-auto pb-2 -mx-4 px-4 scrollbar-hide"
                >
                    <button
                        v-for="city in cities"
                        :key="city"
                        @click="filterByCity(city)"
                        :class="[
                            'px-5 py-2 rounded-full text-sm font-medium transition-all whitespace-nowrap shadow-sm',
                            selectedCity === city
                                ? 'bg-gradient-to-r from-blue-500 to-blue-700 text-white shadow-lg scale-105'
                                : 'bg-white text-gray-700 hover:bg-blue-50 border border-gray-200',
                        ]"
                    >
                        {{ city }}
                    </button>
                </div>
            </div>

            <!-- Parking Locations Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="location in filteredLocations"
                    :key="location.id"
                    class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group cursor-pointer"
                    @click="$inertia.visit(`/parking-locations/${location.id}`)"
                >
                    <!-- Image -->
                    <div
                        class="relative h-48 bg-gradient-to-br from-blue-100 to-blue-200 overflow-hidden"
                    >
                        <img
                            v-if="location.image_url"
                            :src="location.image_url"
                            :alt="location.name"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            @error="$event.target.style.display = 'none'"
                        />
                        <div
                            v-else
                            class="w-full h-full flex items-center justify-center"
                        >
                            <svg
                                class="w-20 h-20 text-blue-300"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                />
                            </svg>
                        </div>

                        <!-- City Badge -->
                        <div
                            class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-blue-700 shadow-lg"
                        >
                            {{ location.city }}
                        </div>

                        <!-- Available Badge -->
                        <div
                            class="absolute bottom-3 left-3 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg flex items-center gap-1"
                        >
                            <span
                                class="w-2 h-2 bg-white rounded-full animate-pulse"
                            ></span>
                            {{ getAvailableSpots(location) }} Available
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-5">
                        <h3
                            class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors"
                        >
                            {{ location.name }}
                        </h3>

                        <div
                            class="flex items-start gap-2 text-gray-600 text-sm mb-4"
                        >
                            <svg
                                class="w-4 h-4 mt-0.5 flex-shrink-0"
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
                            <span class="line-clamp-2">{{
                                location.address
                            }}</span>
                        </div>

                        <!-- Stats -->
                        <div
                            class="flex items-center justify-between pt-4 border-t border-gray-100"
                        >
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center"
                                >
                                    <svg
                                        class="w-5 h-5 text-blue-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">
                                        Total Spots
                                    </p>
                                    <p class="text-sm font-bold text-gray-900">
                                        {{ location.total_spots }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-gray-500">
                                    Starting from
                                </p>
                                <p class="text-lg font-bold text-blue-600">
                                    Rp
                                    {{
                                        location.price_per_hour.toLocaleString(
                                            "id-ID"
                                        )
                                    }}
                                    <span
                                        class="text-xs text-gray-500 font-normal"
                                        >/hour</span
                                    >
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="filteredLocations.length === 0"
                class="text-center py-16"
            >
                <svg
                    class="w-24 h-24 mx-auto text-gray-300 mb-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    No parking locations found
                </h3>
                <p class="text-gray-500">
                    Try adjusting your filters or search term
                </p>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
