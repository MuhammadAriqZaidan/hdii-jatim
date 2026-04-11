<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 font-sans">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Selamat datang, Admin!
          </h2>
          <p class="mt-2 text-sm text-gray-600">Panel kendali utama HDII Jatim. Kelola data pendaftar dan pantau status keanggotaan.</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link :href="route('admin.dashboard')" class="border-[#2264EB] text-[#2264EB] whitespace-nowrap border-b-2 py-4 px-1 text-sm font-bold">
              Data Diri & Profil Admin
            </Link>
            <Link :href="route('admin.registrants')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Data Pendaftar
            </Link>

            <Link :href="route('admin.members')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Keanggotaan
            </Link>

            <Link :href="route('admin.users')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Sistem User
            </Link>
          </nav>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Profile Card -->
          <Card class="col-span-1 lg:col-span-2 p-6 shadow-sm border-t-4 border-[#2264EB]">
            <div class="flex items-center justify-between border-b pb-6 mb-6">
              <div class="flex items-center space-x-5">
                <div class="flex-shrink-0">
                  <div class="h-16 w-16 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-2xl font-bold uppercase transition duration-300 transform hover:scale-105">
                     {{ user.name.substring(0, 2) }}
                  </div>
                </div>
                <div>
                  <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ user.name }}</h3>
                  <p class="text-sm font-medium text-gray-500">{{ user.email }}</p>
                </div>
              </div>
              <Button v-if="!isEditing" @click="toggleEdit" type="button" class="bg-white !text-gray-700 border border-gray-300 hover:bg-gray-50 shadow-none px-4 py-2">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Profil
              </Button>
            </div>

            <div v-if="$page.props.flash && $page.props.flash.success" class="mb-6 p-4 rounded-md bg-green-50 border border-green-200">
               <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
            </div>

            <form @submit.prevent="submitProfile">
              <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Nama Lengkap</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-900 font-bold border-b border-gray-50 pb-2">{{ user.name }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.name" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.name" class="text-red-500 text-xs mt-1">{{ profileForm.errors.name }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Email Kependudukan</dt>
                  <dd class="text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.email }}</dd>
                </div>

                <div class="sm:col-span-1 border-t border-gray-100 pt-4 sm:border-0 sm:pt-0">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Jenis Keanggotaan / Jabatan</dt>
                  <dd class="text-sm text-gray-900 font-bold bg-blue-50 px-2 py-1 rounded inline-block border border-blue-100">{{ user.membership_type || 'Administrator' }}</dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Institusi / Afiliasi</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.institution || 'HDII Jawa Timur' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.institution" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="HDII Jawa Timur" />
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Nomor Telepon</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.phone || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.phone" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Kota</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.city || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.city" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                  </dd>
                </div>

                <div class="sm:col-span-2 pt-4 border-t border-gray-100">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Pendidikan</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-900 border-b border-gray-50 pb-2">{{ user.education || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.education" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                  </dd>
                </div>

                <div class="sm:col-span-2">
                  <dt class="text-sm font-medium text-gray-500 mb-1">Pengalaman Profesional</dt>
                  <dd v-if="!isEditing" class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100">
                    {{ user.experience || '-' }}
                  </dd>
                  <dd v-else class="mt-1">
                    <textarea v-model="profileForm.experience" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"></textarea>
                  </dd>
                </div>
                
                <div v-if="!isEditing" class="sm:col-span-2 border-t border-gray-100 pt-6">
                  <dt class="text-sm font-medium text-gray-500 mb-2">Pesan Sistem</dt>
                  <dd class="text-sm text-gray-600 italic bg-amber-50 p-4 rounded-lg border border-amber-100">
                    Akun ini memiliki otoritas penuh untuk meninjau database anggota. Harap gunakan akses ini dengan bijak dan jaga kerahasiaan data pendaftar sesuai regulasi HDII Jawa Timur.
                  </dd>
                </div>

                <div v-if="isEditing" class="sm:col-span-2 pt-6 flex justify-end space-x-3">
                  <button type="button" @click="cancelEdit" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2264EB]">
                    Batal
                  </button>
                  <Button type="submit" :disabled="profileForm.processing" class="inline-flex justify-center py-2 px-4 shadow-sm text-sm font-medium">
                    <span v-if="profileForm.processing">Menyimpan...</span>
                    <span v-else>Simpan Perubahan</span>
                  </Button>
                </div>
              </dl>
            </form>
          </Card>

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
                      Kelola Member Baru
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
import { Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    user: Object,
});

const isEditing = ref(false);
const profileForm = useForm({
    name: props.user.name,
    institution: props.user.institution,
    phone: props.user.phone,
    city: props.user.city,
    education: props.user.education,
    experience: props.user.experience,
});

const toggleEdit = () => {
    isEditing.value = true;
};

const cancelEdit = () => {
    isEditing.value = false;
    profileForm.reset();
};

const submitProfile = () => {
    profileForm.post(route('admin.profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            isEditing.value = false;
        }
    });
};
</script>
