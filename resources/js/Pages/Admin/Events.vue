<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Event" />
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 items-center w-full">
          <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Manajemen Event</h2>
            <p class="mt-2 text-sm text-gray-600">Terbitkan dan kelola event HDII Jatim secara langsung.</p>
          </div>
        </div>

        <!-- Navigation Tabs -->
        <AdminNavTabs />

        <!-- Add Button (Moved Below Tabs) -->
        <div class="flex justify-end mb-6">
          <Link 
            :href="route('admin.events.create')" 
            class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-[#2264EB] hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-300 transform hover:scale-105"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambahkan Event
          </Link>
        </div>

        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 flex items-center text-green-700">
           <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
           <span class="text-sm font-bold">{{ $page.props.flash.success }}</span>
        </div>

        <Card class="overflow-hidden shadow-xl border-0 ring-1 ring-gray-200 rounded-2xl">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Event</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Tipe</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Waktu & Tempat</th>
                  <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Peserta / Kuota</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Harga</th>
                  <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-100">
                <tr v-for="event in events" :key="event.id" class="hover:bg-gray-50/50 transition-colors">
                  <td class="px-6 py-5 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="h-12 w-12 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                        <img v-if="event.image_url" :src="event.image_url" class="h-full w-full object-cover text-xs" alt="" />
                        <div v-else class="h-full w-full flex items-center justify-center text-gray-300">
                          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-16h8m-8 4h8m-8 4h8m-11 8h.01M3 21h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-black text-gray-900">{{ event.title }}</div>
                        <div class="text-[10px] text-gray-400 font-mono uppercase tracking-tighter">{{ event.slug }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-5 whitespace-nowrap">
                    <span :class="[
                      event.type === 'kompetisi' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-blue-100 text-blue-700 border-blue-200',
                      'px-3 py-1 inline-flex text-[10px] leading-5 font-black rounded-full border uppercase tracking-wide'
                    ]">
                      {{ event.type }}
                    </span>
                  </td>
                  <td class="px-6 py-5 whitespace-nowrap">
                    <div class="text-sm text-gray-900 font-semibold">{{ event.date || '-' }}</div>
                    <div class="text-xs text-gray-500">{{ event.location || '-' }}</div>
                  </td>
                  <td class="px-6 py-5 whitespace-nowrap text-center">
                    <div class="inline-flex flex-col items-center">
                       <span class="text-sm font-black text-[#2264EB]">{{ event.users_count }}</span>
                       <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">/ {{ event.max_participants || '∞' }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-5 whitespace-nowrap">
                    <div class="text-sm font-bold text-gray-900">Rp {{ event.price.toLocaleString() }}</div>
                  </td>
                  <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex justify-end space-x-2">
                       <Link 
                         :href="route('admin.events.edit', event.id)" 
                         class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                         title="Edit Event"
                       >
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                       </Link>
                       <button 
                         @click="deleteEvent(event)" 
                         class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                         title="Hapus Event"
                       >
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                       </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="events.length === 0">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                        Belum ada data event. Tambahkan event pertama Anda!
                    </td>
                </tr>
              </tbody>
            </table>
          </div>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminNavTabs from '@/Components/Admin/AdminNavTabs.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    events: Array,
});

const deleteForm = useForm({});

const deleteEvent = (event) => {
    if (confirm(`Apakah Anda yakin ingin menghapus event "${event.title}"? Semua data pendaftaran terkait juga akan terpengaruh.`)) {
        deleteForm.delete(route('admin.events.destroy', event.id), {
            preserveScroll: true,
        });
    }
};
</script>
