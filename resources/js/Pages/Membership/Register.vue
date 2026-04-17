<template>
  <Head title="Pendaftaran Anggota" />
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
           <form @submit.prevent="submit" class="space-y-6">
              
              <!-- Dua grid kolom untuk form umum -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                   <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                   <input type="text" id="name" v-model="form.name" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Masukkan nama lengkap" />
                   <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                 </div>

                 <div>
                   <label for="institution" class="block text-sm font-medium text-gray-700">Institusi <span class="text-red-500">*</span></label>
                   <input type="text" id="institution" v-model="form.institution" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: Studio Desain" />
                   <div v-if="form.errors.institution" class="text-red-500 text-xs mt-1">{{ form.errors.institution }}</div>
                 </div>
                 
                 <div>
                   <label for="email" class="block text-sm font-medium text-gray-700">Email Utama <span class="text-red-500">*</span></label>
                   <input type="email" id="email" v-model="form.email" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="you@example.com" />
                   <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                 </div>

                 <div>
                   <label for="phone" class="block text-sm font-medium text-gray-700">Nomor HP <span class="text-red-500">*</span></label>
                   <input type="tel" id="phone" v-model="form.phone" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="08123456789" />
                   <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</div>
                 </div>

                 <div>
                   <label for="city" class="block text-sm font-medium text-gray-700">Kota Domisili <span class="text-red-500">*</span></label>
                   <input type="text" id="city" v-model="form.city" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: Surabaya" />
                   <div v-if="form.errors.city" class="text-red-500 text-xs mt-1">{{ form.errors.city }}</div>
                 </div>
              </div>

              <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Jenis Keanggotaan <span class="text-red-500">*</span></label>
                <select id="type" v-model="form.membership_type" required class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border bg-white">
                  <option value="" disabled>-- Pilih Jenis --</option>
                  <option value="Profesional">Profesional</option>
                  <option value="Associate">Associate</option>
                  <option value="Afiliasi">Afiliasi</option>
                  <option value="Korporasi">Korporasi</option>
                  <option value="Kehormatan">Kehormatan</option>
                </select>
                <div v-if="form.errors.membership_type" class="text-red-500 text-xs mt-1">{{ form.errors.membership_type }}</div>
              </div>

              <div>
                 <label for="education" class="block text-sm font-medium text-gray-700">Riwayat Pendidikan Terakhir</label>
                 <input type="text" id="education" v-model="form.education" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Misal: S1 Desain Interior ITS" />
              </div>

              <div>
                 <label for="experience" class="block text-sm font-medium text-gray-700">Pengalaman Profesional</label>
                 <textarea id="experience" v-model="form.experience" rows="3" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Jelaskan secara singkat pengalaman Anda..."></textarea>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                   <label for="docs" class="block text-sm font-medium text-gray-700">Link Dokumen Pendukung</label>
                   <input type="url" id="docs" v-model="form.doc_link" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="https://drive.google.com/..." />
                   <p class="mt-1 text-xs text-gray-500">Ijazah / Sertifikat / Rekomendasi</p>
                 </div>
                 
                 <div>
                   <label for="portfolio" class="block text-sm font-medium text-gray-700">Link Portfolio</label>
                   <input type="url" id="portfolio" v-model="form.portfolio_link" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="https://behance.net/..." />
                 </div>
              </div>

              <div>
                 <label for="notes" class="block text-sm font-medium text-gray-700">Pesan Tambahan (Opsional)</label>
                 <textarea id="notes" v-model="form.extra_message" rows="2" class="mt-1 shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] block w-full sm:text-sm border-gray-300 rounded-md py-2 px-3 border" placeholder="Ada pesan tambahan?"></textarea>
              </div>

              <div class="pt-6 border-t border-gray-200">
                <Button type="submit" :disabled="form.processing" class="w-full text-base py-3">
                  <span v-if="form.processing">Memproses...</span>
                  <span v-else>Kirim Pendaftaran</span>
                </Button>
              </div>
           </form>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const form = useForm({
    name: '',
    institution: '',
    email: '',
    phone: '',
    city: '',
    membership_type: '',
    education: '',
    experience: '',
    doc_link: '',
    portfolio_link: '',
    extra_message: ''
});

const submit = () => {
    form.post(route('register.submit'), {
        preserveScroll: true
    });
};
</script>
