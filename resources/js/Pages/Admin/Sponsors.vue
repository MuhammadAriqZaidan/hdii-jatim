<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Sponsor" />
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 font-sans">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Data Sponsor
          </h2>
          <p class="mt-2 text-sm text-gray-600">Daftar semua partner sponsor beserta status langganan paket dan histori partisipasi event.</p>
        </div>

        <!-- Navigation Tabs -->
        <AdminNavTabs />

        <!-- Search Bar -->
        <div class="mb-6">
          <div class="relative rounded-md shadow-sm max-w-lg">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
              </svg>
            </div>
            <input type="text" v-model="searchQuery" class="block w-full rounded-md border-0 py-2.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-[#2264EB] sm:text-sm sm:leading-6" placeholder="Cari berdasarkan nama, tier paket, atau event...">
          </div>
        </div>

        <!-- Sponsors Table -->
        <Card class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg border-t-4 border-[#2264EB]">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 uppercase tracking-wider w-1/3">Nama Sponsor</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider w-1/4">Status / Tipe Paket</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Histori Event</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                <tr v-if="filteredSponsors.length === 0">
                  <td colspan="3" class="whitespace-nowrap py-8 text-center text-sm font-medium text-gray-500">
                    Tidak ada data sponsor yang cocok dengan kriteria pencarian.
                  </td>
                </tr>
                <tr v-for="sponsor in filteredSponsors" :key="sponsor.id" class="hover:bg-gray-50 transition-colors duration-150">
                  <td class="whitespace-nowrap py-5 pl-4 pr-3 text-sm sm:pl-6">
                    <div class="flex items-center">
                      <!-- Logo Thumbnail -->
                      <div class="h-12 w-12 flex-shrink-0 mr-4 bg-gray-100 rounded border border-gray-200 flex items-center justify-center p-1 relative group">
                        <img v-if="sponsor.sponsor_logo_url" class="h-full w-full object-contain" :src="sponsor.sponsor_logo_url" alt="Logo" />
                        <svg v-else class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        
                        <!-- Tooltip with Logo -->
                        <div v-if="sponsor.sponsor_logo_url" class="absolute left-14 z-10 w-48 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-opacity bg-white p-2 rounded shadow-lg border border-gray-200">
                           <img :src="sponsor.sponsor_logo_url" class="w-full object-contain" alt="Large Logo" />
                        </div>
                      </div>
                      
                      <div>
                        <div class="font-bold text-gray-900 group-hover:text-[#2264EB] transition-colors">{{ sponsor.company_name || sponsor.name }}</div>
                        <div class="text-gray-500">{{ sponsor.email }}</div>
                        <div v-if="sponsor.sponsor_promo_link" class="mt-1">
                          <a :href="sponsor.sponsor_promo_link" target="_blank" class="text-xs text-[#2264EB] hover:underline inline-flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            Link Promosi
                          </a>
                        </div>
                      </div>
                    </div>
                  </td>
                  
                  <td class="whitespace-nowrap px-3 py-5 text-sm">
                    <div v-if="isPackageActive(sponsor)">
                      <div class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold border" :class="getBadgeClass(sponsor.sponsor_package)">
                        <svg class="mr-1.5 h-2 w-2" :class="getDotClass(sponsor.sponsor_package)" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                        Aktif - {{ sponsor.sponsor_package.toUpperCase() }}
                      </div>
                      <div class="text-xs text-gray-500 mt-1">s/d {{ new Date(sponsor.sponsor_active_until).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}) }}</div>
                    </div>
                    <div v-else>
                      <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                        Non-Paket
                      </span>
                    </div>
                  </td>

                  <td class="px-3 py-5 text-sm text-gray-500">
                    <div v-if="sponsor.sponsored_events && sponsor.sponsored_events.length > 0">
                      <ul class="list-disc pl-4 space-y-1">
                        <li v-for="event in sponsor.sponsored_events" :key="event.id" class="text-gray-700 font-medium">
                          <span class="truncate block max-w-[280px]" :title="event.title">{{ event.title }}</span>
                          
                          <!-- Badges / Labels below the title -->
                          <div class="flex items-center mt-0.5 space-x-2">
                             <span class="text-[10px] text-gray-400">{{ new Date(event.pivot.registered_at || event.pivot.created_at || event.created_at).toLocaleDateString('id-ID') }}</span>
                             <span v-if="event.pivot.is_package_claim" class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-bold text-green-700 bg-green-50 border border-green-200">
                                Klaim Paket
                             </span>
                             <span v-else class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200">
                                Berbayar
                             </span>
                          </div>
                        </li>
                      </ul>
                    </div>
                    <div v-else class="text-gray-400 italic text-sm">
                      Belum mensponsori event
                    </div>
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
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminNavTabs from '@/Components/Admin/AdminNavTabs.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    sponsors: {
        type: Array,
        required: true
    }
});

const searchQuery = ref('');

// helper to check package actvitiy
const isPackageActive = (sponsor) => {
    return sponsor.sponsor_package && sponsor.sponsor_active_until && new Date(sponsor.sponsor_active_until) > new Date();
};

const getBadgeClass = (tier) => {
    if (tier === 'gold') return 'bg-yellow-50 text-yellow-800 border-yellow-200';
    if (tier === 'platinum') return 'bg-blue-50 text-blue-800 border-blue-200';
    if (tier === 'silver') return 'bg-slate-50 text-slate-800 border-slate-200';
    return 'bg-gray-50 text-gray-800 border-gray-200';
};

const getDotClass = (tier) => {
    if (tier === 'gold') return 'text-yellow-400';
    if (tier === 'platinum') return 'text-blue-400';
    if (tier === 'silver') return 'text-slate-400';
    return 'text-gray-400';
};

const filteredSponsors = computed(() => {
    if (!searchQuery.value) return props.sponsors;

    const lowerQuery = searchQuery.value.toLowerCase();

    return props.sponsors.filter(sponsor => {
        // 1. Match Company Name / Name
        const nameMatch = (sponsor.company_name || '').toLowerCase().includes(lowerQuery) || 
                          (sponsor.name || '').toLowerCase().includes(lowerQuery);
        
        // 2. Match Tier (Status/Paket) - only if active
        let tierMatch = false;
        if (isPackageActive(sponsor)) {
            tierMatch = sponsor.sponsor_package.toLowerCase().includes(lowerQuery);
        } else {
            tierMatch = "non-paket".includes(lowerQuery) || "non paket".includes(lowerQuery);
        }

        // 3. Match Event Titles
        let eventMatch = false;
        if (sponsor.sponsored_events && sponsor.sponsored_events.length > 0) {
            eventMatch = sponsor.sponsored_events.some(event => 
                event.title.toLowerCase().includes(lowerQuery)
            );
        }

        return nameMatch || tierMatch || eventMatch;
    });
});
</script>
