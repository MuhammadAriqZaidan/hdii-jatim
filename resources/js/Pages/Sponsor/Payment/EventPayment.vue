<template>
    <Head title="Pembayaran Event Sponsor" />
  <AuthenticatedLayout :hide-navbar="true" :hide-footer="true">
    <div class="py-16 bg-gray-50 flex flex-col items-center justify-center min-h-[70vh]">
      <div class="max-w-xl w-full px-4 mb-8">
        <div class="text-center">
          <h1 class="text-3xl font-extrabold text-gray-900 mb-4">Pendaftaran Sponsor Event</h1>
          <p class="text-lg text-gray-600">Selesaikan pembayaran untuk menjadi sponsor <strong>{{ event.title }}</strong>.</p>
        </div>
      </div>
      
      <div class="max-w-3xl w-full px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Instruksi -->
        <Card class="p-8 shadow-md border-t-4 border-green-500">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Instruksi Pembayaran</h3>
          
          <div class="space-y-4 text-gray-700">
            <div class="mb-4 bg-gray-50 border border-gray-200 p-4 rounded-lg">
               <div class="flex justify-between items-center mb-2">
                  <span class="text-sm text-gray-500">Event:</span>
                  <span class="text-sm font-semibold text-gray-900 text-right">{{ event.title || 'Tanpa Judul' }}</span>
               </div>
               <div class="flex justify-between items-center mb-2">
                  <span class="text-sm text-gray-500">Kategori:</span>
                  <span class="text-sm font-semibold text-gray-900 text-right capitalize">{{ event.type === 'kegiatan' ? 'Kegiatan' : 'Kompetisi' }}</span>
               </div>
               <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-500">Total Tagihan:</span>
                  <span class="text-lg font-bold text-green-600">Rp {{ Number(event.sponsor_price || 0).toLocaleString('id-ID') }}</span>
               </div>
            </div>

            <p>Silakan melakukan transfer sponsor ke rekening berikut:</p>
            
            <div class="bg-green-50 p-4 rounded-lg border border-green-100 flex flex-col gap-2 relative">
               <span class="text-sm font-semibold text-gray-500 uppercase">Bank BCA</span>
               <span class="text-2xl font-black tracking-wider text-green-700">123-456-7890</span>
               <span class="text-sm font-medium text-gray-800">a.n. Yayasan HDII Jawa Timur</span>
            </div>
            
            <div class="mt-6 flex justify-center">
              <img src="/images/qris.png" alt="QRIS" class="w-64 h-auto shadow-sm rounded-lg border border-gray-100" />
            </div>
          </div>
        </Card>

        <!-- Form Verifikasi -->
        <Card class="p-8 shadow-md border-t-4 border-green-500 h-full flex flex-col">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Konfirmasi Pembayaran</h3>
          
          <form @submit.prevent="submit" class="space-y-6 flex-grow flex flex-col">
            <div>
              <label for="bank" class="block text-sm font-medium text-gray-700">Bank Asal</label>
              <input type="text" id="bank" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" placeholder="Misal: Bank Mandiri" required />
            </div>

            <div>
              <label for="sender" class="block text-sm font-medium text-gray-700">Nama Rekening Pengirim</label>
              <input type="text" id="sender" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" :placeholder="$page.props.auth.user.company_name" required />
            </div>

            <div class="mt-auto pt-6">
              <Button type="submit" :disabled="form.processing" class="w-full justify-center py-4 text-lg bg-green-600 hover:bg-green-700">
                <span v-if="form.processing">Memverifikasi...</span>
                <span v-else>Verifikasi Sponsor</span>
              </Button>
              <p class="text-xs text-center text-gray-500 mt-4">*Ini adalah simulasi statis. Mengklik tombol di atas akan menyetujui pembayaran sponsor Anda.</p>
            </div>
          </form>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    event: Object,
});

const form = useForm({});

const submit = () => {
    form.post(route('sponsor.events.payment.verify', props.event.id));
};
</script>
