<template>
    <AdminLayout>
        <div class="px-4 sm:px-0">
            <div class="sm:flex sm:items-center sm:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Manajemen Spot Parkir
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Kelola semua spot parkir di seluruh lokasi
                    </p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <Link
                        :href="route('admin.spots.create')"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
                    >
                        <svg
                            class="w-5 h-5 mr-2"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4v16m8-8H4"
                            ></path>
                        </svg>
                        Tambah Spot
                    </Link>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <input
                                v-model="searchForm.search"
                                @input="searchSpots"
                                type="text"
                                placeholder="Cari spot number..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <select
                                v-model="searchForm.location"
                                @change="searchSpots"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="">Semua Lokasi</option>
                                <option
                                    v-for="location in locations"
                                    :key="location.id"
                                    :value="location.id"
                                >
                                    {{ location.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <select
                                v-model="searchForm.zone_type"
                                @change="searchSpots"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="">Semua Zone</option>
                                <option value="VIP Royal Zone">
                                    VIP Royal Zone
                                </option>
                                <option value="Entertainment District">
                                    Entertainment District
                                </option>
                                <option value="Shopping Paradise">
                                    Shopping Paradise
                                </option>
                                <option value="Culinary Heaven">
                                    Culinary Heaven
                                </option>
                                <option value="Electric Vehicle Station">
                                    Electric Vehicle Station
                                </option>
                                <option value="Regular Parking">
                                    Regular Parking
                                </option>
                            </select>
                        </div>
                        <div>
                            <select
                                v-model="searchForm.status"
                                @change="searchSpots"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="">Semua Status</option>
                                <option value="available">Tersedia</option>
                                <option value="occupied">Terisi</option>
                                <option value="reserved">Reserved</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead
                            class="bg-gradient-to-r from-indigo-500 to-purple-600"
                        >
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider"
                                >
                                    Spot Number
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider"
                                >
                                    Lokasi
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider"
                                >
                                    Zona
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-right text-xs font-medium text-white uppercase tracking-wider"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr
                                v-for="spot in spots.data"
                                :key="spot.id"
                                class="hover:bg-gray-50 transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-gray-900">
                                        {{ spot.spot_number }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ spot.location.name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ spot.location.city }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="getZoneClass(spot.zone_type)"
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                    >
                                        {{ spot.zone_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="getStatusClass(spot.status)"
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                    >
                                        {{ getStatusLabel(spot.status) }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2"
                                >
                                    <Link
                                        :href="
                                            route('admin.spots.edit', spot.id)
                                        "
                                        class="text-indigo-600 hover:text-indigo-900"
                                        >Edit</Link
                                    >
                                    <button
                                        @click="deleteSpot(spot.id)"
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="spots.data.length === 0">
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <svg
                                        class="mx-auto h-12 w-12 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                                        ></path>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">
                                        Tidak ada spot parkir ditemukan
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    v-if="spots.links.length > 3"
                    class="px-6 py-4 bg-gray-50 border-t border-gray-200"
                >
                    <div class="flex flex-wrap gap-1">
                        <component
                            v-for="(link, index) in spots.links"
                            :key="index"
                            :is="link.url ? 'Link' : 'span'"
                            :href="link.url"
                            :class="[
                                'px-3 py-2 text-sm rounded-lg transition-colors',
                                link.active
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-white text-gray-700 hover:bg-gray-100',
                                !link.url
                                    ? 'opacity-50 cursor-not-allowed'
                                    : '',
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, router } from "@inertiajs/vue3";
import { reactive } from "vue";

const props = defineProps({
    spots: Object,
    locations: Array,
    filters: Object,
});

const searchForm = reactive({
    search: props.filters.search || "",
    location: props.filters.location || "",
    zone_type: props.filters.zone_type || "",
    status: props.filters.status || "",
});

const searchSpots = () => {
    router.get(route("admin.spots.index"), searchForm, {
        preserveState: true,
        preserveScroll: true,
    });
};

const deleteSpot = (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus spot parkir ini?")) {
        router.delete(route("admin.spots.destroy", id));
    }
};

const getStatusClass = (status) => {
    const classes = {
        available: "bg-green-100 text-green-800",
        occupied: "bg-red-100 text-red-800",
        reserved: "bg-yellow-100 text-yellow-800",
        maintenance: "bg-gray-100 text-gray-800",
    };
    return classes[status] || "bg-gray-100 text-gray-800";
};

const getStatusLabel = (status) => {
    const labels = {
        available: "Tersedia",
        occupied: "Terisi",
        reserved: "Reserved",
        maintenance: "Maintenance",
    };
    return labels[status] || status;
};

const getZoneClass = (zone) => {
    const classes = {
        "VIP Royal Zone": "bg-purple-100 text-purple-800",
        "Entertainment District": "bg-pink-100 text-pink-800",
        "Shopping Paradise": "bg-blue-100 text-blue-800",
        "Culinary Heaven": "bg-orange-100 text-orange-800",
        "Electric Vehicle Station": "bg-green-100 text-green-800",
        "Regular Parking": "bg-gray-100 text-gray-800",
    };
    return classes[zone] || "bg-gray-100 text-gray-800";
};
</script>
