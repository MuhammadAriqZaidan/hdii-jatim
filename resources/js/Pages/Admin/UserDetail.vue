<template>
  <AuthenticatedLayout>
    <Head title="Detail Akun" />
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Breadcrumbs -->
        <div class="mb-8 flex justify-between items-center">
           <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
              <Link :href="route('admin.users')" class="px-4 py-2 bg-[#2264EB] text-white font-bold rounded-lg hover:bg-blue-800 transition flex items-center shadow-sm">
                 <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                 Kembali ke Data Akun
              </Link>
           </nav>
        </div>
        <div class="mb-8">
           <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Detail Akun: {{ detailUser.name }}</h2>
           <p class="mt-2 text-sm text-gray-600">Informasi profil lengkap dan pengaturan hak akses pengguna.</p>
        </div>

        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-8 p-4 bg-green-50 rounded-md border border-green-200">
           <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
        </div>
        <div v-if="$page.props.flash && $page.props.flash.error" class="mb-8 p-4 bg-red-50 rounded-md border border-red-200">
           <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
        </div>

        <div class="space-y-6">
           <!-- Main Info Card -->
           <Card class="p-8 shadow-sm border-t-4" :class="themeClass">
              <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 pb-8 mb-8 gap-6">
                 <div class="flex items-center space-x-6">
                    <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-3xl font-bold uppercase shadow-lg flex-shrink-0" :class="bgThemeClass">
                       {{ detailUser.name.substring(0, 2) }}
                    </div>
                    <div>
                       <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ detailUser.name }}</h3>
                       <p class="text-lg font-medium text-gray-500 mb-2">{{ detailUser.email }}</p>
                       <div class="flex flex-wrap gap-2">
                          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold border uppercase tracking-wide" :class="badgeThemeClass">
                             {{ roleName }}
                          </span>
                          <span v-if="detailUser.is_pengurus" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-amber-50 text-amber-700 border border-amber-100 uppercase tracking-wide">
                             Pengurus
                          </span>
                          <span v-if="detailUser.membership_type" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wide">
                             {{ detailUser.membership_type }}
                          </span>
                       </div>
                    </div>
                 </div>
                 
                 <!-- Action Buttons -->
                 <div class="flex flex-wrap items-center gap-3">
                    <!-- Admin Toggles -->
                    <Link
                       v-if="!detailUser.is_admin && !detailUser.is_sponsor && detailUser.member_number"
                       :href="route('admin.users.promote', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 transition shadow-sm"
                       @click="confirmPromote($event)"
                    >
                       Jadikan Admin
                    </Link>

                    <Link
                       v-if="detailUser.is_admin"
                       :href="route('admin.users.revoke', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-800 transition shadow-sm"
                       @click="confirmRevoke($event)"
                    >
                       Cabut Admin
                    </Link>

                    <!-- Pengurus Toggles -->
                    <Link
                       v-if="!detailUser.is_admin && !detailUser.is_sponsor && !detailUser.is_pengurus"
                       :href="route('admin.users.promote-pengurus', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-amber-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-600 transition shadow-sm"
                    >
                       Jadikan Pengurus
                    </Link>

                    <Link
                       v-if="detailUser.is_pengurus"
                       :href="route('admin.users.revoke-pengurus', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-gray-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition shadow-sm"
                    >
                       Cabut Pengurus
                    </Link>
                 </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                 <!-- Personal Info -->
                 <div class="space-y-6">
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap PIC</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.name }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Institusi / Perusahaan</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.institution || detailUser.company_name || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Telepon / WhatsApp</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.phone || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Kota Domisili</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.city || '-' }}</dd>
                    </div>
                 </div>

                 <!-- Status & Membership -->
                 <div class="space-y-6">
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status Pembayaran Member</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">
                           <span v-if="detailUser.is_paid" class="text-green-600">Lunas / Bebas Biaya</span>
                           <span v-else class="text-red-500">Belum Dibayar</span>
                       </dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Anggota</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.member_number || 'Belum diberikan' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pendidikan Terakhir</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.education || '-' }}</dd>
                    </div>
                 </div>
              </div>
           </Card>

           <!-- Event History & Override Section -->
           <Card class="p-8 shadow-sm border-t-4 border-indigo-500">
              <div class="flex items-center justify-between mb-6">
                 <h4 class="text-lg font-bold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Riwayat Partisipasi Event
                 </h4>
                 <span class="text-sm font-medium text-gray-500">{{ detailUser.events ? detailUser.events.length : 0 }} Event diaktifkan</span>
              </div>

              <div v-if="!detailUser.events || detailUser.events.length === 0" class="text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                 <p class="text-gray-500">Belum ada riwayat event untuk pengguna ini.</p>
              </div>

              <div v-else class="overflow-hidden bg-white rounded-xl border border-gray-200">
                 <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                       <tr>
                          <th class="px-6 py-3 text-left font-bold text-gray-600 uppercase tracking-wider">Event</th>
                          <th class="px-6 py-3 text-left font-bold text-gray-600 uppercase tracking-wider">Peran (Role)</th>
                          <th class="px-6 py-3 text-center font-bold text-gray-600 uppercase tracking-wider">Poin</th>
                          <th class="px-6 py-3 text-right font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                       </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                       <tr v-for="event in detailUser.events" :key="event.id" class="hover:bg-gray-50 transition-colors">
                          <td class="px-6 py-4">
                             <div class="font-bold text-gray-900">{{ event.title }}</div>
                             <div class="text-xs text-gray-500">{{ event.date }}</div>
                          </td>
                          <td class="px-6 py-4">
                             <template v-if="editingEventId === event.id">
                                <select v-model="editForm.committee_role" class="block w-full text-xs border-gray-300 rounded-md py-1">
                                   <option value="Ketua Panitia">Ketua Panitia</option>
                                   <option value="Panitia Inti">Panitia Inti</option>
                                   <option value="Panitia Biasa">Panitia Biasa</option>
                                   <option value="Peserta">Peserta</option>
                                </select>
                             </template>
                             <span v-else class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium border border-gray-200">
                                {{ event.pivot.committee_role || 'Peserta' }}
                             </span>
                          </td>
                          <td class="px-6 py-4 text-center">
                             <template v-if="editingEventId === event.id">
                                <input v-model.number="editForm.points_earned" type="number" class="w-20 text-xs border-gray-300 rounded-md py-1 text-center" />
                             </template>
                             <span v-else class="font-bold text-indigo-600">{{ event.pivot.points_earned || 0 }}</span>
                          </td>
                          <td class="px-6 py-4 text-right">
                             <div v-if="editingEventId === event.id" class="flex justify-end space-x-2">
                                <button @click="saveEdit(event)" class="text-green-600 hover:text-green-800 font-bold">Simpan</button>
                                <button @click="cancelEdit()" class="text-gray-400 hover:text-gray-600">Batal</button>
                             </div>
                             <button v-else @click="startEdit(event)" class="text-[#2264EB] hover:text-blue-800 font-bold flex items-center float-right">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit
                             </button>
                          </td>
                       </tr>
                    </tbody>
                 </table>
              </div>
           </Card>

           <!-- Documents & Media Card -->
           <Card v-if="detailUser.doc_link || detailUser.portfolio_link" class="p-8 shadow-sm border-t-4 border-amber-500">
              <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                 <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                 Berkas & Dokumen Pendukung
              </h4>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div v-if="detailUser.doc_link" class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full mr-4 text-[#2264EB]">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Dokumen Pendukung</p>
                       <a :href="detailUser.doc_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Lihat Lampiran</a>
                    </div>
                 </div>

                 <div v-if="detailUser.portfolio_link" class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center">
                    <div class="bg-indigo-100 p-3 rounded-full mr-4 text-indigo-600">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-16h8m-8 4h8m-8 4h8m-11 8h.01M3 21h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Portfolio Karya</p>
                       <a :href="detailUser.portfolio_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Buka Portfolio</a>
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
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    detailUser: Object,
});

const is_admin = computed(() => props.detailUser.is_admin);
const is_sponsor = computed(() => props.detailUser.is_sponsor);

const roleName = computed(() => {
    if (is_admin.value) return 'Admin';
    if (is_sponsor.value) return 'Sponsor';
    return 'Member';
});

const themeClass = computed(() => {
    if (is_admin.value) return 'border-red-600';
    if (is_sponsor.value) return 'border-purple-600';
    return 'border-[#2264EB]';
});

const bgThemeClass = computed(() => {
    if (is_admin.value) return 'bg-red-600';
    if (is_sponsor.value) return 'bg-purple-600';
    return 'bg-[#2264EB]';
});

const badgeThemeClass = computed(() => {
    if (is_admin.value) return 'bg-red-50 text-red-700 border-red-100';
    if (is_sponsor.value) return 'bg-purple-50 text-purple-700 border-purple-100';
    return 'bg-blue-50 text-blue-700 border-blue-100';
});

const confirmPromote = (e) => {
    if (!confirm(`Berikan hak akses Admin penuh kepada ${props.detailUser.name}?`)) {
        e.preventDefault();
    }
};

const confirmRevoke = (e) => {
    if (!confirm(`Cabut hak akses Admin dari ${props.detailUser.name}?`)) {
        e.preventDefault();
    }
};

// --- Override Logic ---
const editingEventId = ref(null);
const editForm = useForm({
    committee_role: '',
    points_earned: 0,
});

const startEdit = (event) => {
    editingEventId.value = event.id;
    editForm.committee_role = event.pivot.committee_role || 'Peserta';
    editForm.points_earned = event.pivot.points_earned || 0;
};

const cancelEdit = () => {
    editingEventId.value = null;
    editForm.reset();
};

const saveEdit = (event) => {
    editForm.post(route('admin.users.update-participation', { 
        user: props.detailUser.id,
        event: event.id 
    }), {
        onSuccess: () => cancelEdit(),
        preserveScroll: true,
    });
};
</script>
