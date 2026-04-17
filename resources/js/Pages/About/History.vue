<template>
  <Head title="Sejarah" />
  <AppLayout>
        <!-- Header -->
        <div
            class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]"
            style="background-image: url('/images/headers/tentang.jpg');">
            <div
                class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"
            ></div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    Sejarah HDII
                </h1>
                <p class="text-xl text-white">
                    Visi, Misi, dan Perjalanan Himpunan Desainer Interior
                    Indonesia Jawa Timur
                </p>
            </div>
        </div>

        <!-- Visi Misi -->
        <div class="py-20 bg-white">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8"
            >
                <div class="bg-[#2264EB] p-10 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <h2 class="text-3xl font-extrabold text-white mb-6">
                        Visi Kami
                    </h2>
                    <p
                        class="text-xl text-blue-50 leading-relaxed italic border-l-4 border-blue-400 pl-6 font-medium"
                    >
                        "Menjadi organisasi profesi desain interior yang
                        terkemuka, inovatif, dan berperan aktif dalam memajukan
                        industri desain interior di Jawa Timur dan Indonesia."
                    </p>
                </div>
                <div
                    class="bg-white border-2 border-[#2264EB] p-10 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300"
                >
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-6">
                        Misi Kami
                    </h2>
                    <ul class="space-y-4">
                        <li
                            v-for="(misi, idx) in misiList"
                            :key="idx"
                            class="flex gap-4 items-start"
                        >
                            <div
                                class="mt-1 flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[#2264EB] font-bold text-sm"
                            >
                                {{ idx + 1 }}
                            </div>
                            <span
                                class="text-gray-700 text-lg leading-relaxed"
                                >{{ misi }}</span
                            >
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="py-20 bg-gray-50 border-t border-gray-100">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <SectionHeader
                    title="Timeline Sejarah"
                    subtitle="Perjalanan penting organisasi dari masa ke masa"
                />

                <div
                    class="mt-12 relative border-l-2 border-[#2264EB] ml-6 md:ml-12 space-y-12"
                >
                    <div
                        v-for="item in timeline"
                        :key="item.year"
                        class="relative pl-16 md:pl-20 mt-4 md:mt-0"
                    >
                        <!-- Dot with Year inside -->
                        <div
                            class="absolute w-20 h-20 bg-[#2264EB] rounded-full -left-[41px] md:-left-[41px] top-0 md:-top-2 border-4 border-white shadow-lg flex items-center justify-center z-10"
                        >
                            <span
                                class="text-base md:text-xl font-bold text-white tracking-wider"
                                >{{ item.year }}</span
                            >
                        </div>

                        <div
                            class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition"
                        >
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                {{ item.title }}
                            </h3>
                            <p class="text-gray-600">{{ item.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup> 
import { Head } from '@inertiajs/vue3';
import AppLayout from "@/Layouts/AppLayout.vue";
import SectionHeader from "@/Components/SectionHeader.vue";

const misiList = [
    "Meningkatkan kompetensi dan profesionalisme anggota",
    "Menyelenggarakan kegiatan edukasi dan sertifikasi",
    "Membangun jejaring kerja sama antar-profesional",
    "Mengadopsi keperluan profesi desainer interior",
    "Mendorong inovasi dan keberlanjutan dalam desain",
];

const timeline = [
    {
        year: "2008",
        title: "Pendirian HDII Jatim",
        desc: "Himpunan Desainer Interior Indonesia cabang Jawa Timur resmi didirikan di Surabaya.",
    },
    {
        year: "2010",
        title: "Program Sertifikasi Pertama",
        desc: "Meluncurkan program sertifikasi profesi desainer interior bekerja sama dengan institusi pendidikan.",
    },
    {
        year: "2013",
        title: "Kompetisi Interior Design Award",
        desc: "Menyelenggarakan kompetisi desain interior tingkat regional pertama di Jawa Timur.",
    },
    {
        year: "2016",
        title: "Kerjasama Internasional",
        desc: "Membangun kemitraan dengan asosiasi desain interior internasional untuk pertukaran pengetahuan.",
    },
    {
        year: "2019",
        title: "100 Anggota Aktif",
        desc: "Mencapai milestone 100 anggota aktif dari berbagai kota di Jawa Timur.",
    },
    {
        year: "2022",
        title: "Transformasi Digital",
        desc: "Meluncurkan platform digital untuk memperluas jangkauan dan meningkatkan layanan anggota.",
    },
];
</script>
