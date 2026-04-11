<template>
  <AuthenticatedLayout>
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 flex justify-between items-center">
          <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Sponsori Event Kami</h1>
            <p class="mt-2 text-sm text-gray-600">Dukung kegiatan dan kompetisi HDII Jatim untuk meningkatkan eksposur merek Anda, harga disesuaikan khusus paket sponsor.</p>
          </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link :href="route('sponsor.dashboard')" :class="[$page.url === '/sponsor/dashboard' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Data Perusahaan & Profil
            </Link>
            <Link :href="route('sponsor.packages')" :class="[$page.url === '/sponsor/packages' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Paket Sponsor
            </Link>
            <Link :href="route('sponsor.events')" :class="[$page.url === '/sponsor/events' || $page.url.startsWith('/sponsor/events/') ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Daftar Event
            </Link>
          </nav>
        </div>

        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-8 p-4 bg-green-50 rounded-md border border-green-200">
           <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
        </div>

        <!-- Filter Tab -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'all'" :class="[activeTab === 'all' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
              Semua Event
            </button>
            <button @click="activeTab = 'activity'" :class="[activeTab === 'activity' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
              Kegiatan
            </button>
            <button @click="activeTab = 'competition'" :class="[activeTab === 'competition' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
              Kompetisi
            </button>
          </nav>
        </div>

        <div v-if="filteredEvents.length === 0" class="text-center py-12 bg-white rounded-lg shadow-sm border border-gray-100">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada event</h3>
          <p class="mt-1 text-sm text-gray-500">Belum ada event tersedia untuk kategori ini.</p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <Card class="overflow-hidden flex flex-col hover:shadow-lg transition-shadow duration-300 transform hover:-translate-y-1" v-for="event in filteredEvents" :key="event.id">
            <img :src="event.image" :alt="event.title" class="w-full h-48 object-cover object-center" />
            <div class="p-6 flex-grow flex flex-col">
              <div class="flex justify-between items-start mb-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="event.type === 'activity' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'">
                  {{ event.type === 'activity' ? 'Kegiatan' : 'Kompetisi' }}
                </span>
                <span v-if="isSponsored(event.id)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                  Telah Disponsori
                </span>
              </div>
              
              <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ event.title }}</h3>
              <p class="text-sm text-gray-500 mb-4 line-clamp-3 flex-grow">{{ event.description }}</p>
              
              <div class="border-t border-gray-100 pt-4 mt-auto">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                  <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                  {{ new Date(event.date).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                </div>
                <div class="flex items-center text-sm font-bold text-[#2264EB] mb-4">
                  Rp {{ event.sponsor_price.toLocaleString('id-ID') }}
                </div>
                
                <Button v-if="!isSponsored(event.id)" @click="$inertia.visit(route('sponsor.events.payment', event.id))" class="w-full justify-center">Sponsori Event Ini</Button>
                <div v-else class="text-center py-2 px-4 border border-green-300 bg-green-50 text-green-800 rounded-md text-sm font-semibold mt-2">
                  Terdaftar sebagai Sponsor
                </div>
              </div>
            </div>
          </Card>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    events: Array,
    sponsoredEvents: Array,
});

const activeTab = ref('all');

const isSponsored = (eventId) => {
    return props.sponsoredEvents.some(se => se.id === eventId);
};

const filteredEvents = computed(() => {
    if (activeTab.value === 'all') {
        return props.events;
    }
    return props.events.filter(event => event.type === activeTab.value);
});
</script>
