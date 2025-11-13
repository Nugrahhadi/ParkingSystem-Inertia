<template>
    <AdminLayout>
        <div class="px-4 sm:px-0 max-w-4xl">
            <div class="mb-6">
                <Link
                    :href="route('admin.spots.index')"
                    class="text-indigo-600 hover:text-indigo-800 flex items-center space-x-2 mb-4"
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
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"
                        ></path>
                    </svg>
                    <span>Kembali ke List Spot</span>
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">
                    Edit Spot Parkir
                </h1>
                <p class="text-gray-600 mt-1">Update informasi spot parkir</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <form @submit.prevent="submit">
                    <div class="space-y-6">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Lokasi Parkir</label
                            >
                            <select
                                v-model="form.location_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            >
                                <option value="">Pilih Lokasi</option>
                                <option
                                    v-for="location in locations"
                                    :key="location.id"
                                    :value="location.id"
                                >
                                    {{ location.name }} - {{ location.city }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.location_id"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.location_id }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Nomor Spot</label
                            >
                            <input
                                v-model="form.spot_number"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            />
                            <p
                                v-if="form.errors.spot_number"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.spot_number }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Zona Parkir</label
                            >
                            <select
                                v-model="form.zone_type"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            >
                                <option value="">Pilih Zona</option>
                                <option value="VIP Royal Zone">
                                    🌟 VIP Royal Zone
                                </option>
                                <option value="Entertainment District">
                                    🎭 Entertainment District
                                </option>
                                <option value="Shopping Paradise">
                                    🛍️ Shopping Paradise
                                </option>
                                <option value="Culinary Heaven">
                                    🍽️ Culinary Heaven
                                </option>
                                <option value="Electric Vehicle Station">
                                    ⚡ Electric Vehicle Station
                                </option>
                                <option value="Regular Parking">
                                    🅿️ Regular Parking
                                </option>
                            </select>
                            <p
                                v-if="form.errors.zone_type"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.zone_type }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Status</label
                            >
                            <select
                                v-model="form.status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            >
                                <option value="available">Tersedia</option>
                                <option value="occupied">Terisi</option>
                                <option value="reserved">Reserved</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                            <p
                                v-if="form.errors.status"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.status }}
                            </p>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">
                                Informasi Lokasi
                            </h3>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p>
                                    <span class="font-medium">Nama:</span>
                                    {{ spot.location.name }}
                                </p>
                                <p>
                                    <span class="font-medium">Alamat:</span>
                                    {{ spot.location.address }}
                                </p>
                                <p>
                                    <span class="font-medium">Kota:</span>
                                    {{ spot.location.city }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end space-x-4">
                        <Link
                            :href="route('admin.spots.index')"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                        >
                            Batal
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50"
                        >
                            <span v-if="form.processing">Menyimpan...</span>
                            <span v-else>Update Spot</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    spot: Object,
    locations: Array,
});

const form = useForm({
    location_id: props.spot.location_id,
    spot_number: props.spot.spot_number,
    zone_type: props.spot.zone_type,
    status: props.spot.status,
});

const submit = () => {
    form.put(route("admin.spots.update", props.spot.id));
};
</script>
