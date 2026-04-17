<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import GuestNavTabs from '@/Components/Guest/GuestNavTabs.vue';

const props = defineProps({
    events: Array,
    userEvents: Array,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Daftar Event - HDII JATIM" />

        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Selamat datang, {{ user.name.split(' ')[0] }}!
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">Telusuri dan daftar event terbaru dari HDII Jawa Timur.</p>
                </div>

                <!-- Navigation Tabs -->
                <GuestNavTabs />

                <!-- Events Content -->
                <div v-if="events.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="event in events" :key="event.id" class="flex flex-col bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 group">
                        <div class="h-48 bg-gray-100 relative overflow-hidden">
                            <img v-if="event.image_url" :src="event.image_url" :alt="event.title" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div v-else class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80"></div>
                            <div class="absolute top-4 left-4">
                                <span class="bg-[#2264EB] text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg">
                                    {{ event.type === 'kegiatan' ? 'Kegiatan' : 'Kompetisi' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h2 class="text-xl font-extrabold text-gray-900 line-clamp-2 mb-3 group-hover:text-[#2264EB] transition-colors">
                                {{ event.title }}
                            </h2>
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-sm text-gray-500 font-bold">
                                    <svg class="w-4 h-4 mr-2 text-[#2264EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ formatDate(event.date) }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500 font-bold text-right ml-auto">
                                    <span class="text-lg font-black text-[#2264EB]">
                                        {{ (event.price || 0) === 0 ? 'Gratis' : 'Rp ' + Number(event.price || 0).toLocaleString('id-ID') }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mt-auto">
                                <Button v-if="userEvents.includes(event.id)" disabled class="w-full justify-center py-3 bg-green-500 !text-white opacity-80 cursor-not-allowed">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Terdaftar
                                </Button>
                                <Link 
                                    v-else
                                    :href="route('guest.events.payment', event.id)"
                                    as="button"
                                    class="w-full text-center py-3 bg-[#2264EB] text-white text-sm font-black rounded-2xl hover:bg-blue-700 hover:scale-[1.03] transition-all shadow-lg active:scale-95 shadow-blue-200"
                                >
                                    Daftar Sekarang
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-32">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-400">Belum ada event tersedia</h2>
                    <p class="text-gray-400 mt-2">Nantikan terus update kegiatan dari kami.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
