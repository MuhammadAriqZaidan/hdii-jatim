<template>
  <AuthenticatedLayout>
    <Head title="Paket Sponsor" />
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Paket Sponsorship HDII Jawa Timur</h1>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">Tingkatkan visibilitas merek Anda dengan menjadi partner strategis dalam kegiatan pengembangan profesi dan kompetisi HDII Jawa Timur.</p>
        </div>

        <!-- Navigation Tabs -->
        <SponsorNavTabs />

        <!-- Error Flash Messages -->
        <div v-if="$page.props.flash && $page.props.flash.error" class="mb-6 p-4 rounded-md bg-red-50 border border-red-200 text-center">
            <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Silver Package -->
          <Card class="flex flex-col border-t-8 border-gray-400 p-8 transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl" :class="{'opacity-75': isPackageActive && currentTier !== 'silver'}">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">SILVER</h2>
            <p class="text-center text-gray-500 mb-6 font-medium">Cocok untuk exposure event spesifik</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 5.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran kecil di material event (Banner & Backdrop)</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sebut nama sponsor (Mention) saat event berlangsung</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Akses pembagian brosur di meja registrasi (1 event)</span>
              </li>
            </ul>
            
            <div class="mt-auto">
                <Button v-if="canSelectSilver" @click="$inertia.visit(route('sponsor.packages.payment', { tier: 'silver' }))" class="w-full justify-center py-3 bg-gray-600 hover:bg-gray-700">Pilih Paket Silver</Button>
                <div v-else-if="isPackageActive && currentTier === 'silver'" class="w-full text-center py-3 bg-green-100 text-green-800 rounded-md font-bold border border-green-200">
                    Paket Aktif Anda
                </div>
                <div v-else-if="isPackageActive" class="w-full text-center py-3 bg-gray-100 text-gray-400 rounded-md font-medium border border-gray-200">
                    Tidak Tersedia
                </div>
            </div>
          </Card>

          <!-- Gold Package -->
          <Card class="flex flex-col border-t-8 border-yellow-400 p-8 relative transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl shadow-xl shadow-yellow-100 ring-2 ring-yellow-400" :class="{'opacity-75': isPackageActive && currentTier === 'gold'}">
            <div class="absolute top-5 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
              <span class="bg-yellow-400 text-yellow-900 text-xs font-bold uppercase py-1 px-3 rounded-full tracking-wide">Paling Populer</span>
            </div>
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2 mt-2">GOLD</h2>
            <p class="text-center text-gray-500 mb-6 font-medium">Partnership eksklusif untuk brand awareness maksimal</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 15.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran sedang di SELURUH material promosi (Offline & Online)</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sesi presentasi produk selama 10 menit di 2 event utama</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Free 1 slot booth pameran kecil</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Pemasangan umbul-umbul/banner di lokasi event</span>
              </li>
            </ul>

            <div class="mt-auto">
                <Button v-if="canSelectGold" @click="$inertia.visit(route('sponsor.packages.payment', { tier: 'gold' }))" class="w-full justify-center py-3 bg-yellow-500 hover:bg-yellow-600 text-gray-900 shadow-md">Pilih Paket Gold</Button>
                <div v-else-if="isPackageActive && currentTier === 'gold'" class="w-full text-center py-3 bg-green-100 text-green-800 rounded-md font-bold border border-green-200">
                    Paket Aktif Anda
                </div>
                <div v-else-if="isPackageActive && currentTier === 'platinum'" class="w-full text-center py-3 bg-gray-100 text-gray-400 rounded-md font-medium border border-gray-200">
                    Tidak Tersedia
                </div>
            </div>
          </Card>

          <!-- Platinum Package -->
          <Card class="flex flex-col border-t-8 border-[#2264EB] p-8 transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl" :class="{'opacity-75': isPackageActive && currentTier === 'platinum'}">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">PLATINUM</h2>
            <p class="text-center text-gray-500 mb-6 font-medium">Kolaborasi utama tahunan bersama HDII Jatim</p>
            <div class="text-center mb-8">
              <span class="text-4xl font-extrabold text-gray-900">Rp 35.000.000</span>
            </div>
            <ul class="space-y-4 mb-8 flex-grow">
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Logo ukuran paling besar berdampingan dengan logo HDII ("Sponsored by")</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Sesi presentasi eksklusif selama 30 menit & Workshop khusus produk</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Free 1 slot booth VIP di seluruh pameran tahun berjalan</span>
              </li>
              <li class="flex items-start text-sm">
                <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>Penempatan materi iklan di website utama HDII Jatim selama 1 tahun</span>
              </li>
            </ul>

            <div class="mt-auto">
                <Button v-if="canSelectPlatinum" @click="$inertia.visit(route('sponsor.packages.payment', { tier: 'platinum' }))" class="w-full justify-center py-3 bg-[#2264EB] hover:bg-blue-700">Pilih Paket Platinum</Button>
                <div v-else-if="isPackageActive && currentTier === 'platinum'" class="w-full text-center py-3 bg-green-100 text-green-800 rounded-md font-bold border border-green-200">
                    Paket Aktif Anda
                </div>
            </div>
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
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SponsorNavTabs from '@/Components/Sponsor/SponsorNavTabs.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const page = usePage();
const user = page.props.auth.user;

const currentTier = computed(() => user.sponsor_package);
const isPackageActive = computed(() => {
    return currentTier.value && user.sponsor_active_until && new Date(user.sponsor_active_until) > new Date();
});

const canSelectSilver = computed(() => {
    if (!isPackageActive.value) return true;
    return false;
});

const canSelectGold = computed(() => {
    if (!isPackageActive.value) return true;
    return currentTier.value === 'silver';
});

const canSelectPlatinum = computed(() => {
    if (!isPackageActive.value) return true;
    return currentTier.value === 'silver' || currentTier.value === 'gold';
});

const isMaxTier = computed(() => {
    return isPackageActive.value && currentTier.value === 'platinum';
});
</script>
