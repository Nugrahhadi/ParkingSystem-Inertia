<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed, ref } from "vue";

defineProps({
    title: {
        type: String,
        default: "Smart Parking",
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const showMobileMenu = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <Link href="/" class="flex items-center space-x-2">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-lg flex items-center justify-center"
                        >
                            <svg
                                class="w-5 h-5 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                                ></path>
                            </svg>
                        </div>
                        <span
                            class="text-xl font-bold text-gray-900 hidden sm:block"
                            >Smart Parking</span
                        >
                    </Link>

                    <div
                        v-if="user"
                        class="hidden md:flex items-center space-x-4"
                    >
                        <Link
                            :href="route('home')"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                        >
                            Locations
                        </Link>
                        <Link
                            :href="route('reservations.index')"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                        >
                            My Bookings
                        </Link>
                        <Link
                            :href="route('vehicles.index')"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                        >
                            Vehicles
                        </Link>

                        <div class="relative">
                            <button
                                @click="showMobileMenu = !showMobileMenu"
                                class="flex items-center space-x-2 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition-colors"
                            >
                                <div
                                    class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center"
                                >
                                    <span
                                        class="text-white font-semibold text-sm"
                                        >{{
                                            user.name.charAt(0).toUpperCase()
                                        }}</span
                                    >
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-700"
                                    >{{ user.name }}</span
                                >
                                <svg
                                    class="w-4 h-4 text-gray-500"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 9l-7 7-7-7"
                                    ></path>
                                </svg>
                            </button>

                            <div
                                v-if="showMobileMenu"
                                @click="showMobileMenu = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50"
                            >
                                <Link
                                    :href="route('profile.show')"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                >
                                    Profile
                                </Link>
                                <Link
                                    v-if="user.role === 'admin'"
                                    :href="route('admin.dashboard')"
                                    class="block px-4 py-2 text-sm text-indigo-600 hover:bg-indigo-50"
                                >
                                    ⚙️ Admin Dashboard
                                </Link>
                                <hr class="my-1" />
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                                >
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div v-else class="flex items-center space-x-4">
                        <Link
                            :href="route('login')"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                        >
                            Login
                        </Link>
                        <Link
                            :href="route('register')"
                            class="bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                        >
                            Register
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <slot />
            </div>
        </main>

        <footer class="bg-white border-t border-gray-200 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="text-center text-gray-500 text-sm">
                    © {{ new Date().getFullYear() }} Smart Parking. All rights
                    reserved.
                </div>
            </div>
        </footer>
    </div>
</template>
