<template>
    <AdminLayout>
        <div class="px-4 sm:px-0">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Manajemen Lokasi Parkir
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Kelola semua lokasi parkir di sistem
                    </p>
                </div>
                <Link
                    :href="route('admin.locations.create')"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-colors flex items-center space-x-2"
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
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                        ></path>
                    </svg>
                    <span>Tambah Lokasi</span>
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 gap-4"
                    >
                        <div class="flex-1 max-w-lg">
                            <input
                                v-model="searchForm.search"
                                @input="search"
                                type="text"
                                placeholder="Cari nama, alamat, atau kota..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>
                        <div class="flex items-center space-x-4">
                            <select
                                v-model="searchForm.city"
                                @change="search"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="all">Semua Kota</option>
                                <option
                                    v-for="city in cities"
                                    :key="city"
                                    :value="city"
                                >
                                    {{ city }}
                                </option>
                            </select>
                            <select
                                v-model="searchForm.status"
                                @change="search"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="all">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Tidak Aktif</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6"
                >
                    <div
                        v-for="location in locations.data"
                        :key="location.id"
                        class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-xl transition-shadow"
                    >
                        <div class="relative h-48 bg-gray-200">
                            <img
                                v-if="location.image_url"
                                :src="location.image_url"
                                :alt="location.name"
                                class="w-full h-full object-cover"
                            />
                            <div
                                v-else
                                class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-300 to-gray-400"
                            >
                                <svg
                                    class="w-16 h-16 text-gray-500"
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
                            <div class="absolute top-2 right-2">
                                <span
                                    :class="getStatusClass(location.status)"
                                    class="px-3 py-1 text-xs font-semibold rounded-full"
                                >
                                    {{ getStatusLabel(location.status) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">
                                {{ location.name }}
                            </h3>
                            <p
                                class="text-sm text-gray-600 mb-3 flex items-start"
                            >
                                <svg
                                    class="w-4 h-4 mr-1 mt-0.5 flex-shrink-0"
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
                                {{ location.address }}, {{ location.city }}
                            </p>

                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div
                                    class="bg-blue-50 rounded-lg p-2 text-center"
                                >
                                    <p
                                        class="text-xs text-blue-600 font-medium"
                                    >
                                        Total Spot
                                    </p>
                                    <p class="text-lg font-bold text-blue-900">
                                        {{ location.total_spots }}
                                    </p>
                                </div>
                                <div
                                    class="bg-green-50 rounded-lg p-2 text-center"
                                >
                                    <p
                                        class="text-xs text-green-600 font-medium"
                                    >
                                        Tersedia
                                    </p>
                                    <p class="text-lg font-bold text-green-900">
                                        {{ location.available_spots }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200"
                            >
                                <span class="text-sm text-gray-600"
                                    >Harga/Jam</span
                                >
                                <span class="text-lg font-bold text-indigo-600"
                                    >Rp
                                    {{
                                        formatCurrency(location.price_per_hour)
                                    }}</span
                                >
                            </div>

                            <div
                                class="flex items-center justify-end space-x-2"
                            >
                                <Link
                                    :href="
                                        route(
                                            'admin.locations.edit',
                                            location.id
                                        )
                                    "
                                    class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition-colors"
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
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                        ></path>
                                    </svg>
                                </Link>
                                <button
                                    @click="deleteLocation(location)"
                                    class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition-colors"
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
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        ></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="locations.data.length === 0"
                    class="text-center py-12"
                >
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
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                        ></path>
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                        ></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        Tidak ada lokasi
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Mulai dengan menambahkan lokasi parkir baru.
                    </p>
                </div>

                <div
                    v-if="locations.data.length > 0"
                    class="bg-gray-50 px-6 py-4 border-t border-gray-200"
                >
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan
                            <span class="font-medium">{{
                                locations.from
                            }}</span>
                            sampai
                            <span class="font-medium">{{ locations.to }}</span>
                            dari
                            <span class="font-medium">{{
                                locations.total
                            }}</span>
                            lokasi
                        </div>
                        <div class="flex space-x-2">
                            <Link
                                v-for="link in locations.links"
                                :key="link.label"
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
                            ></Link>
                        </div>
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
    locations: Object,
    filters: Object,
    cities: Array,
});

const searchForm = reactive({
    search: props.filters?.search || "",
    city: props.filters?.city || "all",
    status: props.filters?.status || "all",
});

const search = () => {
    router.get(route("admin.locations.index"), searchForm, {
        preserveState: true,
        replace: true,
    });
};

const deleteLocation = (location) => {
    if (
        confirm(
            `Apakah Anda yakin ingin menghapus lokasi ${location.name}? Semua parking spot di lokasi ini juga akan terhapus.`
        )
    ) {
        router.delete(route("admin.locations.destroy", location.id));
    }
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat("id-ID").format(value);
};

const getStatusClass = (status) => {
    const classes = {
        active: "bg-green-100 text-green-800",
        inactive: "bg-gray-100 text-gray-800",
        maintenance: "bg-yellow-100 text-yellow-800",
    };
    return classes[status] || "bg-gray-100 text-gray-800";
};

const getStatusLabel = (status) => {
    const labels = {
        active: "Aktif",
        inactive: "Tidak Aktif",
        maintenance: "Maintenance",
    };
    return labels[status] || status;
};
</script>
