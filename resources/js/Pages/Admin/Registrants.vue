<template>
  <AuthenticatedLayout>
    <Head title="Data Pendaftar & Keanggotaan" />
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Pendaftar & Keanggotaan</h2>
          <p class="mt-2 text-sm text-gray-600">Kelola seluruh data sistem dari pendaftar baru (Unpaid/Paid) hingga anggota resmi yang telah diverifikasi (Verified).</p>
        </div>

        <!-- Navigation Tabs -->
        <AdminNavTabs />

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
                <tr v-for="reg in registrants" :key="reg.id" class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div v-if="reg.member_number" class="text-sm font-black text-[#2264EB]">{{ reg.member_number }}</div>
                    <div v-else class="text-sm text-gray-400 italic text-center">-</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col">
                       <span class="text-sm font-bold text-gray-900">{{ reg.name }}</span>
                       <span class="text-[10px] text-gray-400">{{ reg.email }}</span>
                    </div>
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
                    <span v-if="reg.member_number" class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                       Verified
                    </span>
                    <span v-else-if="reg.is_paid" class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                       Paid
                    </span>
                    <span v-else class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                       Unpaid
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <Link :href="route('admin.registrants.detail', reg.id)" class="px-4 py-2 bg-[#2264EB] text-white font-bold rounded-lg hover:bg-blue-800 transition shadow-sm inline-block">
                      Detail
                    </Link>
                  </td>
                </tr>
                <tr v-if="registrants.length === 0">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Belum ada data pendaftar atau anggota.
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
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminNavTabs from '@/Components/Admin/AdminNavTabs.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    registrants: Array,
});
</script>
