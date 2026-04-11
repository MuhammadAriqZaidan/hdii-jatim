<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Keanggotaan Resmi</h2>
          <p class="mt-2 text-sm text-gray-600">Daftar pendaftar yang telah diverifikasi dan memiliki nomor anggota resmi HDII Jatim.</p>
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

            <Link :href="route('admin.members')" class="border-[#2264EB] text-[#2264EB] whitespace-nowrap border-b-2 py-4 px-1 text-sm font-bold">
              Keanggotaan
            </Link>

            <Link :href="route('admin.users')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Sistem User
            </Link>
          </nav>
        </div>

        <Card class="overflow-hidden shadow-md border-0 ring-1 ring-gray-200">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Anggota</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Telepon</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis Keanggotaan</th>
                  <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                  <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-100">
                <tr v-for="member in members" :key="member.id" class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-black text-[#2264EB]">{{ member.member_number }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col">
                       <span class="text-sm font-bold text-gray-900">{{ member.name }}</span>
                       <span class="text-[10px] text-gray-400">{{ member.email }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600">{{ member.phone || '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700">
                      {{ member.membership_type || '-' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                       Verified
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <Link :href="route('admin.registrants.detail', member.id)" class="text-[#2264EB] hover:text-blue-900 font-bold bg-blue-50 px-4 py-2 rounded-lg border border-blue-100 transition-all hover:bg-blue-100">
                      Lihat Detail
                    </Link>
                  </td>
                </tr>
                <tr v-if="members.length === 0">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Belum ada anggota resmi yang terverifikasi.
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
    members: Array,
});
</script>
