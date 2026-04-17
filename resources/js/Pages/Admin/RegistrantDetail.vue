<template>
  <AuthenticatedLayout>
    <Head title="Detail Pendaftar" />
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Breadcrumbs -->
        <div class="mb-8">
           <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
              <Link :href="route('admin.registrants')" class="px-4 py-2 bg-[#2264EB] text-white font-bold rounded-lg hover:bg-blue-800 transition flex items-center shadow-sm">
                 <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                 Kembali ke Daftar Data
              </Link>
           </nav>
           <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Detail Profil: {{ registrant.name }}</h2>
           <p class="mt-2 text-sm text-gray-600">Review lengkap data profil dan dokumen pendukung anggota.</p>
        </div>

        <div class="space-y-6">
           <!-- Main Info Card -->
           <Card class="p-8 shadow-sm border-t-4 border-[#2264EB]">
              <div class="flex items-center space-x-6 mb-8 border-b border-gray-100 pb-8">
                 <div class="h-24 w-24 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-3xl font-bold uppercase shadow-lg">
                    {{ registrant.name.substring(0, 2) }}
                 </div>
                 <div>
                    <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ registrant.name }}</h3>
                    <p class="text-lg font-medium text-gray-500 mb-2">{{ registrant.email }}</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wide">
                       {{ registrant.membership_type || 'Belum Ditentukan' }}
                    </span>
                 </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                 <!-- Personal Info -->
                 <div class="space-y-6">
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ registrant.name }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Institusi / Afiliasi</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ registrant.institution || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor WhatsApp</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ registrant.phone || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Kota Domisili</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ registrant.city || '-' }}</dd>
                    </div>
                 </div>

                 <!-- Education & Pro -->
                 <div class="space-y-6">
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pendidikan Terakhir</dt>
                       <dd class="text-sm font-semibold text-gray-900 border-b border-gray-50 pb-2">{{ registrant.education || '-' }}</dd>
                    </div>
                    <div>
                       <dt class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pengalaman Profesional</dt>
                       <dd class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100 min-h-[80px]">
                          {{ registrant.experience || 'Tidak ada deskripsi pengalaman.' }}
                       </dd>
                    </div>
                 </div>
              </div>
           </Card>

           <!-- Documents & Media Card -->
           <Card class="p-8 shadow-sm border-t-4 border-amber-500">
              <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                 <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                 Berkas & Dokumen Pendukung
              </h4>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center hover:shadow-md transition-shadow transition-duration-300">
                    <div class="bg-blue-100 p-3 rounded-full mr-4 text-[#2264EB]">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="flex-grow">
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Dokumen Pendukung</p>
                       <a v-if="registrant.doc_link" :href="registrant.doc_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Download / Lihat Berkas</a>
                       <span v-else class="text-sm text-gray-500">Lampiran Tidak Tersedia</span>
                    </div>
                 </div>

                 <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center hover:shadow-md transition-shadow transition-duration-300">
                    <div class="bg-indigo-100 p-3 rounded-full mr-4 text-indigo-600">
                       <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-16h8m-8 4h8m-8 4h8m-11 8h.01M3 21h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-grow">
                       <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Portfolio Karya</p>
                       <a v-if="registrant.portfolio_link" :href="registrant.portfolio_link" target="_blank" class="text-sm font-bold text-[#2264EB] hover:underline">Buka Link Portfolio</a>
                       <span v-else class="text-sm text-gray-500">Portfolio Tidak Tersedia</span>
                    </div>
                 </div>
              </div>
           </Card>

           <!-- Extra Message Card -->
           <Card class="p-8 shadow-sm border-t-4 border-green-500">
              <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                 <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                 Pesan Tambahan (Optional)
              </h4>
              <p class="text-sm text-gray-600 bg-green-50 p-5 rounded-xl border border-green-100 italic leading-relaxed">
                 {{ registrant.extra_message || 'Tidak ada pesan tambahan dari pendaftar.' }}
              </p>
           </Card>

           <!-- Status Verifikasi -->
           <div class="flex flex-col space-y-4 pt-6">
              <div class="flex items-center">
                 <span class="text-sm text-gray-500 mr-3">Status Saat Ini:</span>
                 <span v-if="registrant.member_number" class="px-4 py-1.5 rounded-full text-xs font-black bg-green-100 text-green-800 border-2 border-green-200 uppercase tracking-tighter">Verified ({{ registrant.member_number }})</span>
                 <span v-else-if="registrant.is_paid" class="px-4 py-1.5 rounded-full text-xs font-black bg-amber-100 text-amber-800 border-2 border-amber-200 uppercase tracking-tighter">Paid (Waiting Verification)</span>
                 <span v-else class="px-4 py-1.5 rounded-full text-xs font-black bg-red-100 text-red-800 border-2 border-red-200 uppercase tracking-tighter">Unpaid</span>
              </div>

              <!-- Verification Form Card (Only if Paid & No Member Number) -->
              <Card v-if="registrant.is_paid && !registrant.member_number" class="p-8 shadow-md border-t-4 border-[#2264EB] bg-blue-50/30">
                 <h4 class="text-lg font-bold text-gray-900 mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-[#2264EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Verifikasi Anggota Resmi
                 </h4>
                 <p class="text-sm text-gray-600 mb-6">Masukkan Nomor Anggota resmi untuk mensahkan pendaftar ini sebagai anggota HDII Jatim.</p>

                 <form @submit.prevent="submitVerification" class="space-y-4">
                    <div>
                       <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Anggota</label>
                       <div class="flex gap-2">
                          <input 
                             type="text" 
                             v-model="verificationForm.member_number" 
                             class="flex-grow block border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-3"
                             placeholder="Contoh: 098/JATIM/SBY/AP"
                             required
                          />
                          <Button 
                             type="submit" 
                             class="bg-green-600 hover:bg-green-700 px-6 shadow-sm transition-all"
                             :disabled="verificationForm.processing"
                          >
                             {{ verificationForm.processing ? 'Memproses...' : 'Verifikasi Sekarang' }}
                          </Button>
                       </div>
                       <div v-if="verificationForm.errors.member_number" class="text-red-500 text-xs mt-1">{{ verificationForm.errors.member_number }}</div>
                       <p class="text-[10px] text-gray-400 mt-2 italic">Format: [Nomor]/JATIM/[KOTA]/[SUFFIX] (AP=Professional, ASS=Afiliasi)</p>
                    </div>
                 </form>
              </Card>
           </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    registrant: Object,
});

const verificationForm = useForm({
    member_number: '',
});

const submitVerification = () => {
    verificationForm.post(route('admin.registrants.verify', props.registrant.id), {
        onSuccess: () => {
             // Redirected by controller
        }
    });
};
</script>
