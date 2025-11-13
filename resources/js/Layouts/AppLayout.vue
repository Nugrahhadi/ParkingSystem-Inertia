<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const page = usePage();
const user = computed(() => page.props.auth.user);
const showMobileMenu = ref(false);

const isActive = (routeName) => {
    return route().current(routeName);
};
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav
            class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg sticky top-0 z-50"
        >
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <Link
                        :href="route('home')"
                        class="flex items-center space-x-2"
                    >
                        <div
                            class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-md"
                        >
                            <svg
                                class="w-6 h-6 text-blue-600"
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
                        <span
                            class="text-white font-bold text-lg hidden sm:block"
                            >Smart Parking</span
                        >
                    </Link>

                    <div class="hidden md:flex items-center space-x-4">
                        <Link
                            :href="route('home')"
                            :class="[
                                isActive('home')
                                    ? 'bg-white/20'
                                    : 'hover:bg-white/10',
                            ]"
                            class="text-white px-4 py-2 rounded-lg transition-all"
                        >
                            Locations
                        </Link>
                        <Link
                            :href="route('reservations.index')"
                            :class="[
                                isActive('reservations.*')
                                    ? 'bg-white/20'
                                    : 'hover:bg-white/10',
                            ]"
                            class="text-white px-4 py-2 rounded-lg transition-all"
                        >
                            My Bookings
                        </Link>
                        <Link
                            :href="route('vehicles.index')"
                            :class="[
                                isActive('vehicles.*')
                                    ? 'bg-white/20'
                                    : 'hover:bg-white/10',
                            ]"
                            class="text-white px-4 py-2 rounded-lg transition-all"
                        >
                            Vehicles
                        </Link>

                        <div class="relative">
                            <button
                                @click="showMobileMenu = !showMobileMenu"
                                class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg transition-all"
                            >
                                <div
                                    class="w-8 h-8 bg-white rounded-full flex items-center justify-center"
                                >
                                    <span
                                        class="text-blue-600 font-semibold text-sm"
                                        >{{
                                            user.name.charAt(0).toUpperCase()
                                        }}</span
                                    >
                                </div>
                                <span class="text-white">{{ user.name }}</span>
                            </button>
                            <div
                                v-if="showMobileMenu"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl py-2"
                            >
                                <Link
                                    :href="route('profile.show')"
                                    class="block px-4 py-2 text-gray-700 hover:bg-blue-50 transition-all"
                                >
                                    Profile
                                </Link>
                                <Link
                                    v-if="user.role === 'admin'"
                                    :href="route('admin.dashboard')"
                                    class="block px-4 py-2 text-gray-700 hover:bg-blue-50 transition-all"
                                >
                                    Admin Dashboard
                                </Link>
                                <hr class="my-2" />
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition-all"
                                >
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </div>

                    <button
                        @click="showMobileMenu = !showMobileMenu"
                        class="md:hidden text-white"
                    >
                        <div
                            class="w-8 h-8 bg-white rounded-full flex items-center justify-center"
                        >
                            <span class="text-blue-600 font-semibold text-sm">{{
                                user.name.charAt(0).toUpperCase()
                            }}</span>
                        </div>
                    </button>
                </div>
            </div>

            <div
                v-if="showMobileMenu"
                class="md:hidden bg-blue-700 border-t border-blue-500"
            >
                <div class="px-4 py-2 space-y-1">
                    <Link
                        :href="route('profile.show')"
                        class="block px-4 py-3 text-white hover:bg-blue-600 rounded-lg transition-all"
                    >
                        👤 Profile
                    </Link>
                    <Link
                        v-if="user.role === 'admin'"
                        :href="route('admin.dashboard')"
                        class="block px-4 py-3 text-white hover:bg-blue-600 rounded-lg transition-all"
                    >
                        ⚙️ Admin Dashboard
                    </Link>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="w-full text-left px-4 py-3 text-white hover:bg-red-600 rounded-lg transition-all"
                    >
                        Logout
                    </Link>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-4 py-6 pb-24 md:pb-8">
            <slot />
        </main>

        <nav
            class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-2xl z-50"
        >
            <div class="grid grid-cols-4 h-16">
                <Link
                    :href="route('home')"
                    :class="[
                        isActive('home')
                            ? 'text-blue-600 bg-blue-50'
                            : 'text-gray-600',
                    ]"
                    class="flex flex-col items-center justify-center transition-all"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                        />
                    </svg>
                    <span class="text-xs mt-1">Home</span>
                </Link>

                <Link
                    :href="route('reservations.index')"
                    :class="[
                        isActive('reservations.*')
                            ? 'text-blue-600 bg-blue-50'
                            : 'text-gray-600',
                    ]"
                    class="flex flex-col items-center justify-center transition-all"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                        />
                    </svg>
                    <span class="text-xs mt-1">Bookings</span>
                </Link>

                <Link
                    :href="route('vehicles.index')"
                    :class="[
                        isActive('vehicles.*')
                            ? 'text-blue-600 bg-blue-50'
                            : 'text-gray-600',
                    ]"
                    class="flex flex-col items-center justify-center transition-all"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"
                        />
                    </svg>
                    <span class="text-xs mt-1">Vehicles</span>
                </Link>

                <Link
                    :href="route('profile.show')"
                    :class="[
                        isActive('profile.*')
                            ? 'text-blue-600 bg-blue-50'
                            : 'text-gray-600',
                    ]"
                    class="flex flex-col items-center justify-center transition-all"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                    </svg>
                    <span class="text-xs mt-1">Profile</span>
                </Link>
            </div>
        </nav>
    </div>
</template>
