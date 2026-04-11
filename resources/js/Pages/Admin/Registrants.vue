<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Pendaftar Member Baru</h2>
          <p class="mt-2 text-sm text-gray-600">List ringkasan pengguna yang mendaftar melalui sistem publik HDII Jatim.</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link :href="route('admin.dashboard')" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
              Data Diri & Profil Admin
            </Link>
            <Link :href="route('admin.registrants')" class="border-[#2264EB] text-[#2264EB] whitespace-nowrap border-b-2 py-4 px-1 text-sm font-bold">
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

        <Card class="overflow-hidden shadow-md border-0 ring-1 ring-gray-200">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Telepon</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis Keanggotaan</th>
                  <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                  <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-100">
                <tr v-for="reg in registrants" :key="reg.id" class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-bold text-gray-900">{{ reg.name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600">{{ reg.email }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600">{{ reg.phone || '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700">
                      {{ reg.membership_type || 'Belum dipilih' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span v-if="reg.is_paid" class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                       Paid
                    </span>
                    <span v-else class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                       Unpaid
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <Link :href="route('admin.registrants.detail', reg.id)" class="text-[#2264EB] hover:text-blue-900 font-bold bg-blue-50 px-4 py-2 rounded-lg border border-blue-100 transition-all hover:bg-blue-100">
                      Detail
                    </Link>
                  </td>
                </tr>
                <tr v-if="registrants.length === 0">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Belum ada data pendaftar baru.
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
    registrants: Array,
});
</script>
