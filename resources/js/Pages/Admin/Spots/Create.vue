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
                    Tambah Spot Parkir
                </h1>
                <p class="text-gray-600 mt-1">
                    Buat spot parkir baru atau buat beberapa spot sekaligus
                </p>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        Tambah Single Spot
                    </h2>
                    <form @submit.prevent="submitSingle">
                        <div class="space-y-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Lokasi Parkir</label
                                >
                                <select
                                    v-model="singleForm.location_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                >
                                    <option value="">Pilih Lokasi</option>
                                    <option
                                        v-for="location in locations"
                                        :key="location.id"
                                        :value="location.id"
                                    >
                                        {{ location.name }} -
                                        {{ location.city }}
                                    </option>
                                </select>
                                <p
                                    v-if="singleForm.errors.location_id"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ singleForm.errors.location_id }}
                                </p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Nomor Spot</label
                                >
                                <input
                                    v-model="singleForm.spot_number"
                                    type="text"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                    placeholder="A-001"
                                />
                                <p
                                    v-if="singleForm.errors.spot_number"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ singleForm.errors.spot_number }}
                                </p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Zona Parkir</label
                                >
                                <select
                                    v-model="singleForm.zone_type"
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
                                    v-if="singleForm.errors.zone_type"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ singleForm.errors.zone_type }}
                                </p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Status</label
                                >
                                <select
                                    v-model="singleForm.status"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                >
                                    <option value="available">Tersedia</option>
                                    <option value="occupied">Terisi</option>
                                    <option value="reserved">Reserved</option>
                                    <option value="maintenance">
                                        Maintenance
                                    </option>
                                </select>
                                <p
                                    v-if="singleForm.errors.status"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ singleForm.errors.status }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="mt-6 flex items-center justify-end space-x-4"
                        >
                            <Link
                                :href="route('admin.spots.index')"
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="singleForm.processing"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50"
                            >
                                <span v-if="singleForm.processing"
                                    >Menyimpan...</span
                                >
                                <span v-else>Simpan Spot</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div
                    class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl shadow-lg p-6 border-2 border-dashed border-purple-300"
                >
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">
                        Bulk Create - Tambah Banyak Spot Sekaligus
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Buat beberapa spot sekaligus dengan prefix dan nomor
                        otomatis
                    </p>

                    <form @submit.prevent="submitBulk">
                        <div class="space-y-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Lokasi Parkir</label
                                >
                                <select
                                    v-model="bulkForm.location_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    required
                                >
                                    <option value="">Pilih Lokasi</option>
                                    <option
                                        v-for="location in locations"
                                        :key="location.id"
                                        :value="location.id"
                                    >
                                        {{ location.name }} -
                                        {{ location.city }}
                                    </option>
                                </select>
                                <p
                                    v-if="bulkForm.errors.location_id"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ bulkForm.errors.location_id }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                        >Prefix Spot</label
                                    >
                                    <input
                                        v-model="bulkForm.prefix"
                                        type="text"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        required
                                        placeholder="A"
                                    />
                                    <p class="text-xs text-gray-500 mt-1">
                                        Contoh: A akan membuat A-001, A-002,
                                        dst.
                                    </p>
                                    <p
                                        v-if="bulkForm.errors.prefix"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ bulkForm.errors.prefix }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                        >Jumlah Spot</label
                                    >
                                    <input
                                        v-model.number="bulkForm.quantity"
                                        type="number"
                                        min="1"
                                        max="100"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        required
                                    />
                                    <p class="text-xs text-gray-500 mt-1">
                                        Maksimal 100 spot per batch
                                    </p>
                                    <p
                                        v-if="bulkForm.errors.quantity"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ bulkForm.errors.quantity }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Zona Parkir</label
                                >
                                <select
                                    v-model="bulkForm.zone_type"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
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
                                    v-if="bulkForm.errors.zone_type"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ bulkForm.errors.zone_type }}
                                </p>
                            </div>

                            <div
                                v-if="bulkForm.prefix && bulkForm.quantity"
                                class="p-4 bg-white rounded-lg border border-purple-200"
                            >
                                <p
                                    class="text-sm font-medium text-gray-700 mb-2"
                                >
                                    Preview Spot yang akan dibuat:
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="i in Math.min(
                                            bulkForm.quantity,
                                            10
                                        )"
                                        :key="i"
                                        class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold"
                                    >
                                        {{ bulkForm.prefix }}-{{
                                            String(i).padStart(3, "0")
                                        }}
                                    </span>
                                    <span
                                        v-if="bulkForm.quantity > 10"
                                        class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs"
                                    >
                                        ... dan
                                        {{ bulkForm.quantity - 10 }} lainnya
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-6 flex items-center justify-end space-x-4"
                        >
                            <Link
                                :href="route('admin.spots.index')"
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="bulkForm.processing"
                                class="px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:from-purple-700 hover:to-indigo-700 transition-colors disabled:opacity-50"
                            >
                                <span v-if="bulkForm.processing"
                                    >Membuat
                                    {{ bulkForm.quantity }} Spot...</span
                                >
                                <span v-else
                                    >Buat {{ bulkForm.quantity }} Spot
                                    Sekaligus</span
                                >
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    locations: Array,
});

const singleForm = useForm({
    location_id: "",
    spot_number: "",
    zone_type: "",
    status: "available",
});

const bulkForm = useForm({
    location_id: "",
    prefix: "",
    quantity: 10,
    zone_type: "",
});

const submitSingle = () => {
    singleForm.post(route("admin.spots.store"));
};

const submitBulk = () => {
    bulkForm.post(route("admin.spots.bulk-create"));
};
</script>
