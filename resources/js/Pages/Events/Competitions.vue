<template>
  <AppLayout>
    <!-- Header -->
    <div class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]" style="background-image: url('/images/headers/event.jpg');">
      <div class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Kalender Kompetisi</h1>
        <p class="text-xl text-white">Tunjukkan karya terbaik Anda di ajang kompetisi desain HDII Jawa Timur</p>
      </div>
    </div>

    <div class="py-16 bg-white min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mt-12 grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
          <Link v-for="(event, idx) in competitions" :key="idx" :href="`/events/competitions/${event.slug}`" class="block h-full cursor-pointer hover:-translate-y-1 transform transition duration-300">
            <Card class="flex flex-col h-full hover:shadow-xl transition border border-gray-100 group">
            <template #image>
               <img v-if="event.image" :src="event.image" :alt="event.title" class="h-40 w-full object-cover border-b border-gray-100 rounded-t-lg" />
               <div v-else class="bg-gray-200 h-40 w-full flex items-center justify-center border-b border-gray-100 text-gray-400 rounded-t-lg">
                 <TrophyIcon class="w-16 h-16 opacity-30" />
               </div>
            </template>
            <div class="flex-grow p-2">
               <h3 class="text-lg font-bold text-gray-900 mb-3">{{ event.title }}</h3>
               
               <div class="space-y-2 mb-4">
                 <div class="flex items-center gap-2 text-xs text-gray-500 font-medium tracking-wide">
                   <ClockIcon class="w-4 h-4 text-gray-400"/>
                   <span>{{ event.date }}</span>
                 </div>
                 <div class="flex items-center gap-2 text-sm text-gray-700">
                   <MapPinIcon class="w-4 h-4 text-gray-400"/>
                   <span>{{ event.location }}</span>
                 </div>
               </div>
               
               <p class="text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">
                 {{ event.desc }}
               </p>
            </div>
            </Card>
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import SectionHeader from '@/Components/SectionHeader.vue';
import Card from '@/Components/Card.vue';
import { ClockIcon, MapPinIcon, TrophyIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

const competitions = [
  {
    title: "HDII Design Award 2026",
    slug: "hdii-design-award-2026",
    date: "1-30 Juni 2026",
    location: "Online",
    desc: "Kompetisi desain interior tingkat nasional.",
    image: "/images/kompetisi/hdii_award.jpg"
  },
  {
    title: "Lomba Desain Interior Muda",
    slug: "lomba-desain-interior-muda",
    date: "15 Juli 2026",
    location: "Surabaya",
    desc: "Kategori desain hunian minimalis.",
    image: "/images/kompetisi/lomba_muda.jpg"
  },
  {
    title: "Inovasi Desain Ramah Lingkungan",
    slug: "inovasi-desain-ramah-lingkungan",
    date: "20 Agustus 2026",
    location: "Virtual",
    desc: "Desain dengan material daur ulang.",
    image: "/images/kompetisi/inovasi_lingkungan.jpg"
  }
];
</script>
