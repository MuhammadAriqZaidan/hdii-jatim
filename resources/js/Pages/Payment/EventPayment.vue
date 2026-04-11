<template>
  <AppLayout :hide-navbar="true" :hide-footer="true">
    <div class="py-16 bg-gray-50 flex flex-col items-center justify-center min-h-[70vh]">
      <div class="max-w-xl w-full px-4 mb-8">
        <div class="text-center">
          <h1 class="text-3xl font-extrabold text-gray-900 mb-4">Pembayaran Event</h1>
          <p class="text-lg text-gray-600">Selesaikan pembayaran untuk mendaftar <strong>{{ event.title }}</strong>.</p>
        </div>
      </div>

      <div class="max-w-3xl w-full px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Instruksi -->
        <Card class="p-8 shadow-md border-t-4 border-[#2264EB]">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Instruksi Pembayaran</h3>
          
          <div class="space-y-4 text-gray-700">
            <div class="mb-4 bg-gray-50 border border-gray-200 p-4 rounded-lg">
               <div class="flex justify-between items-center mb-2">
                  <span class="text-sm text-gray-500">Event:</span>
                  <span class="text-sm font-semibold text-gray-900 text-right">{{ event.title || 'Tanpa Judul' }}</span>
               </div>
               <div class="flex justify-between items-center mb-2">
                  <span class="text-sm text-gray-500">Tanggal:</span>
                  <span class="text-sm font-semibold text-gray-900 text-right">{{ event.date ? new Date(event.date).toLocaleDateString('id-ID') : 'TBA' }}</span>
               </div>
               <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-500">Total Tagihan:</span>
                  <span class="text-lg font-bold text-[#2264EB]">{{ (event.price || 0) === 0 ? 'Gratis' : 'Rp ' + Number(event.price || 0).toLocaleString('id-ID') }}</span>
               </div>
            </div>

            <template v-if="event.price > 0">
               <p>Silakan melakukan transfer ke rekening berikut:</p>
               
               <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex flex-col gap-2 relative">
                  <span class="text-sm font-semibold text-gray-500 uppercase">Bank BCA</span>
                  <span class="text-2xl font-black tracking-wider text-[#2264EB]">123-456-7890</span>
                  <span class="text-sm font-medium text-gray-800">a.n. Yayasan HDII Jawa Timur</span>
               </div>
               
               <div class="mt-6 flex justify-center">
                 <img src="/images/qris.png" alt="QRIS" class="w-64 h-auto shadow-sm rounded-lg border border-gray-100" />
               </div>
            </template>
            <template v-else>
               <div class="text-center p-6 bg-green-50 rounded-lg border border-green-200 text-green-700">
                  <svg class="h-12 w-12 mx-auto text-green-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                  <p class="font-semibold">Event ini tidak dipungut biaya (Gratis). Silakan langsung klik tombol konfirmasi.</p>
               </div>
            </template>
          </div>
        </Card>

        <!-- Form Verifikasi -->
        <Card class="p-8 shadow-md border-t-4 border-[#2264EB] h-full flex flex-col">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Konfirmasi Pendaftaran</h3>
          
          <form @submit.prevent="submit" class="space-y-6 flex-grow flex flex-col">
            <template v-if="event.price > 0">
               <div>
                 <label for="bank_name" class="block text-sm font-medium text-gray-700">Bank Asal</label>
                 <input type="text" id="bank_name" v-model="form.bank_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" placeholder="Misal: Bank Mandiri" />
               </div>

               <div>
                 <label for="account_name" class="block text-sm font-medium text-gray-700">Nama Pemilik Rekening</label>
                 <input type="text" id="account_name" v-model="form.account_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" placeholder="Nama pengirim" />
               </div>
            </template>
            <template v-else>
               <div class="text-center text-gray-500 my-auto pb-8">
                  Konfirmasi kehadiran Anda untuk acara ini.
               </div>
            </template>

            <div class="mt-auto pt-6">
              <Button type="submit" :disabled="form.processing" class="w-full justify-center py-4 text-lg">
                <span v-if="form.processing">Memverifikasi...</span>
                <span v-else>Verifikasi Pendaftaran</span>
              </Button>
              <p class="text-xs text-center text-gray-500 mt-4">*Ini adalah simulasi statis. Mengklik tombol di atas akan menambahkan partisipasi Anda.</p>
            </div>
          </form>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    event: {
        type: Object,
        required: true
    }
});

const form = useForm({
    bank_name: props.event.price > 0 ? '' : 'Gratis',
    account_name: props.event.price > 0 ? '' : 'Gratis',
});

const submit = () => {
    form.post(route('dashboard.events.payment.verify', props.event.id), {
        preserveScroll: true,
    });
};
</script>
