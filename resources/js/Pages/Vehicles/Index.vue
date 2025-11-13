<script setup>
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    vehicles: Array,
});

const showAddModal = ref(false);
const editingVehicle = ref(null);

const form = useForm({
    license_plate: "",
    vehicle_type: "Sedan",
    vehicle_name: "",
    brand: "",
    model: "",
    color: "",
});

const vehicleTypes = ["Sedan", "SUV", "MPV", "Hatchback", "Motorcycle"];
const colors = ["Black", "White", "Silver", "Red", "Blue", "Gray", "Other"];

const openAddModal = () => {
    form.reset();
    editingVehicle.value = null;
    showAddModal.value = true;
};

const openEditModal = (vehicle) => {
    editingVehicle.value = vehicle;
    form.license_plate = vehicle.license_plate;
    form.vehicle_type = vehicle.vehicle_type;
    form.vehicle_name = vehicle.vehicle_name;
    form.brand = vehicle.brand;
    form.model = vehicle.model;
    form.color = vehicle.color;
    showAddModal.value = true;
};

const submit = () => {
    if (editingVehicle.value) {
        form.put(`/vehicles/${editingVehicle.value.id}`, {
            onSuccess: () => (showAddModal.value = false),
        });
    } else {
        form.post("/vehicles", {
            onSuccess: () => (showAddModal.value = false),
        });
    }
};

const deleteVehicle = (id) => {
    if (confirm("Are you sure you want to delete this vehicle?")) {
        form.delete(`/vehicles/${id}`);
    }
};

const setDefault = (id) => {
    form.post(`/vehicles/${id}/set-default`);
};
</script>

<template>
    <AppLayout>
        <div class="pb-20 md:pb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        My Vehicles
                    </h1>
                    <p class="text-gray-600">Manage your registered vehicles</p>
                </div>
                <button
                    @click="openAddModal"
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-semibold flex items-center gap-2"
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
                            d="M12 4v16m8-8H4"
                        />
                    </svg>
                    Add Vehicle
                </button>
            </div>

            <div
                v-if="vehicles.length === 0"
                class="bg-white rounded-2xl shadow-md p-12 text-center"
            >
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
                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
                    />
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    No Vehicles Yet
                </h3>
                <p class="text-gray-500">
                    Add your first vehicle to start making reservations
                </p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="vehicle in vehicles"
                    :key="vehicle.id"
                    class="bg-white rounded-2xl shadow-md p-6 relative"
                >
                    <div
                        v-if="vehicle.is_default"
                        class="absolute top-4 right-4"
                    >
                        <span
                            class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full"
                            >Default</span
                        >
                    </div>

                    <div class="flex items-start gap-4">
                        <div
                            class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0"
                        >
                            <svg
                                class="w-8 h-8 text-blue-600"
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
                            <h3 class="font-bold text-xl text-gray-900 mb-1">
                                {{ vehicle.license_plate }}
                            </h3>
                            <p class="text-gray-600 mb-2">
                                {{
                                    vehicle.vehicle_name || vehicle.vehicle_type
                                }}
                            </p>

                            <div class="flex flex-wrap gap-2 mb-4">
                                <span
                                    class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full"
                                    >{{ vehicle.vehicle_type }}</span
                                >
                                <span
                                    v-if="vehicle.color"
                                    class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full"
                                    >{{ vehicle.color }}</span
                                >
                            </div>

                            <div class="flex gap-2">
                                <button
                                    v-if="!vehicle.is_default"
                                    @click="setDefault(vehicle.id)"
                                    class="px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors text-sm font-medium"
                                >
                                    Set as Default
                                </button>
                                <button
                                    @click="openEditModal(vehicle)"
                                    class="px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors text-sm font-medium"
                                >
                                    Edit
                                </button>
                                <button
                                    @click="deleteVehicle(vehicle.id)"
                                    class="px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors text-sm font-medium"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add/Edit Modal -->
            <div
                v-if="showAddModal"
                class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4"
                @click.self="showAddModal = false"
            >
                <div
                    class="bg-white rounded-2xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto"
                >
                    <div class="p-6">
                        <h2 class="text-2xl font-bold mb-6">
                            {{
                                editingVehicle
                                    ? "Edit Vehicle"
                                    : "Add New Vehicle"
                            }}
                        </h2>

                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                    >License Plate *</label
                                >
                                <input
                                    v-model="form.license_plate"
                                    type="text"
                                    required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                    placeholder="A 1234 BC"
                                />
                                <div
                                    v-if="form.errors.license_plate"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.license_plate }}
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                    >Vehicle Type *</label
                                >
                                <select
                                    v-model="form.vehicle_type"
                                    required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                >
                                    <option
                                        v-for="type in vehicleTypes"
                                        :key="type"
                                        :value="type"
                                    >
                                        {{ type }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                    >Vehicle Name</label
                                >
                                <input
                                    v-model="form.vehicle_name"
                                    type="text"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                    placeholder="e.g., Camry"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                    >Color</label
                                >
                                <select
                                    v-model="form.color"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                >
                                    <option value="">Select color</option>
                                    <option
                                        v-for="color in colors"
                                        :key="color"
                                        :value="color"
                                    >
                                        {{ color }}
                                    </option>
                                </select>
                            </div>

                            <div class="flex gap-3 pt-4">
                                <button
                                    type="button"
                                    @click="showAddModal = false"
                                    class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-semibold"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-semibold disabled:opacity-50"
                                >
                                    {{
                                        form.processing
                                            ? "Saving..."
                                            : editingVehicle
                                            ? "Update"
                                            : "Add Vehicle"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
