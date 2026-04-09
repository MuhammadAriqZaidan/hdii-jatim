<template>
  <AppLayout>
    <!-- Header -->
    <div class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]" style="background-image: url('/images/headers/keanggotaan.jpg');">
      <div class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Pendaftaran Anggota</h1>
        <p class="text-xl text-white">Bergabunglah dengan komunitas profesional HDII Jawa Timur</p>
      </div>
    </div>

    <div class="py-16 bg-gray-50 min-h-screen">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <Card class="mt-8 border-t-4 border-t-[#2264EB]">
           <form @submit.prevent="showNotification" class="space-y-6">
              
              <div v-if="notificationVisible" class="p-4 rounded-md bg-blue-50 border border-blue-200 transition">
                <div class="flex">
                  <div class="flex-shrink-0">
                    <InformationCircleIcon class="h-5 w-5 text-[#2264EB]" aria-hidden="true" />
                  </div>
                  <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Pemberitahuan Pendaftaran</h3>
                    <div class="mt-2 text-sm text-blue-700">
                      <p>Pendaftaran belum tersedia, akan segera hadir.</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Dua grid kolom untuk form umum -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                   <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                   <input type="text" id="name" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Masukkan nama lengkap" />
                 </div>

                 <div>
                   <label for="institution" class="block text-sm font-medium text-gray-700">Institusi <span class="text-red-500">*</span></label>
                   <input type="text" id="institution" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: Studio Desain" />
                 </div>
                 
                 <div>
                   <label for="email" class="block text-sm font-medium text-gray-700">Email Utama <span class="text-red-500">*</span></label>
                   <input type="email" id="email" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="you@example.com" />
                 </div>

                 <div>
                   <label for="phone" class="block text-sm font-medium text-gray-700">Nomor HP <span class="text-red-500">*</span></label>
                   <input type="tel" id="phone" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="08123456789" />
                 </div>

                 <div>
                   <label for="city" class="block text-sm font-medium text-gray-700">Kota Domisili <span class="text-red-500">*</span></label>
                   <input type="text" id="city" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: Surabaya" />
                 </div>
              </div>

              <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Jenis Keanggotaan <span class="text-red-500">*</span></label>
                <select id="type" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border bg-white">
                  <option value="">-- Pilih Jenis --</option>
                  <option>Profesional</option>
                  <option>Associate</option>
                  <option>Afiliasi</option>
                  <option>Korporasi</option>
                  <option>Kehormatan</option>
                </select>
              </div>

              <div>
                 <label for="education" class="block text-sm font-medium text-gray-700">Riwayat Pendidikan Terakhir</label>
                 <input type="text" id="education" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: S1 Desain Interior ITS" />
              </div>

              <div>
                 <label for="experience" class="block text-sm font-medium text-gray-700">Pengalaman Profesional</label>
                 <textarea id="experience" rows="3" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Jelaskan secara singkat pengalaman Anda..."></textarea>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                   <label for="docs" class="block text-sm font-medium text-gray-700">Link Dokumen Pendukung</label>
                   <input type="url" id="docs" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="https://drive.google.com/..." />
                   <p class="mt-1 text-xs text-gray-500">Ijazah / Sertifikat / Rekomendasi</p>
                 </div>
                 
                 <div>
                   <label for="portfolio" class="block text-sm font-medium text-gray-700">Link Portfolio</label>
                   <input type="url" id="portfolio" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="https://behance.net/..." />
                 </div>
              </div>

              <div>
                 <label for="notes" class="block text-sm font-medium text-gray-700">Pesan Tambahan (Opsional)</label>
                 <textarea id="notes" rows="2" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Ada pesan tambahan?"></textarea>
              </div>

              <div class="pt-6 border-t border-gray-200">
                <Button type="submit" class="w-full text-base py-3">Kirim Pendaftaran</Button>
              </div>
           </form>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import SectionHeader from '@/Components/SectionHeader.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import { InformationCircleIcon } from '@heroicons/vue/24/outline';

const notificationVisible = ref(false);

const showNotification = () => {
   notificationVisible.value = true;
   setTimeout(() => {
      notificationVisible.value = false;
   }, 5000); // hilangkan alert setelah 5 detik
};
</script>
