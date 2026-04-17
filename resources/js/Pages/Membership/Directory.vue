<template>
  <Head title="Direktori Anggota" />
  <AppLayout>
    <!-- Header -->
    <div class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]" style="background-image: url('/images/headers/keanggotaan.jpg');">
      <div class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Direktori Anggota</h1>
        <p class="text-xl text-white">Daftar profesional desainer interior anggota HDII Jawa Timur</p>
      </div>
    </div>

    <div class="py-16 bg-white min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="(member, idx) in members" :key="idx" class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 h-full flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-20 h-20 rounded-full bg-blue-50 border-2 border-white shadow-sm flex items-center justify-center text-[#2264EB] mb-4 shrink-0">
               <UserIcon class="w-10 h-10" />
            </div>
            
            <h3 class="text-lg font-bold text-gray-900 leading-tight mb-2">{{ member.name }}</h3>
            
            <div class="w-full pt-4 mt-auto border-t border-gray-100 flex flex-col gap-1">
               <span class="text-xs font-bold text-[#2264EB] uppercase tracking-wider">{{ member.type }}</span>
               <span class="text-sm text-gray-500">{{ member.company }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup> 
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import SectionHeader from '@/Components/SectionHeader.vue';
import Card from '@/Components/Card.vue';
import { UserIcon } from '@heroicons/vue/24/solid';

const members = [
  { name: "Anggri Indraprasti Ssn., Mdes. (ITS)", type: "Profesional", company: "Studio Desain X" },
  { name: "Ir. Susy budhi astuti (ITS)", type: "Profesional", company: "ArchiJatim Partners" },
  { name: "Hendy mulyono", type: "Associate", company: "Freelance" },
  { name: "Tri Novyanto P. Utomo", type: "Profesional", company: "Utomo Interiors" },
  { name: "Ir. R. Adi Wardoyo, M.MT. (ITS)", type: "Kehormatan", company: "IndoDesign Corp" },
  { name: "Purnama Esa Dora Tedjokoesoemo", type: "Associate", company: "Freelance" },
  { name: "Rahmat Charis Wijayanto, S.T.", type: "Associate", company: "Creative Space Studio" },
  { name: "Anggra Ayu Ruictra, S.T. (ITS)", type: "Profesional", company: "Ruictra Architecture" },
  { name: "Rani Prihatmanti", type: "Associate", company: "Freelance" },
  { name: "Andrean Hadhianto Kwee, S.T.", type: "Profesional", company: "Kwee Design Studio" },
  { name: "Hanny Tandjaja", type: "Afiliasi", company: "Material Solutions" },
  { name: "Mariana Wibowo, S.Sn, M.MT.", type: "Profesional", company: "Wibowo Interiors" }
];
</script>
