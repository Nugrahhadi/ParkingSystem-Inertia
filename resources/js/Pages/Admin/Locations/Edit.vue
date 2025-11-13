<template>
    <AdminLayout>
        <div class="px-4 sm:px-0 max-w-4xl">
            <div class="mb-6">
                <Link
                    :href="route('admin.locations.index')"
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
                    <span>Kembali ke List Lokasi</span>
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">
                    Edit Lokasi Parkir
                </h1>
                <p class="text-gray-600 mt-1">Update informasi lokasi parkir</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <form @submit.prevent="submit" enctype="multipart/form-data">
                    <div class="space-y-6">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Nama Lokasi</label
                            >
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            />
                            <p
                                v-if="form.errors.name"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Kota</label
                                >
                                <input
                                    v-model="form.city"
                                    type="text"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                />
                                <p
                                    v-if="form.errors.city"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.city }}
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
                                    <option value="active">Aktif</option>
                                    <option value="inactive">
                                        Tidak Aktif
                                    </option>
                                    <option value="maintenance">
                                        Maintenance
                                    </option>
                                </select>
                                <p
                                    v-if="form.errors.status"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.status }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                                >Alamat Lengkap</label
                            >
                            <textarea
                                v-model="form.address"
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                required
                            ></textarea>
                            <p
                                v-if="form.errors.address"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.address }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Total Spot Parkir</label
                                >
                                <input
                                    v-model.number="form.total_spots"
                                    type="number"
                                    min="1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                />
                                <p
                                    v-if="form.errors.total_spots"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.total_spots }}
                                </p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Harga per Jam (Rp)</label
                                >
                                <input
                                    v-model.number="form.price_per_hour"
                                    type="number"
                                    min="0"
                                    step="1000"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                />
                                <p
                                    v-if="form.errors.price_per_hour"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.price_per_hour }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Latitude</label
                                >
                                <input
                                    v-model.number="form.latitude"
                                    type="number"
                                    step="0.000001"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                />
                                <p
                                    v-if="form.errors.latitude"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.latitude }}
                                </p>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Longitude</label
                                >
                                <input
                                    v-model.number="form.longitude"
                                    type="number"
                                    step="0.000001"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    required
                                />
                                <p
                                    v-if="form.errors.longitude"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.longitude }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Update Gambar Lokasi
                                <span class="text-xs text-gray-500"
                                    >(Opsional - Maksimal 1MB, format: JPG, PNG,
                                    JPEG)</span
                                >
                            </label>

                            <div v-if="location.image" class="mb-3">
                                <p class="text-sm text-gray-600 mb-2">
                                    Gambar Saat Ini:
                                </p>
                                <img
                                    :src="`/images/parking/${location.image}`"
                                    class="w-full max-w-md h-48 object-cover rounded-lg border border-gray-200"
                                />
                            </div>

                            <input
                                @change="handleFileUpload"
                                type="file"
                                accept="image/jpeg,image/png,image/jpg"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                            <p
                                v-if="form.errors.image"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.image }}
                            </p>

                            <div v-if="imagePreview" class="mt-4">
                                <p class="text-sm text-gray-600 mb-2">
                                    Preview Gambar Baru:
                                </p>
                                <img
                                    :src="imagePreview"
                                    class="w-full max-w-md h-48 object-cover rounded-lg border border-gray-200"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end space-x-4">
                        <Link
                            :href="route('admin.locations.index')"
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
                            <span v-else>Update Lokasi</span>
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
import { ref } from "vue";

const props = defineProps({
    location: Object,
});

const form = useForm({
    name: props.location.name,
    address: props.location.address,
    city: props.location.city,
    total_spots: props.location.total_spots,
    price_per_hour: props.location.price_per_hour,
    latitude: props.location.latitude,
    longitude: props.location.longitude,
    status: props.location.status,
    image: null,
});

const imagePreview = ref(null);

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 1048576) {
            alert("Ukuran file maksimal 1MB");
            event.target.value = "";
            return;
        }
        form.image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route("admin.locations.update", props.location.id), {
        _method: "put",
    });
};
</script>
