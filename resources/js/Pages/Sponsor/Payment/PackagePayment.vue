<template>
  <AuthenticatedLayout>
    <Head title="Pembayaran Paket" />
    <div class="py-12">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 border-b pb-4 flex items-center justify-between">
          <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
              Pembayaran Paket {{ tierName }}
            </h2>
            <p class="mt-2 text-sm text-gray-600">Selesaikan pembayaran untuk mengaktifkan paket sponsor selama 1 tahun.</p>
          </div>
          <div class="text-right">
            <span class="text-3xl font-bold text-[#2264EB]">Rp {{ price }}</span>
          </div>
        </div>

        <Card class="p-6 shadow-sm">
            <form @submit.prevent="submitForm">
              <div class="mb-6">
                 <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Informasi Sponsor</h3>
                 
                 <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sponsor / Perusahaan</label>
                    <input type="text" v-model="form.sponsor_name" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="Contoh: PT Bangun Persada">
                    <div v-if="form.errors.sponsor_name" class="text-red-500 text-xs mt-1">{{ form.errors.sponsor_name }}</div>
                 </div>

                 <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo Sponsor (PNG)</label>
                    <input type="file" @change="e => form.sponsor_logo = e.target.files[0]" accept="image/png" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-[#2264EB] hover:file:bg-blue-100 border border-gray-300 rounded-md p-1">
                    <p class="text-xs text-gray-500 mt-1">Logo akan ditampilkan pada material promosi dan website.</p>
                    <div v-if="form.errors.sponsor_logo" class="text-red-500 text-xs mt-1">{{ form.errors.sponsor_logo }}</div>
                 </div>

                 <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link Promosi (Website/Instagram/TikTok)</label>
                    <input type="url" v-model="form.sponsor_link" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="https://instagram.com/...">
                    <div v-if="form.errors.sponsor_link" class="text-red-500 text-xs mt-1">{{ form.errors.sponsor_link }}</div>
                 </div>
              </div>

              <div class="mb-6 bg-yellow-50 p-4 border border-yellow-200 rounded-lg">
                <h4 class="text-sm font-bold text-yellow-800 mb-2">Simulasi Pembayaran</h4>
                <p class="text-sm text-yellow-700">Dalam sistem demo ini, Anda tidak perlu memasukkan detail kartu kredit. Cukup klik tombol di bawah untuk menyimulasikan pembayaran yang berhasil.</p>
              </div>

              <div class="flex justify-end space-x-3 border-t pt-4">
                <Button type="button" @click="$inertia.visit(route('sponsor.packages'))" class="bg-white !text-gray-700 border border-gray-300 hover:bg-gray-50 shadow-none px-4 py-2">Batal</Button>
                <Button type="submit" :disabled="form.processing" class="bg-green-600 hover:bg-green-700 px-6 py-2">
                    <span v-if="form.processing">Memproses...</span>
                    <span v-else>Bayar & Aktifkan Paket</span>
                </Button>
              </div>
            </form>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    tier: String,
    price: String,
});

const page = usePage();
const user = page.props.auth.user;

const tierName = computed(() => {
    return props.tier.charAt(0).toUpperCase() + props.tier.slice(1);
});

const form = useForm({
    sponsor_name: user.company_name || user.name,
    sponsor_logo: null,
    sponsor_link: '',
});

const submitForm = () => {
    form.post(route('sponsor.packages.payment.process', { tier: props.tier }), {
        preserveScroll: true
    });
};
</script>
