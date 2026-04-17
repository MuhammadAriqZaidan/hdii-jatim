<template>
  <Head :title="event ? event.title : 'Detail Kompetisi'" />
  <AppLayout>
    <!-- Navbar Background Block -->
    <div class="bg-[#2264EB] h-24 md:h-32 w-full border-b-[8px] border-blue-700"></div>
    
    <div v-if="event" class="pt-8 md:pt-12 pb-16 bg-white min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-8">
          <Link href="/events/competitions" class="inline-flex items-center justify-center px-6 py-3 border-2 border-[#2264EB] bg-[#2264EB] text-white font-bold rounded-lg hover:bg-transparent hover:text-[#2264EB] transition-all duration-300 gap-2 group">
             <span class="transform group-hover:-translate-x-1 transition">&larr;</span> Kembali ke Kalender Kompetisi
          </Link>
        </div>
        
        <!-- Header & Image -->
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">{{ event.title }}</h1>
        
        <div class="flex flex-wrap items-center gap-6 text-gray-600 mb-8 border-b border-gray-100 pb-6">
          <div class="flex items-center gap-2">
            <span class="font-bold text-gray-800">📅 Tanggal:</span>
            <span>{{ event.date }}</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="font-bold text-gray-800">📍 Tempat:</span>
            <span>{{ event.location }}</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">🏆 Kompetisi</span>
          </div>
        </div>

        <div class="rounded-xl overflow-hidden mb-12 shadow-lg border border-gray-100 bg-gray-50 aspect-video flex items-center justify-center">
          <img v-if="event.image_url" :src="event.image_url" :alt="event.title" class="w-full h-full object-cover" />
          <div v-else class="text-gray-400 font-medium">Gambar Tidak Tersedia</div>
        </div>
        
        <!-- Content -->
        <article class="prose prose-lg px-2 max-w-none text-gray-700 leading-relaxed space-y-6">
          <p class="text-xl font-medium text-gray-800">{{ event.description }}</p>
        </article>
      </div>
    </div>
    <div v-else class="pt-40 pb-20 text-center min-h-screen bg-gray-50 flex flex-col justify-center items-center">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Event tidak ditemukan.</h2>
      <Link href="/events/competitions" class="text-white bg-[#2264EB] px-6 py-3 rounded-md hover:bg-blue-800 transition">
        Kembali ke Kalender
      </Link>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
  event: {
    type: Object,
    required: true,
  }
});
</script>
