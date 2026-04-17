<script setup>
import { ref, computed } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import Button from "@/Components/Button.vue";

const props = defineProps({
    hideNavbar: {
        type: Boolean,
        default: false,
    },
    hideFooter: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const areaName = computed(() => {
    if (user.value?.is_admin) return "Admin Area";
    if (user.value?.is_sponsor) return "Sponsor Area";
    if (user.value?.is_guest) return "Guest Area";
    if (user.value?.is_pengurus) return "Pengurus Area";
    return "Member Area";
});

const dashboardRoute = computed(() => {
    if (user.value?.is_admin) return "admin.dashboard";
    if (user.value?.is_sponsor) return "sponsor.dashboard";
    if (user.value?.is_guest) return "guest.dashboard";
    return "member.dashboard";
});

const showingNavigationDropdown = ref(false);

const logoutForm = useForm({});
const logout = () => {
    logoutForm.post(route("logout"));
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex flex-col font-sans">
        <!-- Navbar -->
        <nav
            v-if="!hideNavbar"
            class="bg-white border-b border-gray-100 shadow-sm relative z-50"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center gap-4">
                        <Link
                            :href="route('home')"
                            class="flex shrink-0 items-center"
                        >
                            <img
                                src="/images/logo-hdii.png"
                                alt="HDII Logo"
                                class="h-10 w-auto"
                            />
                        </Link>
                        <div
                            class="hidden sm:block border-l border-gray-200 h-8 mx-2"
                        ></div>
                        <span class="font-semibold text-gray-700 text-lg">
                            <span
                                class="underline decoration-[#2264EB] decoration-2 underline-offset-8"
                                >{{ areaName }}</span
                            >
                        </span>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6 gap-6">
                        <span class="text-sm text-gray-500 hidden md:block"
                            >Signed in as
                            <span class="font-medium text-gray-800">{{
                                user.name
                            }}</span></span
                        >
                        <form @submit.prevent="logout">
                            <Button
                                type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg text-sm font-medium transition shadow-sm"
                            >
                                Logout
                            </Button>
                        </form>
                    </div>

                    <!-- Mobile Hamburger -->
                    <div class="flex items-center sm:hidden">
                        <button
                            @click="
                                showingNavigationDropdown =
                                    !showingNavigationDropdown
                            "
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out"
                        >
                            <svg
                                class="h-6 w-6"
                                stroke="currentColor"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    :class="{
                                        hidden: showingNavigationDropdown,
                                        'inline-flex':
                                            !showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{
                                        hidden: !showingNavigationDropdown,
                                        'inline-flex':
                                            showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div
                :class="{
                    block: showingNavigationDropdown,
                    hidden: !showingNavigationDropdown,
                }"
                class="sm:hidden bg-white border-t border-gray-100"
            >
                <div class="pt-4 pb-3 border-t border-gray-100 px-4">
                    <div
                        class="font-base text-gray-800 flex justify-between items-center mb-2"
                    >
                        <span>{{ user.name }}</span>
                        <span
                            class="text-xs bg-[#2264EB] text-white px-2 py-0.5 rounded"
                            >{{ areaName }}</span
                        >
                    </div>
                    <div class="text-sm text-gray-500 mb-4">
                        {{ user.email }}
                    </div>
                    <div class="space-y-1">
                        <Link
                            :href="route(dashboardRoute)"
                            class="block w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-md"
                        >
                            Dashboard
                        </Link>
                        <Link
                            v-if="user.is_pengurus"
                            :href="route('member.committee-achievements')"
                            class="block w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-md"
                        >
                            Pencapaian Kepanitiaan
                        </Link>
                        <form @submit.prevent="logout">
                            <button
                                type="submit"
                                class="block w-full px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50 font-semibold rounded-md"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading (Optional slot for Breeze compatibility) -->
        <header
            class="bg-white shadow-sm border-b border-gray-100"
            v-if="$slots.header"
        >
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            <div v-if="!$slots.header" class="pt-6"></div>
            <slot />
        </main>

        <!-- Footer -->
        <footer
            v-if="!hideFooter"
            class="bg-white border-t border-gray-100 mt-auto py-8"
        >
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500"
            >
                &copy; 2026 HDII Jawa Timur. All rights reserved.
            </div>
        </footer>
    </div>
</template>
