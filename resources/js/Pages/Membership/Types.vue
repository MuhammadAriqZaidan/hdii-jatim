<template>
  <Head title="Jenis Keanggotaan" />
  <AppLayout>
    <!-- Header -->
    <div class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]" style="background-image: url('/images/headers/keanggotaan.jpg');">
      <div class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Jenis Keanggotaan</h1>
        <p class="text-xl text-white">Temukan kategori keanggotaan yang sesuai dengan kriteria profesional Anda</p>
      </div>
    </div>

    <div class="py-16 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mt-12 grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
          <Card v-for="(type, index) in membershipTypes" :key="index" class="flex flex-col h-full hover:border-[#2264EB] border-t-4 border-transparent transition">
            <div class="flex-grow">
               <div class="flex items-center gap-3 border-b border-gray-100 pb-4 mb-6">
                  <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-[#2264EB] font-bold">
                    0{{ index + 1 }}
                  </div>
                  <h3 class="text-xl font-extrabold text-gray-900">
                    {{ type.title }}
                  </h3>
               </div>
               
               <ul class="space-y-3 mb-6">
                 <li v-for="(criteria, idx) in type.criteria" :key="idx" class="flex items-start gap-2">
                    <span class="text-green-500 mt-1">✅</span>
                    <span class="text-gray-600 text-sm leading-relaxed">{{ criteria }}</span>
                 </li>
               </ul>
            </div>
            <div class="mt-auto pt-4 border-t border-gray-100">
               <Link :href="route('membership.register')">
                 <Button class="w-full text-center">Daftar Sekarang &rarr;</Button>
               </Link>
            </div>
          </Card>
        </div>

      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import SectionHeader from '@/Components/SectionHeader.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import { Head, Link } from '@inertiajs/vue3';

const membershipTypes = [
  {
    title: "Anggota Profesional",
    criteria: [
      "Pendidikan minimal S1 Desain Interior",
      "Pengalaman profesional minimal 5 tahun",
      "Memiliki sertifikasi kompetensi profesi",
      "Portofolio proyek desain interior",
      "Rekomendasi dari 2 anggota profesional HDII"
    ]
  },
  {
    title: "Anggota Associate",
    criteria: [
      "Pendidikan minimal D3/S1 Desain Interior",
      "Pengalaman profesional 1–5 tahun",
      "Portofolio proyek desain interior",
      "Surat keterangan bekerja di bidang desain interior"
    ]
  },
  {
    title: "Anggota Afiliasi",
    criteria: [
      "Bergerak di bidang yang berhubungan dengan desain interior",
      "Memiliki pengalaman di industri terkait",
      "Rekomendasi dari anggota HDII",
      "Berkomitmen mendukung visi misi organisasi"
    ]
  },
  {
    title: "Anggota Korporasi",
    criteria: [
      "Badan usaha yang bergerak di bidang desain interior",
      "Memiliki tenaga desainer interior minimal 2 orang"
    ]
  },
  {
    title: "Anggota Kehormatan",
    criteria: [
      "Kontribusi signifikan terhadap industri desain interior",
      "Diusulkan oleh pengurus HDII",
      "Disetujui melalui rapat pengurus",
      "Tidak memerlukan proses pendaftaran formal"
    ]
  }
];
</script>
