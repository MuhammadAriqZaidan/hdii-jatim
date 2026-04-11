<template>
  <AuthenticatedLayout>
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
           <p class="mt-2 text-sm text-gray-600">Informasi profil lengkap pengguna di sistem (View-Only).</p>
        </div>

        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-8 p-4 bg-green-50 rounded-md border border-green-200">
           <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
        </div>

        <div class="space-y-6">
           <!-- Main Info Card -->
           <Card class="p-8 shadow-sm border-t-4" :class="themeClass">
              <div class="flex items-center justify-between border-b border-gray-100 pb-8 mb-8">
                 <div class="flex items-center space-x-6">
                    <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-3xl font-bold uppercase shadow-lg" :class="bgThemeClass">
                       {{ detailUser.name.substring(0, 2) }}
                    </div>
                    <div>
                       <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ detailUser.name }}</h3>
                       <p class="text-lg font-medium text-gray-500 mb-2">{{ detailUser.email }}</p>
                       <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold border uppercase tracking-wide mr-2" :class="badgeThemeClass">
                          {{ roleName }}
                       </span>
                       <span v-if="detailUser.membership_type" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wide">
                          {{ detailUser.membership_type }}
                       </span>
                    </div>
                 </div>
                 <div class="flex items-center space-x-3">
                    <Link
                       v-if="!detailUser.is_admin && !detailUser.is_sponsor && detailUser.member_number"
                       :href="route('admin.users.promote', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm"
                       @click="confirmPromote($event)"
                    >
                       Jadikan Admin
                    </Link>

                    <Link
                       v-if="detailUser.is_admin"
                       :href="route('admin.users.revoke', detailUser.id)" 
                       method="post" 
                       as="button"
                       class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm"
                       @click="confirmRevoke($event)"
                    >
                       Cabut Status Admin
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
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status Pembayaran</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">
                           <span v-if="detailUser.is_paid" class="text-green-600">Lunas / Bebas Biaya</span>
                           <span v-else class="text-red-500">Belum Dibayar</span>
                       </dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Anggota</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.member_number || 'Belum diberikan' }}</dd>
                    </div>
                 </div>

                 <!-- Education & Pro -->
                 <div class="space-y-6">
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pendidikan Terakhir</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.education || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pengalaman Profesional</dt>
                       <dd class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100 min-h-[80px]">
                          {{ detailUser.experience || 'Tidak ada deskripsi pengalaman.' }}
                       </dd>
                    </div>
                    <div v-if="!detailUser.is_admin && !detailUser.is_sponsor">
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Event Diikuti</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ detailUser.events ? detailUser.events.length : 0 }} Event</dd>
                    </div>
                 </div>
              </div>
           </Card>

           <!-- Documents & Media Card -->
           <Card v-if="detailUser.doc_link || detailUser.portfolio_link || detailUser.extra_message" class="p-8 shadow-sm border-t-4 border-amber-500">
              <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                 <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                 Berkas & Dokumen Pendukung
              </h4>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                 <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center hover:shadow-md transition-shadow duration-300">
                    <div class="bg-blue-100 p-3 rounded-full mr-4 text-[#2264EB]">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="flex-grow">
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Dokumen Pendukung</p>
                       <a v-if="detailUser.doc_link" :href="detailUser.doc_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Download / Lihat Berkas</a>
                       <span v-else class="text-sm text-gray-500">Lampiran Tidak Tersedia</span>
                    </div>
                 </div>

                 <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center hover:shadow-md transition-shadow duration-300">
                    <div class="bg-indigo-100 p-3 rounded-full mr-4 text-indigo-600">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-16h8m-8 4h8m-8 4h8m-11 8h.01M3 21h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-grow">
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Portfolio Karya</p>
                       <a v-if="detailUser.portfolio_link" :href="detailUser.portfolio_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Buka Link Portfolio</a>
                       <span v-else class="text-sm text-gray-500">Portfolio Tidak Tersedia</span>
                    </div>
                 </div>
              </div>

              <div v-if="detailUser.extra_message">
                  <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Pesan Tambahan</p>
                  <p class="text-sm text-gray-600 bg-amber-50 p-5 rounded-xl border border-amber-100 italic leading-relaxed">
                     {{ detailUser.extra_message }}
                  </p>
              </div>
           </Card>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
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
    if (!confirm(`Apakah Anda yakin ingin memberikan hak akses Admin penuh kepada ${props.detailUser.name}?`)) {
        e.preventDefault();
    }
};

const confirmRevoke = (e) => {
    if (!confirm(`Apakah Anda yakin ingin menurunkan ${props.detailUser.name} kembali menjadi Member biasa? Hak akses mereka ke Panel Admin akan dicabut seketika.`)) {
        e.preventDefault();
    }
};
</script>
