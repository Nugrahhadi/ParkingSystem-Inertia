<template>
    <AdminLayout>
        <div class="px-4 sm:px-0">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    Dashboard Admin
                </h1>
                <p class="text-gray-600 mt-1">
                    Selamat datang kembali, {{ $page.props.auth.user.name }}!
                    Berikut ringkasan parkir Anda.
                </p>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8"
            >
                <div
                    class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">
                                Total Users
                            </p>
                            <p class="text-3xl font-bold mt-2">
                                {{ stats.total_users }}
                            </p>
                            <p class="text-blue-100 text-xs mt-1">
                                {{ stats.total_admins }} admins
                            </p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                            <svg
                                class="w-8 h-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                ></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">
                                Lokasi Parkir
                            </p>
                            <p class="text-3xl font-bold mt-2">
                                {{ stats.total_locations }}
                            </p>
                            <p class="text-green-100 text-xs mt-1">
                                {{ stats.active_locations }} aktif
                            </p>
                        </div>
                        <div
                            class="bg-green-400 bg-opacity-30 rounded-full p-3"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                ></path>
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                ></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">
                                Total Reservasi
                            </p>
                            <p class="text-3xl font-bold mt-2">
                                {{ stats.total_reservations }}
                            </p>
                            <p class="text-purple-100 text-xs mt-1">
                                {{ stats.active_reservations }} aktif
                            </p>
                        </div>
                        <div
                            class="bg-purple-400 bg-opacity-30 rounded-full p-3"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                ></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm font-medium">
                                Total Pendapatan
                            </p>
                            <p class="text-3xl font-bold mt-2">
                                Rp {{ formatCurrency(stats.total_revenue) }}
                            </p>
                            <p class="text-yellow-100 text-xs mt-1">
                                {{ stats.pending_payments }} pending
                            </p>
                        </div>
                        <div
                            class="bg-yellow-400 bg-opacity-30 rounded-full p-3"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                ></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2
                        class="text-xl font-bold text-gray-900 mb-4 flex items-center"
                    >
                        <svg
                            class="w-5 h-5 mr-2 text-indigo-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                            ></path>
                        </svg>
                        User Terbaru
                    </h2>
                    <div class="space-y-3">
                        <div
                            v-for="user in recent_users"
                            :key="user.id"
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
                        >
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 flex items-center justify-center text-white font-semibold"
                                >
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">
                                        {{ user.name }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ user.email }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                            >
                                {{ user.role }}
                            </span>
                        </div>
                    </div>
                    <Link
                        :href="route('admin.users.index')"
                        class="mt-4 block text-center text-indigo-600 hover:text-indigo-800 font-medium text-sm"
                    >
                        Lihat semua user →
                    </Link>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2
                        class="text-xl font-bold text-gray-900 mb-4 flex items-center"
                    >
                        <svg
                            class="w-5 h-5 mr-2 text-indigo-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            ></path>
                        </svg>
                        Lokasi Populer
                    </h2>
                    <div class="space-y-3">
                        <div
                            v-for="location in location_stats"
                            :key="location.id"
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                        >
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">
                                    {{ location.name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ location.city }}
                                </p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span
                                    class="px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 text-indigo-800"
                                >
                                    {{ location.reservations_count }} booking
                                </span>
                            </div>
                        </div>
                    </div>
                    <Link
                        :href="route('admin.locations.index')"
                        class="mt-4 block text-center text-indigo-600 hover:text-indigo-800 font-medium text-sm"
                    >
                        Lihat semua lokasi →
                    </Link>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2
                    class="text-xl font-bold text-gray-900 mb-4 flex items-center"
                >
                    <svg
                        class="w-5 h-5 mr-2 text-indigo-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                        ></path>
                    </svg>
                    Reservasi Terbaru
                </h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    User
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Lokasi
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Spot
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Tanggal
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr
                                v-for="reservation in recent_reservations"
                                :key="reservation.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="text-sm font-medium text-gray-900"
                                    >
                                        {{ reservation.user.name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ reservation.user.email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ reservation.spot.location.name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ reservation.spot.location.city }}
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"
                                >
                                    {{ reservation.spot.spot_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="
                                            getStatusClass(reservation.status)
                                        "
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                    >
                                        {{ reservation.status }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                                >
                                    {{ formatDate(reservation.created_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link } from "@inertiajs/vue3";

defineProps({
    stats: Object,
    recent_reservations: Array,
    recent_users: Array,
    location_stats: Array,
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat("id-ID").format(value);
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString("id-ID", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};

const getStatusClass = (status) => {
    const classes = {
        active: "bg-green-100 text-green-800",
        completed: "bg-blue-100 text-blue-800",
        cancelled: "bg-red-100 text-red-800",
        pending: "bg-yellow-100 text-yellow-800",
    };
    return classes[status] || "bg-gray-100 text-gray-800";
};
</script>
