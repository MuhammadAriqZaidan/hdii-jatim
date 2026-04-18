<template>
  <AuthenticatedLayout>
    <Head title="Dashboard Sponsor" />
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Dashboard Sponsor
          </h2>
          <p class="mt-2 text-sm text-gray-600">Kelola data mitra dan akses cepat sponsorship Anda di sini.</p>
        </div>
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <ProfileEditor class="col-span-1 lg:col-span-2" :user="user" updateRouteName="sponsor.profile.update">
            <template #footer="{ isEditing }">
                <div v-if="!isEditing" class="sm:col-span-2 border-t border-gray-100 pt-6">
                  <dt class="text-sm font-medium text-gray-500 mb-2">Pemberitahuan</dt>
                  <dd class="mt-1 text-sm text-gray-600 italic bg-blue-50 p-4 rounded-lg border border-blue-100">Saat ini akun sponsor dikelola secara manual. Untuk pembaruan data perusahaan yang lebih kompleks, silakan kontak Administrator HDII.</dd>
                </div>
            </template>
          </ProfileEditor>

          <!-- Status Card -->
          <Card class="col-span-1 p-6 shadow-sm flex flex-col" :class="[user.sponsor_package && user.sponsor_active_until && new Date(user.sponsor_active_until) > new Date() ? 'border-t-4 border-green-500' : 'border-t-4 border-gray-300']">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Status & Kemitraan</h3>
            
            <div v-if="user.sponsor_package && user.sponsor_active_until && new Date(user.sponsor_active_until) > new Date()" class="bg-green-50 p-4 rounded-md border border-green-100 flex flex-col mb-6">
              <div class="flex items-center mb-3 text-green-800 font-semibold text-sm">
                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Sponsor HDII - Aktif
              </div>
              <div class="mt-2 flex justify-between items-center p-2 rounded border transition-colors duration-300" :class="tierClasses.container">
                 <span class="text-xs opacity-70" :class="tierClasses.text">Tier Paket</span>
                 <span class="text-sm font-extrabold uppercase" :class="tierClasses.text">{{ user.sponsor_package }}</span>
              </div>
              <div class="mt-3 text-xs text-green-700 font-medium opacity-80">
                Berlaku hingga: {{ new Date(user.sponsor_active_until).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) }}
              </div>
              
              <div v-if="user.sponsor_logo_url" class="mt-4 pt-4 border-t border-green-200">
                <p class="text-xs text-gray-500 mb-2">Logo Promosi</p>
                <img :src="user.sponsor_logo_url" class="h-12 object-contain" alt="Sponsor Logo"/>
              </div>
            </div>
            
            <div v-else class="bg-gray-50 p-4 rounded-md border border-gray-200 flex flex-col items-center justify-center text-center mb-6 py-8">
               <svg class="h-10 w-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
               <span class="text-gray-500 font-medium text-sm">Belum ada paket aktif</span>
               <p class="text-xs text-gray-400 mt-1">Pilih paket sponsorship untuk mendapatkan keuntungan eksklusif.</p>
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
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import ProfileEditor from '@/Components/ProfileEditor.vue';

const props = defineProps({
    user: Object,
});



const tierClasses = computed(() => {
    const tier = props.user.sponsor_package;
    if (tier === 'gold') {
        return {
            container: 'bg-yellow-50 border-yellow-200',
            text: 'text-yellow-800'
        };
    } else if (tier === 'silver') {
        return {
            container: 'bg-slate-50 border-slate-200',
            text: 'text-slate-800'
        };
    } else if (tier === 'platinum') {
        return {
            container: 'bg-blue-50 border-blue-200',
            text: 'text-blue-800'
        };
    }
    return {
        container: 'bg-white border-gray-200',
        text: 'text-gray-700'
    };
});


</script>
