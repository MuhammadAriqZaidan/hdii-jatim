<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import GuestNavTabs from '@/Components/Guest/GuestNavTabs.vue';

const props = defineProps({
    events: Array,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const daysLeft = computed(() => {
    const createdAt = new Date(user.value.created_at);
    const expiresAt = new Date(createdAt.getTime() + (50 * 24 * 60 * 60 * 1000));
    const now = new Date();
    const diff = expiresAt - now;
    return Math.max(0, Math.ceil(diff / (24 * 60 * 60 * 1000)));
});
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Profil Guest - HDII JATIM" />

        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Selamat datang, {{ user.name.split(' ')[0] }}!
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">Kelola data diri Anda dan telusuri event terbaru di sini.</p>
                </div>

                <!-- Navigation Tabs -->
                <GuestNavTabs />

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                    <!-- Profile Info -->
                    <div class="lg:col-span-2 space-y-6">
                        <Card class="p-6 border-t-4 border-[#2264EB] shadow-sm">
                            <div class="flex items-center space-x-5 border-b pb-6 mb-6">
                                <div class="flex-shrink-0">
                                    <div class="h-16 w-16 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-2xl font-bold uppercase">
                                        {{ user.name.substring(0, 2) }}
                                    </div>
                                </div>
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900">{{ user.name }}</h1>
                                    <p class="text-sm font-medium text-gray-500">Tamu Umum</p>
                                </div>
                            </div>

                            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.name }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Email (Permanen)</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.email }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Institusi</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.institution || '-' }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Nomor HP</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.phone || '-' }}</dd>
                                </div>
                            </dl>
                        </Card>

                        <!-- Educational Banner -->
                        <div class="bg-gradient-to-r from-[#2264EB] to-blue-700 rounded-2xl p-8 text-white relative overflow-hidden shadow-xl">
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
                            <div class="relative z-10">
                                <h3 class="text-2xl font-black mb-3 italic tracking-tight">Ingin Menjadi Anggota Tetap?</h3>
                                <p class="text-blue-50 text-sm leading-relaxed max-w-md font-medium opacity-90">
                                    Dapatkan akses penuh ke sistem sertifikasi SKA, nomor anggota resmi, dan diskon eksklusif untuk setiap event HDII Jawa Timur.
                                </p>
                                <div class="mt-6">
                                    <Link :href="route('membership.types')" class="inline-block px-6 py-2.5 bg-white text-[#2264EB] text-sm font-black rounded-xl hover:bg-blue-50 transition-colors shadow-lg">
                                        Pelajari Keanggotaan
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Notice Card -->
                        <Card class="p-6 border-t-4 border-amber-400 shadow-sm">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Status Akun
                            </h3>
                            <div class="space-y-4">
                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                    <p class="text-sm font-semibold text-amber-900 leading-snug">Akun Sementara</p>
                                    <p class="mt-1.5 text-xs text-amber-800">
                                        Data Anda akan dibersihkan dalam <span class="font-bold underlineDecoration-2">{{ daysLeft }} hari</span>.
                                    </p>
                                </div>
                                <p class="text-[11px] text-gray-500 italic font-medium leading-relaxed">
                                    Batas maksimal simpan data adalah 50 hari sejak pendaftaran.
                                </p>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
