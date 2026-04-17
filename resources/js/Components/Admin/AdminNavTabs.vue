<script setup>
import { ref, computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();

// Helper to determine active sections based on current component
const isPersonalActive = computed(() => {
    return [
        'Admin/Dashboard', 
        'Admin/MyAchievements', 
        'Admin/MyCommitteeAchievements', 
        'Admin/AvailableEvents', 
        'Admin/EventPayment', 
        'Admin/MySKA'
    ].includes(page.component);
});

const isManagementActive = computed(() => {
    return [
        'Admin/Registrants', 
        'Admin/RegistrantDetail', 
        'Admin/Members',
        'Admin/Events',
        'Admin/Users',
        'Admin/UserDetail',
        'Admin/Sponsors'
    ].some(comp => page.component.startsWith(comp.split('/')[0] + '/' + comp.split('/')[1]));
});

// Accordion state - default open based on active page
const openSection = ref(isManagementActive.value ? 'management' : 'personal');

const toggleSection = (section) => {
    openSection.value = openSection.value === section ? null : section;
};
</script>

<template>
    <div class="mb-8 space-y-4">
        <!-- Section: Menu Personal -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300">
            <button 
                @click="toggleSection('personal')"
                class="w-full flex items-center justify-between p-4 text-left hover:bg-gray-50 transition-colors group"
            >
                <div class="flex items-center space-x-3">
                    <div :class="[openSection === 'personal' || isPersonalActive ? 'bg-[#2264EB] text-white' : 'bg-gray-100 text-gray-500', 'p-2 rounded-lg transition-colors']">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <span class="font-bold text-gray-900">Menu Personal Admin</span>
                </div>
                <svg 
                    :class="[openSection === 'personal' ? 'rotate-180' : '', 'w-5 h-5 text-gray-400 transition-transform duration-300']" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <div v-show="openSection === 'personal'" class="px-4 pb-4 animate-fadeIn">
                <nav class="flex flex-wrap gap-2 pt-2 border-t border-gray-50">
                    <Link
                        :href="route('admin.dashboard')"
                        :class="[
                            $page.component === 'Admin/Dashboard' ? 'bg-[#2264EB] text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Profil & Data Diri
                    </Link>
                    <Link
                        :href="route('admin.my-achievements')"
                        :class="[
                            $page.component === 'Admin/MyAchievements' ? 'bg-[#2264EB] text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Pencapaian Event
                    </Link>
                    <Link
                        :href="route('admin.my-committee-achievements')"
                        :class="[
                            $page.component === 'Admin/MyCommitteeAchievements' ? 'bg-[#2264EB] text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Riwayat Kepanitiaan
                    </Link>
                    <Link
                        :href="route('admin.available-events')"
                        :class="[
                            $page.component === 'Admin/AvailableEvents' || $page.component === 'Admin/EventPayment' ? 'bg-[#2264EB] text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Daftar Event
                    </Link>
                    <Link
                        :href="route('admin.my-ska')"
                        :class="[
                            $page.component === 'Admin/MySKA' ? 'bg-[#2264EB] text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Pendaftaran SKA
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Section: Menu Manajemen -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300">
            <button 
                @click="toggleSection('management')"
                class="w-full flex items-center justify-between p-4 text-left hover:bg-gray-50 transition-colors group"
            >
                <div class="flex items-center space-x-3">
                    <div :class="[openSection === 'management' || isManagementActive ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500', 'p-2 rounded-lg transition-colors']">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <span class="font-bold text-gray-900">Menu Manajemen HDII</span>
                </div>
                <svg 
                    :class="[openSection === 'management' ? 'rotate-180' : '', 'w-5 h-5 text-gray-400 transition-transform duration-300']" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <div v-show="openSection === 'management'" class="px-4 pb-4 animate-fadeIn">
                <nav class="flex flex-wrap gap-2 pt-2 border-t border-gray-50">
                    <Link
                        :href="route('admin.registrants')"
                        :class="[
                            $page.component.includes('Registrant') || $page.component === 'Admin/Members' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Data Pendaftar & Keanggotaan
                    </Link>
                    <Link
                        :href="route('admin.events')"
                        :class="[
                            $page.component.startsWith('Admin/Events') && $page.component !== 'Admin/EventPayment' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Kelola Event
                    </Link>
                    <Link
                        :href="route('admin.users')"
                        :class="[
                            $page.component.includes('User') ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Kelola Akun Admin/Pengurus
                    </Link>
                    <Link
                        :href="route('admin.sponsors')"
                        :class="[
                            $page.component === 'Admin/Sponsors' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-gray-100',
                            'px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200'
                        ]"
                    >
                        Daftar Sponsor
                    </Link>
                </nav>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
}
</style>
