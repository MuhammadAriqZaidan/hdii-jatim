<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Dashboard Sponsor
          </h2>
          <p class="mt-2 text-sm text-gray-600">Kelola data mitra dan akses cepat sponsorship Anda di sini.</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link :href="route('sponsor.dashboard')" :class="[$page.url === '/sponsor/dashboard' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Data Perusahaan & Profil
            </Link>
            <Link :href="route('sponsor.packages')" :class="[$page.url === '/sponsor/packages' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Paket Sponsor
            </Link>
            <Link :href="route('sponsor.events')" :class="[$page.url === '/sponsor/events' || $page.url.startsWith('/sponsor/events/') ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
              Daftar Event
            </Link>
          </nav>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Main Profile Card -->
          <Card class="col-span-1 lg:col-span-2 p-6 shadow-sm border-t-4 border-[#2264EB]">
            <div class="flex items-center justify-between border-b pb-6 mb-6">
              <div class="flex items-center space-x-5">
                <div class="flex-shrink-0">
                  <div class="h-16 w-16 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-2xl font-bold uppercase">
                    {{ user.company_name ? user.company_name.substring(0, 2) : user.name.substring(0, 2) }}
                  </div>
                </div>
                <div>
                  <h3 class="text-2xl font-bold text-gray-900">{{ user.company_name || user.name }}</h3>
                  <p class="text-sm font-medium text-gray-500">{{ user.email }}</p>
                </div>
              </div>
            </div>

            <div>
              <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Nama Perusahaan / Institusi</dt>
                  <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.company_name || user.name }}</dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Email Utama (Kontak)</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ user.email }}</dd>
                </div>
                
                <div class="sm:col-span-2">
                  <dt class="text-sm font-medium text-gray-500">Pemberitahuan</dt>
                  <dd class="mt-1 text-sm text-gray-600">Saat ini akun sponsor dikelola secara manual. Untuk pembaruan data perusahaan yang lebih kompleks, silakan kontak Administrator HDII.</dd>
                </div>
              </dl>
            </div>
          </Card>

          <!-- Status Card -->
          <Card class="col-span-1 p-6 shadow-sm border-t-4 border-green-500 flex flex-col">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Status & Kemitraan</h3>
            
            <div class="bg-green-50 p-4 rounded-md border border-green-100 flex items-center mb-6">
              <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-green-800 font-semibold text-sm">Sponsor HDII - Aktif</span>
            </div>
            
            <div class="mt-auto pt-6 border-t border-gray-100">
                <h4 class="text-sm font-bold text-gray-700 mb-3">Aksi Cepat Menu Sponsor:</h4>
                <div class="space-y-3">
                    <Button @click="$inertia.visit(route('sponsor.packages'))" class="w-full justify-center bg-gray-600 hover:bg-gray-700 text-sm py-3">Lihat Paket Sponsorship</Button>
                    <Button @click="$inertia.visit(route('sponsor.events'))" class="w-full justify-center bg-[#2264EB] hover:bg-blue-700 text-sm py-3">Telusuri Daftar Event</Button>
                </div>
            </div>
          </Card>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    user: Object,
});
</script>
