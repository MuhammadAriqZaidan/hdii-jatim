<script setup>
import { ref, computed, onMounted } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import Sidebar from "@/Components/Sidebar.vue";
import { 
    Bars3Icon, 
    XMarkIcon,
    ArrowLeftOnRectangleIcon,
    ChevronLeftIcon,
    ChevronRightIcon
} from "@heroicons/vue/24/outline";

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

// Sidebar States
const sidebarCollapsed = ref(false);
const mobileSidebarOpen = ref(false);

const toggleSidebar = () => {
    sidebarCollapsed.value = !sidebarCollapsed.value;
};

// Logout Logic
const logoutForm = useForm({});
const logout = () => {
    logoutForm.post(route("logout"));
};

// Initial state based on screen size
onMounted(() => {
    if (window.innerWidth < 1024) {
        sidebarCollapsed.value = false;
    }
});
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex font-sans overflow-x-hidden">
        
        <!-- SIDEBAR (Desktop) -->
        <aside 
            class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 transition-all duration-300 ease-in-out"
            :class="sidebarCollapsed ? 'w-20' : 'w-72'"
        >
            <Sidebar :collapsed="sidebarCollapsed" />
            
            <!-- Collapse Toggle Button (Floating) -->
            <button 
                @click="toggleSidebar"
                class="absolute -right-3 top-24 bg-white border border-gray-200 rounded-full p-1 shadow-sm hover:shadow-md transition-all text-gray-400 hover:text-[#2264EB] z-[60]"
            >
                <ChevronLeftIcon v-if="!sidebarCollapsed" class="w-4 h-4" />
                <ChevronRightIcon v-else class="w-4 h-4" />
            </button>
        </aside>

        <!-- SIDEBAR (Mobile Drawer) -->
        <transition name="fade">
            <div 
                v-if="mobileSidebarOpen" 
                class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-[60] lg:hidden"
                @click="mobileSidebarOpen = false"
            ></div>
        </transition>
        
        <aside 
            class="fixed inset-y-0 left-0 z-[70] w-72 bg-white transition-transform duration-300 ease-in-out lg:hidden shadow-2xl"
            :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <Sidebar :collapsed="false" />
            <button 
                @click="mobileSidebarOpen = false"
                class="absolute top-6 right-6 p-2 text-gray-400 hover:text-gray-900 transition-colors"
            >
                <XMarkIcon class="w-6 h-6" />
            </button>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div 
            class="flex-grow flex flex-col min-w-0 transition-all duration-300 ease-in-out"
            :class="sidebarCollapsed ? 'lg:ml-20' : 'lg:ml-72'"
        >
            <!-- TOP BAR -->
            <header 
                v-if="!hideNavbar"
                class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-gray-100 h-20 flex items-center px-4 sm:px-6 lg:px-8 justify-between"
            >
                <div class="flex items-center gap-4">
                    <!-- Mobile Hamburger -->
                    <button 
                        @click="mobileSidebarOpen = true"
                        class="p-2 -ml-2 text-gray-400 hover:text-gray-500 lg:hidden focus:outline-none"
                    >
                        <Bars3Icon class="w-6 h-6" />
                    </button>

                    <div class="flex items-center gap-3">
                        <span class="font-bold text-gray-800 text-lg lg:text-xl tracking-tight">
                            <span class="underline decoration-[#2264EB] decoration-2 underline-offset-8">
                                {{ areaName }}
                            </span>
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex flex-col items-end mr-2">
                        <span class="text-sm font-bold text-gray-900 leading-tight">{{ user.name }}</span>
                        <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">{{ areaName.replace(' Area', '') }}</span>
                    </div>

                    <form @submit.prevent="logout">
                        <button 
                            type="submit"
                            class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl text-sm font-bold transition-all border border-red-100 shadow-sm group"
                        >
                            <ArrowLeftOnRectangleIcon class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" />
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- MAIN CONTENT -->
            <main class="flex-grow p-4 sm:p-6 lg:p-10 max-w-full">
                <!-- Page Slot Header -->
                <div v-if="$slots.header" class="mb-10">
                    <slot name="header" />
                </div>
                
                <!-- Global Flash Messages -->
                <div
                    v-if="$page.props.flash && $page.props.flash.success"
                    class="mb-6 p-4 rounded-md bg-green-50 border border-green-200"
                >
                    <p class="text-sm font-medium text-green-800">
                        {{ $page.props.flash.success }}
                    </p>
                </div>
                <div
                    v-if="$page.props.flash && $page.props.flash.error"
                    class="mb-6 p-4 rounded-md bg-red-50 border border-red-200"
                >
                    <p class="text-sm font-medium text-red-800">
                        {{ $page.props.flash.error }}
                    </p>
                </div>
                
                <slot />
            </main>

            <!-- FOOTER -->
            <footer
                v-if="!hideFooter"
                class="bg-white border-t border-gray-100 py-8 px-6 lg:px-10"
            >
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-medium text-gray-400 uppercase tracking-widest">
                    <p>&copy; 2026 HDII Jawa Timur. All rights reserved.</p>
                    <div class="flex gap-8">
                        <Link :href="route('home')" class="hover:text-[#2264EB] transition-colors">Website Utama</Link>
                        <a href="https://wa.me/xxx" class="hover:text-[#2264EB] transition-colors">IT Support</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
