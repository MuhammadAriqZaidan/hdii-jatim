<template>
  <AuthenticatedLayout>
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Paket Sponsorship HDII Jawa Timur</h1>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">Tingkatkan visibilitas merek Anda dengan menjadi partner strategis dalam kegiatan pengembangan profesi dan kompetisi HDII Jawa Timur.</p>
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Silver Package -->
          <Card class="flex flex-col border-t-8 border-gray-400 p-8 transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">SILVER</h2>
            <p class="text-center text-gray-500 mb-6">Cocok untuk exposure event spesifik</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 5.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran kecil di material event (Banner & Backdrop)</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sebut nama sponsor (Mention) saat event berlangsung</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Akses pembagian brosur di meja registrasi (1 event)</span>
              </li>
            </ul>
            <Button class="w-full justify-center py-3 bg-gray-600 hover:bg-gray-700">Pilih Paket Silver</Button>
          </Card>

          <!-- Gold Package -->
          <Card class="flex flex-col border-t-8 border-yellow-400 p-8 relative transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl shadow-xl shadow-yellow-100 ring-2 ring-yellow-400">
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
              <span class="bg-yellow-400 text-yellow-900 text-xs font-bold uppercase py-1 px-3 rounded-full tracking-wide">Paling Populer</span>
            </div>
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2 mt-2">GOLD</h2>
            <p class="text-center text-gray-500 mb-6">Partnership eksklusif untuk brand awareness maksimal</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 15.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran sedang di SELURUH material promosi (Offline & Online)</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sesi presentasi produk selama 10 menit di 2 event utama</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Free 1 slot booth pameran kecil</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Pemasangan umbul-umbul/banner di lokasi event</span>
              </li>
            </ul>
            <Button class="w-full justify-center py-3 bg-yellow-500 hover:bg-yellow-600 text-gray-900 shadow-md">Pilih Paket Gold</Button>
          </Card>

          <!-- Platinum Package -->
          <Card class="flex flex-col border-t-8 border-[#2264EB] p-8 transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">PLATINUM</h2>
            <p class="text-center text-gray-500 mb-6">Kolaborasi utama tahunan bersama HDII Jatim</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 35.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran paling besar berdampingan dengan logo HDII ("Sponsored by")</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sesi presentasi eksklusif selama 30 menit & Workshop khusus produk</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Free 1 slot booth VIP di seluruh pameran tahun berjalan</span>
              </li>
              <li class="flex items-start">
                <svg class="h-6 w-6 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Penempatan materi iklan di website utama HDII Jatim selama 1 tahun</span>
              </li>
            </ul>
            <Button class="w-full justify-center py-3 bg-[#2264EB] hover:bg-blue-700">Pilih Paket Platinum</Button>
          </Card>
        </div>

        <div class="mt-12 text-center text-sm text-gray-500 px-4">
          *Pembayaran untuk paket sponsorship ini merupakan simulasi data statis (dummy) <br/> dan belum terhubung dengan gateway pembayaran dinamis untuk contoh ini.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
</script>
