<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 flex justify-between items-center w-full">
          <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Akun</h2>
            <p class="mt-2 text-sm text-gray-600">Daftar semua pengguna terdaftar di sistem (Member, Sponsor, Admin).</p>
          </div>
          <Link :href="route('admin.users.create')" class="px-4 py-2 bg-[#2264EB] text-white font-bold rounded-lg hover:bg-blue-800 transition flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Sponsor Baru
          </Link>
        </div>

        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-8 p-4 bg-green-50 rounded-md border border-green-200">
           <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link :href="route('admin.dashboard')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Data Diri & Profil Admin
            </Link>
            <Link :href="route('admin.registrants')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Data Pendaftar
            </Link>

            <Link :href="route('admin.members')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Keanggotaan
            </Link>

            <Link :href="route('admin.users')" class="border-[#2264EB] text-[#2264EB] whitespace-nowrap border-b-2 py-4 px-1 text-sm font-bold">
              Data Akun
            </Link>
          </nav>
        </div>

        <Card class="overflow-hidden shadow-md border-0 ring-1 ring-gray-200">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Role</th>
                  <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-100">
                <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col">
                       <span class="text-sm font-bold text-gray-900">{{ user.name }}</span>
                       <span class="text-[10px] text-gray-400">{{ user.email }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span v-if="user.is_admin" class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-700">
                      Admin
                    </span>
                    <span v-else-if="user.is_sponsor" class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-700">
                      Sponsor
                    </span>
                    <span v-else class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-700">
                      Member
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex justify-end items-center space-x-3">
                      <Link :href="route('admin.users.show', user.id)" class="px-3 py-1.5 bg-[#2264EB] text-white text-xs font-bold rounded hover:bg-blue-800 transition shadow-sm">
                        Detail
                      </Link>
                      <Link 
                        v-if="user.id !== $page.props.auth.user.id"
                        :href="route('admin.users.reset-password', user.id)" 
                        method="post" 
                        as="button" 
                        class="px-3 py-1.5 bg-amber-500 text-white text-xs font-bold rounded hover:bg-amber-600 transition shadow-sm" 
                        @click="confirmReset($event)"
                      >
                        Reset Password
                      </Link>
                    </div>
                  </td>
                </tr>
                <tr v-if="users.length === 0">
                    <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                        Belum ada data akun.
                    </td>
                </tr>
              </tbody>
            </table>
          </div>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    users: Array,
});

const confirmReset = (e) => {
    if (!confirm('Apakah Anda yakin ingin mereset password akun ini kembali ke default template? (HDII98765432PW)')) {
        e.preventDefault();
    }
};
</script>
