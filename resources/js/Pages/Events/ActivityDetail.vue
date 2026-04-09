<template>
  <AppLayout>
    <!-- Navbar Background Block -->
    <div class="bg-[#2264EB] h-24 md:h-32 w-full border-b-[8px] border-blue-700"></div>
    
    <div v-if="event" class="pt-8 md:pt-12 pb-16 bg-white min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-8">
          <Link href="/events/activities" class="inline-flex items-center justify-center px-6 py-3 border-2 border-[#2264EB] bg-[#2264EB] text-white font-bold rounded-lg hover:bg-transparent hover:text-[#2264EB] transition-all duration-300 gap-2 group">
             <span class="transform group-hover:-translate-x-1 transition">&larr;</span> Kembali ke Kalender Kegiatan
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
            <span class="bg-blue-100 text-[#2264EB] px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">🏷️ Kegiatan</span>
          </div>
        </div>

        <div class="rounded-xl overflow-hidden mb-12 shadow-lg border border-gray-100 bg-gray-50 aspect-video flex items-center justify-center">
          <img :src="event.image" :alt="event.title" class="w-full h-full object-cover" />
        </div>
        
        <!-- Content -->
        <article class="prose prose-lg px-2 max-w-none text-gray-700 leading-relaxed space-y-6">
          <p class="text-xl font-medium text-gray-800">{{ event.longDesc }}</p>
          <p>Acara ini merupakan salah satu program strategis organisasi yang bertujuan untuk meningkatkan kapasitas profesional serta menjalin sinergi antar sesama praktisi desain interior. Para peserta diharapkan dapat membangun jejaring yang kuat, saling bertukar pengalaman profesional, dan menyerap tren-tren terbaru di industri ini.</p>
          <p>Bagi Anda yang berhalangan hadir secara tatap muka, beberapa kegiatan akan disiarkan secara langsung dan materi terkait akan didistribusikan melalui platform resmi HDII Jawa Timur. Jangan lewatkan kesempatan emas ini dan segera konfirmasikan kehadiran Anda!</p>
        </article>
      </div>
    </div>
    <div v-else class="pt-40 pb-20 text-center min-h-screen bg-gray-50 flex flex-col justify-center items-center">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Event tidak ditemukan.</h2>
      <Link href="/events/activities" class="text-white bg-[#2264EB] px-6 py-3 rounded-md hover:bg-blue-800 transition">
        Kembali ke Kalender
      </Link>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  slug: String
});

const activities = [
  {
    title: "Seminar Desain Interior 2026",
    slug: "seminar-desain-interior-2026",
    date: "15 Maret 2026",
    location: "Surabaya",
    image: "/images/kegiatan/seminar.jpg",
    longDesc: "Seminar tahunan yang menghadirkan praktisi terkemuka membahas tren desain berkelanjutan, material ramah lingkungan, dan digitalisasi dalam desain interior. Acara ini terbuka untuk umum dan anggota HDII."
  },
  {
    title: "Workshop Digital Rendering",
    slug: "workshop-digital-rendering",
    date: "10 April 2026",
    location: "Online",
    image: "/images/kegiatan/workshop.jpg",
    longDesc: "Pelajari teknik rendering 3D menggunakan software SketchUp, V-Ray, dan Enscape. Workshop interaktif dengan studi kasus proyek nyata."
  },
  {
    title: "Diskusi Profesi: Etika Desainer",
    slug: "diskusi-profesi-etika-desainer",
    date: "5 Mei 2026",
    location: "Malang",
    image: "/images/kegiatan/diskusi.jpg",
    longDesc: "Forum diskusi mengenai kode etik profesi, tanggung jawab sosial desainer interior, serta penyelesaian sengketa klien-kontraktor."
  }
];

const event = computed(() => activities.find(a => a.slug === props.slug));
</script>
