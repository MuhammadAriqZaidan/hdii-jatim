<template>
  <AppLayout>
    <!-- Header -->
    <div class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]" style="background-image: url('/images/headers/event.jpg');">
      <div class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Kalender Kegiatan</h1>
        <p class="text-xl text-white">Jadwal seminar, workshop, dan diskusi profesi HDII Jawa Timur</p>
      </div>
    </div>

    <div class="py-16 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mt-12 grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
          <Link v-for="(event, idx) in activities" :key="idx" :href="`/events/activities/${event.slug}`" class="block h-full cursor-pointer hover:-translate-y-1 transform transition duration-300">
            <Card class="flex flex-col h-full hover:shadow-xl transition border border-gray-100 group">
            <template #image>
               <img v-if="event.image" :src="event.image" :alt="event.title" class="h-40 w-full object-cover border-b border-gray-100 rounded-t-lg" />
               <div v-else class="bg-gray-200 h-40 w-full flex items-center justify-center border-b border-gray-100 text-gray-400 rounded-t-lg">
                 <CalendarDaysIcon class="w-16 h-16 opacity-30" />
               </div>
            </template>
            <div class="flex-grow p-2">
               <h3 class="text-lg font-bold text-gray-900 mb-3">{{ event.title }}</h3>
               
               <div class="space-y-2 mb-4">
                 <div class="flex items-center gap-2 text-xs text-gray-500 font-medium tracking-wide">
                   <CalendarIcon class="w-4 h-4 text-gray-400"/>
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
import { CalendarIcon, MapPinIcon, CalendarDaysIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

const activities = [
  {
    title: "Seminar Desain Interior 2026",
    slug: "seminar-desain-interior-2026",
    date: "15 Maret 2026",
    location: "Surabaya",
    desc: "Membahas tren desain berkelanjutan.",
    image: "/images/kegiatan/seminar.jpg"
  },
  {
    title: "Workshop Digital Rendering",
    slug: "workshop-digital-rendering",
    date: "10 April 2026",
    location: "Online",
    desc: "Pelajari teknik rendering 3D dengan software terkini.",
    image: "/images/kegiatan/workshop.jpg"
  },
  {
    title: "Diskusi Profesi: Etika Desainer",
    slug: "diskusi-profesi-etika-desainer",
    date: "5 Mei 2026",
    location: "Malang",
    desc: "Etika dan tanggung jawab profesi.",
    image: "/images/kegiatan/diskusi.jpg"
  }
];
</script>
