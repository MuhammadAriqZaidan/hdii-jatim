<template>
  <AuthenticatedLayout>
    <Head title="Dashboard Admin" />
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 font-sans">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Selamat datang, Admin!
          </h2>
          <p class="mt-2 text-sm text-gray-600">Panel kendali utama HDII Jatim. Kelola data pendaftar dan pantau status keanggotaan.</p>
        </div>
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Profile Card -->
          <ProfileEditor class="col-span-1 lg:col-span-2" :user="user" updateRouteName="admin.profile.update">
            <template #footer="{ isEditing }">
                <div v-if="!isEditing" class="sm:col-span-2 border-t border-gray-100 pt-6">
                  <dt class="text-sm font-medium text-gray-500 mb-2">Pesan Sistem</dt>
                  <dd class="text-sm text-gray-600 italic bg-amber-50 p-4 rounded-lg border border-amber-100">
                    Akun ini memiliki otoritas penuh untuk meninjau database anggota. Harap gunakan akses ini dengan bijak dan jaga kerahasiaan data pendaftar sesuai regulasi HDII Jawa Timur.
                  </dd>
                </div>
            </template>
          </ProfileEditor>

          <!-- Quick Stats Card -->
          <Card class="col-span-1 p-6 shadow-sm border-t-4 border-amber-500">
             <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Pusat Kendali Admin
             </h3>
             
             <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gradient-to-br from-white to-gray-50 border border-gray-200">
                   <p class="text-sm text-gray-500 mb-1">Menu Utama:</p>
                   <Link :href="route('admin.registrants')" class="text-[#2264EB] font-bold text-lg hover:underline flex items-center">
                      Kelola Pendaftar & Keanggotaan
                      <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                   </Link>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                   <p class="text-xs text-gray-400 text-center leading-relaxed">
                      Butuh bantuan teknis terkait dashboard?<br/>Hubungi Tim IT Support HDII Jatim.
                   </p>
                </div>
             </div>
          </Card>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import ProfileEditor from '@/Components/ProfileEditor.vue';

const props = defineProps({
    user: Object,
});
</script>
