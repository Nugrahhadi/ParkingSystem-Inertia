<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";

defineProps({
    user: Object,
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("id-ID", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8 max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    My Profile
                </h1>
                <p class="text-gray-600">
                    View and manage your account information
                </p>
            </div>

            <!-- Profile Card -->
            <div
                class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-2xl shadow-lg p-8 mb-6"
            >
                <div class="flex items-center gap-6">
                    <div
                        class="w-24 h-24 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-4xl font-bold"
                    >
                        {{ user.name.charAt(0).toUpperCase() }}
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold mb-2">{{ user.name }}</h2>
                        <p class="text-blue-100 mb-1">{{ user.email }}</p>
                        <p v-if="user.phone" class="text-blue-100">
                            {{ user.phone }}
                        </p>
                        <span
                            class="inline-block mt-2 px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold"
                        >
                            {{ user.role === "admin" ? "👑 Admin" : "👤 User" }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <h3 class="font-bold text-lg mb-4 text-gray-900">
                    Account Information
                </h3>
                <div class="space-y-3">
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Member Since</span>
                        <span class="font-semibold">{{
                            formatDate(user.created_at)
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Total Vehicles</span>
                        <span class="font-semibold">{{
                            user.vehicles?.length || 0
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between py-2 border-b border-gray-100"
                    >
                        <span class="text-gray-600">Total Reservations</span>
                        <span class="font-semibold">{{
                            user.reservations?.length || 0
                        }}</span>
                    </div>
                </div>
            </div>

            <!-- Vehicles -->
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-gray-900">My Vehicles</h3>
                    <button
                        @click="$inertia.visit('/vehicles')"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                    >
                        Manage →
                    </button>
                </div>

                <div
                    v-if="user.vehicles && user.vehicles.length > 0"
                    class="space-y-3"
                >
                    <div
                        v-for="vehicle in user.vehicles.slice(0, 3)"
                        :key="vehicle.id"
                        class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl"
                    >
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center"
                        >
                            <svg
                                class="w-6 h-6 text-blue-600"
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
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900">
                                {{ vehicle.license_plate }}
                            </h4>
                            <p class="text-sm text-gray-600">
                                {{
                                    vehicle.vehicle_name || vehicle.vehicle_type
                                }}
                            </p>
                        </div>
                        <span
                            v-if="vehicle.is_default"
                            class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-semibold"
                        >
                            Default
                        </span>
                    </div>
                </div>
                <p v-else class="text-gray-500 text-center py-4">
                    No vehicles added yet
                </p>
            </div>

            <!-- Recent Reservations -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-gray-900">
                        Recent Reservations
                    </h3>
                    <button
                        @click="$inertia.visit('/reservations')"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                    >
                        View All →
                    </button>
                </div>

                <div
                    v-if="user.reservations && user.reservations.length > 0"
                    class="space-y-3"
                >
                    <div
                        v-for="reservation in user.reservations.slice(0, 3)"
                        :key="reservation.id"
                        class="flex items-center justify-between p-3 bg-gray-50 rounded-xl"
                    >
                        <div>
                            <h4 class="font-bold text-gray-900">
                                {{ reservation.location?.name }}
                            </h4>
                            <p class="text-sm text-gray-600">
                                {{ formatDate(reservation.start_time) }}
                            </p>
                        </div>
                        <span
                            class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold"
                        >
                            {{ reservation.status }}
                        </span>
                    </div>
                </div>
                <p v-else class="text-gray-500 text-center py-4">
                    No reservations yet
                </p>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex gap-3">
                <button
                    @click="$inertia.visit('/profile/edit')"
                    class="flex-1 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-semibold"
                >
                    Edit Profile
                </button>
                <button
                    @click="$inertia.post('/logout')"
                    class="px-6 py-3 bg-red-50 text-red-700 rounded-xl hover:bg-red-100 transition-colors font-semibold"
                >
                    Logout
                </button>
            </div>
        </div>
    </AppLayout>
</template>
