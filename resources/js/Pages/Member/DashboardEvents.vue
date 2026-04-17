<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h3 class="text-xl font-bold text-gray-900">Daftar Event</h3>
      <p class="text-sm text-gray-500">Ikuti kegiatan dan kompetisi HDII Jawa Timur.</p>
    </div>

    <!-- Event List Grid -->
    <div v-if="events.length === 0" class="text-center py-12 text-gray-500">
       Belum ada event yang tersedia saat ini.
    </div>
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="event in events" :key="event.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition-shadow">
        <img :src="event.image_url" :alt="event.title" class="w-full h-48 object-cover" />
        <div class="p-5 flex flex-col flex-grow">
          <div class="flex items-center justify-between mb-2">
            <span :class="[event.type === 'kegiatan' ? 'bg-blue-100 text-[#2264EB]' : 'bg-purple-100 text-purple-700', 'px-2.5 py-0.5 rounded-full text-xs font-semibold']">
              {{ event.type === 'kegiatan' ? 'Kegiatan' : 'Kompetisi' }}
            </span>
            <span class="text-xs text-gray-500 font-medium whitespace-nowrap">{{ event.date ? new Date(event.date).toLocaleDateString('id-ID') : 'Tanggal belum tersedia' }}</span>
          </div>
          <h4 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ event.title || 'Tanpa Judul' }}</h4>
          <p class="text-sm text-gray-500 mb-4 line-clamp-3">{{ event.description || 'Tidak ada deskripsi' }}</p>
          
          <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
             <div class="flex flex-col">
               <span class="text-xs text-gray-500 truncate max-w-[120px]">{{ event.location || 'Lokasi TBA' }}</span>
               <span class="font-bold text-[#2264EB]">{{ (event.price || 0) === 0 ? 'Gratis' : 'Rp ' + Number(event.price || 0).toLocaleString('id-ID') }}</span>
             </div>
             <div>
                <!-- If already registered user shouldn't be able to register again, handled in backend but we can show checkmark -->
                <Button v-if="userEvents.includes(event.id)" disabled class="bg-green-500 hover:bg-green-600 text-xs px-3 py-1.5 focus:ring-green-500">
                   Terdaftar
                </Button>
                  <Link v-else :href="route(props.paymentRoute, event.id)" as="button" class="inline-flex items-center justify-center px-4 py-2 bg-[#2264EB] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-[#2264EB] focus:ring-offset-2 transition ease-in-out duration-150">
                     Daftar
                  </Link>
             </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';

const props = defineProps({
    events: {
        type: Array,
        required: true
    },
    userEvents: {
        type: Array,
        default: () => []
    },
    paymentRoute: {
        type: String,
        default: 'member.events.payment'
    }
});

console.log('Events data received:', props.events);
</script>
