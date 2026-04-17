<template>
    <AuthenticatedLayout>
        <Head title="Pencapaian Kepanitiaan - HDII JATIM" />
        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Pencapaian Kepanitiaan
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Pantau kontribusi dan total poin kepanitiaan Anda di berbagai event HDII Jawa Timur.
                    </p>
                </div>

                <!-- Navigation Tabs -->
                <AdminNavTabs />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Total Poin Card -->
                    <Card class="md:col-span-1 p-12 bg-gradient-to-br from-[#2264EB] via-[#1e5adb] to-[#1e40af] text-white shadow-2xl flex flex-col items-center justify-center text-center relative overflow-hidden ring-1 ring-white/20">
                        <h4 class="text-[11px] font-black opacity-80 uppercase tracking-[0.3em] mb-6">Total Poin Kepanitiaan</h4>
                        <p class="text-8xl font-black drop-shadow-[0_20px_20px_rgba(0,0,0,0.3)] leading-none mb-4">{{ totalPoints }}</p>
                        <div class="h-1 w-12 bg-white/20 rounded-full mb-4"></div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-50">Points Accumulated</p>
                    </Card>

                    <!-- Histori Tabel Card -->
                    <Card class="md:col-span-2 p-6 shadow-sm border-t-4 border-[#2264EB]">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Riwayat Kepanitiaan</h3>
                        
                        <div v-if="history.length === 0" class="text-center py-12">
                            <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            <p class="text-gray-500">Belum ada riwayat kepanitiaan yang tercatat.</p>
                        </div>
                        
                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Event</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peran</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Poin</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    <tr v-for="item in history" :key="item.id" class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900">{{ item.title }}</div>
                                            <div class="text-xs text-gray-500">{{ item.date }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="[
                                                'px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide',
                                                roleClass(item.role)
                                            ]">
                                                {{ item.role || 'Peserta' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <span class="text-sm font-black text-[#2264EB]">+{{ item.points || 0 }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </Card>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import AdminNavTabs from "@/Components/Admin/AdminNavTabs.vue";
import Card from "@/Components/Card.vue";

const props = defineProps({
    user: Object,
    totalPoints: Number,
    history: Array,
});

const roleClass = (role) => {
    switch (role) {
        case 'Ketua Panitia': return 'bg-amber-100 text-amber-700 border border-amber-200';
        case 'Panitia Inti': return 'bg-blue-100 text-blue-700 border border-blue-200';
        case 'Panitia Biasa': return 'bg-gray-100 text-gray-700 border border-gray-200';
        default: return 'bg-green-50 text-green-700 border border-green-100';
    }
}
</script>
