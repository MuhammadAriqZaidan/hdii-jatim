<script setup>
import { ref, computed } from "vue";
import { usePage, Link } from "@inertiajs/vue3";
import SidebarLink from "@/Components/SidebarLink.vue";
import { 
    HomeIcon, 
    UserIcon, 
    CalendarIcon, 
    AcademicCapIcon, 
    UsersIcon, 
    QueueListIcon, 
    BriefcaseIcon,
    ChevronDownIcon,
    Bars3Icon,
    XMarkIcon,
    RectangleStackIcon,
    UserGroupIcon,
    StarIcon
} from "@heroicons/vue/24/outline";

const props = defineProps({
    collapsed: {
        type: Boolean,
        default: false
    }
});

const page = usePage();
const user = computed(() => page.props.auth.user);

// Accordion states for Admin
const adminPersonalOpen = ref(true);
const adminManagementOpen = ref(true);

const toggleAdminPersonal = () => {
    if (props.collapsed) return;
    adminPersonalOpen.value = !adminPersonalOpen.value;
};

const toggleAdminManagement = () => {
    if (props.collapsed) return;
    adminManagementOpen.value = !adminManagementOpen.value;
};

// Helper for active state
const isRouteActive = (routeName) => {
    return route().current(routeName);
};

// Role flags (simplified)
const isAdmin = computed(() => user.value?.is_admin);
const isSponsor = computed(() => user.value?.is_sponsor);
const isGuest = computed(() => user.value?.is_guest);
const isPengurus = computed(() => user.value?.is_pengurus);

</script>

<template>
    <div 
        class="flex flex-col h-full bg-white border-r border-gray-200 transition-all duration-300 overflow-hidden"
        :class="collapsed ? 'w-20' : 'w-72'"
    >
        <!-- Logo Section -->
        <div class="p-4 lg:p-6 flex items-center justify-center border-b border-gray-50 h-20 overflow-hidden">
            <Link :href="route('home')" class="flex items-center justify-center w-full h-full">
                <!-- Normal Logo -->
                <img 
                    v-if="!collapsed"
                    src="/images/logo-hdii.png" 
                    alt="HDII Logo" 
                    class="h-10 w-auto object-contain mb-1 transition-opacity duration-300"
                />
                <!-- Collapsed Logo (Cropped or Text) -->
                <div v-else class="flex items-center justify-center bg-gray-900 text-white font-black tracking-tighter text-lg rounded-lg w-10 h-10">
                    H
                </div>
            </Link>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-grow py-4 overflow-y-auto scrollbar-hide">
            
            <!-- ADMIN NAVIGATION -->
            <template v-if="isAdmin">
                <!-- Admin Personal Section -->
                <div class="mb-4">
                    <button 
                        @click="toggleAdminPersonal"
                        v-if="!collapsed"
                        class="w-full flex items-center justify-between px-6 py-2 text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-gray-600 transition-colors"
                    >
                        <span>Menu Personal</span>
                        <ChevronDownIcon 
                            class="w-3 h-3 transition-transform duration-300"
                            :class="adminPersonalOpen ? '' : '-rotate-90'"
                        />
                    </button>
                    <div v-show="collapsed || adminPersonalOpen" class="mt-1">
                        <SidebarLink :href="route('admin.dashboard')" :active="isRouteActive('admin.dashboard')" :icon="HomeIcon" :collapsed="collapsed">
                            Dashboard & Profil
                        </SidebarLink>
                        <SidebarLink :href="route('admin.my-achievements')" :active="isRouteActive('admin.my-achievements')" :icon="StarIcon" :collapsed="collapsed">
                            Pencapaian Event
                        </SidebarLink>
                        <SidebarLink :href="route('admin.my-committee-achievements')" :active="isRouteActive('admin.my-committee-achievements')" :icon="UserGroupIcon" :collapsed="collapsed">
                            Riwayat Kepanitiaan
                        </SidebarLink>
                        <SidebarLink :href="route('admin.available-events')" :active="isRouteActive('admin.available-events')" :icon="CalendarIcon" :collapsed="collapsed">
                            Daftar Event
                        </SidebarLink>
                        <SidebarLink :href="route('admin.my-ska')" :active="isRouteActive('admin.my-ska')" :icon="AcademicCapIcon" :collapsed="collapsed">
                            Pendaftaran SKA
                        </SidebarLink>
                    </div>
                </div>

                <!-- Admin Management Section -->
                <div>
                    <button 
                        @click="toggleAdminManagement"
                        v-if="!collapsed"
                        class="w-full flex items-center justify-between px-6 py-2 text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-gray-600 transition-colors"
                    >
                        <span>Manajemen HDII</span>
                        <ChevronDownIcon 
                            class="w-3 h-3 transition-transform duration-300"
                            :class="adminManagementOpen ? '' : '-rotate-90'"
                        />
                    </button>
                    <div v-show="collapsed || adminManagementOpen" class="mt-1">
                        <SidebarLink :href="route('admin.registrants')" :active="isRouteActive('admin.registrants') || isRouteActive('admin.registrant.detail')" :icon="QueueListIcon" :collapsed="collapsed">
                            Pendaftar & Anggota
                        </SidebarLink>
                        <SidebarLink :href="route('admin.events')" :active="isRouteActive('admin.events*') && !isRouteActive('admin.available-events')" :icon="RectangleStackIcon" :collapsed="collapsed">
                            Kelola Event
                        </SidebarLink>
                        <SidebarLink :href="route('admin.users')" :active="isRouteActive('admin.users') || isRouteActive('admin.user.detail')" :icon="UsersIcon" :collapsed="collapsed">
                            Kelola Akun
                        </SidebarLink>
                        <SidebarLink :href="route('admin.sponsors')" :active="isRouteActive('admin.sponsors')" :icon="BriefcaseIcon" :collapsed="collapsed">
                            Daftar Sponsor
                        </SidebarLink>
                    </div>
                </div>
            </template>

            <!-- SPONSOR NAVIGATION -->
            <template v-else-if="isSponsor">
                <SidebarLink :href="route('sponsor.dashboard')" :active="isRouteActive('sponsor.dashboard')" :icon="HomeIcon" :collapsed="collapsed">
                    Dashboard Sponsor
                </SidebarLink>
                <SidebarLink :href="route('sponsor.packages')" :active="isRouteActive('sponsor.packages')" :icon="RectangleStackIcon" :collapsed="collapsed">
                    Paket Sponsorship
                </SidebarLink>
                <SidebarLink :href="route('sponsor.events')" :active="isRouteActive('sponsor.events')" :icon="CalendarIcon" :collapsed="collapsed">
                    Daftar Event
                </SidebarLink>
            </template>

            <!-- GUEST NAVIGATION -->
            <template v-else-if="isGuest">
                <SidebarLink :href="route('guest.dashboard')" :active="isRouteActive('guest.dashboard')" :icon="HomeIcon" :collapsed="collapsed">
                    Dashboard Tamu
                </SidebarLink>
                <SidebarLink :href="route('guest.achievements')" :active="isRouteActive('guest.achievements')" :icon="StarIcon" :collapsed="collapsed">
                    Pencapaian Event
                </SidebarLink>
                <SidebarLink :href="route('guest.events')" :active="isRouteActive('guest.events')" :icon="CalendarIcon" :collapsed="collapsed">
                    Daftar Event
                </SidebarLink>
            </template>

            <!-- MEMBER NAVIGATION -->
            <template v-else>
                <SidebarLink :href="route('member.dashboard')" :active="isRouteActive('member.dashboard')" :icon="HomeIcon" :collapsed="collapsed">
                    Data Diri & Profil
                </SidebarLink>
                <SidebarLink :href="route('member.achievements')" :active="isRouteActive('member.achievements')" :icon="StarIcon" :collapsed="collapsed">
                    Pencapaian Event
                </SidebarLink>
                <SidebarLink v-if="isPengurus" :href="route('member.committee-achievements')" :active="isRouteActive('member.committee-achievements')" :icon="UserGroupIcon" :collapsed="collapsed">
                    Pencapaian Panitia
                </SidebarLink>
                <SidebarLink :href="route('member.events')" :active="isRouteActive('member.events')" :icon="CalendarIcon" :collapsed="collapsed">
                    Daftar Event
                </SidebarLink>
                <SidebarLink :href="route('member.ska')" :active="isRouteActive('member.ska')" :icon="AcademicCapIcon" :collapsed="collapsed">
                    Pendaftaran SKA
                </SidebarLink>
            </template>

        </nav>

        <!-- Sidebar Footer (Optional) -->
        <div class="px-6 py-6 border-t border-gray-50 flex flex-col gap-2">
            <div v-if="!collapsed" class="flex items-center space-x-3 mb-2 px-2">
                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-[#2264EB] font-bold text-xs">
                    {{ user.name.substring(0, 2).toUpperCase() }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-900 truncate">{{ user.name }}</p>
                    <p class="text-[10px] text-gray-500 truncate">{{ user.email }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
