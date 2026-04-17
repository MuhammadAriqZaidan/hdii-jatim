<template>
  <Head title="Struktur Organisasi" />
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
                    Struktur Organisasi
                </h1>
                <p class="text-xl text-white">
                    Susunan Kepengurusan HDII Jawa Timur Periode 2023–2027
                </p>
            </div>
        </div>

        <!-- Bagan Struktur -->
        <div class="py-20 bg-gray-50 min-h-screen">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
                >
                    <div
                        v-for="(person, idx) in structure"
                        :key="idx"
                        class="text-center p-8 bg-white rounded-lg shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:shadow-md transition"
                    >
                        <div
                            class="w-20 h-20 rounded-full bg-blue-50 border-2 border-white shadow-sm flex items-center justify-center text-[#2264EB] mb-4"
                        >
                            <UserIcon class="w-10 h-10" />
                        </div>
                        <h3
                            class="text-xs font-bold tracking-widest text-[#2264EB] uppercase mb-2"
                        >
                            {{ person.role }}
                        </h3>
                        <p class="text-lg font-bold text-gray-900">
                            {{ person.name }}
                        </p>
                    </div>
                </div>

                <div class="mt-24">
                    <SectionHeader
                        title="Album Foto Pengurus"
                        subtitle="Koleksi potret kegiatan dan profil resmi kepengurusan"
                    />
                    <div
                        class="mt-12 grid grid-cols-2 lg:grid-cols-3 gap-6 relative"
                    >
                        <div
                            v-for="(photo, i) in photos"
                            :key="i"
                            @click="selectedPhoto = photo"
                            class="relative cursor-pointer aspect-square rounded-lg flex flex-col items-center justify-center text-gray-500 border border-gray-200 shadow-md hover:shadow-2xl hover:-translate-y-2 hover:z-10 transition-all duration-300 overflow-hidden bg-white group"
                        >
                            <img
                                :src="photo.src"
                                :alt="photo.title"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                            <div class="absolute inset-0 flex items-end">
                                <div
                                    class="w-full bg-white bg-opacity-90 py-3 px-4 border-t border-gray-200 shadow-inner"
                                >
                                    <span
                                        class="text-sm font-bold text-gray-800 block text-center"
                                        >{{ photo.title }}</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal Popup -->
        <div
            v-if="selectedPhoto"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black bg-opacity-80 backdrop-blur-sm transition-opacity"
            @click="selectedPhoto = null"
        >
            <button
                @click="selectedPhoto = null"
                class="absolute top-6 right-6 text-white hover:text-gray-300 transition-colors bg-black/40 hover:bg-black/60 rounded-full p-2 z-[110]"
            >
                <svg
                    class="w-8 h-8"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    ></path>
                </svg>
            </button>
            <div
                class="relative max-w-5xl w-full max-h-[90vh] flex justify-center"
                @click.stop
            >
                <img
                    :src="selectedPhoto.src"
                    :alt="selectedPhoto.title"
                    class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl"
                />
            </div>
        </div>
    </AppLayout>
</template>

<script setup> 
import { Head } from '@inertiajs/vue3';
import { ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import SectionHeader from "@/Components/SectionHeader.vue";
import Card from "@/Components/Card.vue";
import { UserIcon, CameraIcon } from "@heroicons/vue/24/outline";

const selectedPhoto = ref(null);

const structure = [
    { role: "Ketua", name: "Ir. Ahmad Fauzi, IAI" },
    { role: "Wakil Ketua", name: "Dra. Siti Rahayu, IIDII" },
    { role: "Sekretaris Jenderal", name: "Andi Wijaya, S.Ds" },
    { role: "Bendahara", name: "Retno Kusuma, M.Ds" },
    { role: "Divisi Pendidikan", name: "Dr. Bambang Purnomo" },
    { role: "Divisi Hubungan Industri", name: "Maya Santoso, IIDII" },
];

const photos = [
    { src: "/images/pengurus/1.jpg", title: "Ketua HDII Jatim" },
    { src: "/images/pengurus/2.jpg", title: "Wakil Ketua" },
    { src: "/images/pengurus/3.jpg", title: "Sekretaris Jenderal" },
    { src: "/images/pengurus/4.jpg", title: "Bendahara" },
    { src: "/images/pengurus/5.jpg", title: "Divisi Pendidikan" },
    { src: "/images/pengurus/6.jpg", title: "Divisi Hubungan Industri" },
];
</script>
