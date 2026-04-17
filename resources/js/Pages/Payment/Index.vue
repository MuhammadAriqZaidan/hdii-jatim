<template>
    <Head title="Konfirmasi Pembayaran" />
  <AppLayout :hide-navbar="true" :hide-footer="true">
    <div class="py-16 bg-gray-50 flex flex-col items-center justify-center min-h-[70vh]">
      <div class="max-w-xl w-full px-4 mb-8">
        <div class="text-center">
          <h1 class="text-3xl font-extrabold text-gray-900 mb-4">Pembayaran Keanggotaan</h1>
          <p class="text-lg text-gray-600">Selesaikan pembayaran untuk mengaktifkan akun Anda.</p>
        </div>
      </div>

      <div class="max-w-3xl w-full px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Instruksi -->
        <Card class="p-8 shadow-md border-t-4 border-[#2264EB]">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Instruksi Pembayaran</h3>
          
          <div class="space-y-4 text-gray-700">
            <p>Silakan melakukan transfer ke rekening berikut:</p>
            
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex flex-col gap-2 relative">
               <span class="text-sm font-semibold text-gray-500 uppercase">Bank BCA</span>
               <span class="text-2xl font-black tracking-wider text-[#2264EB]">123-456-7890</span>
               <span class="text-sm font-medium text-gray-800">a.n. Yayasan HDII Jawa Timur</span>
            </div>
            
            <div class="mt-6 flex justify-center">
              <img src="/images/qris.png" alt="QRIS" class="w-64 h-auto shadow-sm rounded-lg border border-gray-100" />
            </div>
          </div>
        </Card>

        <!-- Form Verifikasi -->
        <Card class="p-8 shadow-md border-t-4 border-[#2264EB] h-full flex flex-col">
          <h3 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Konfirmasi Pembayaran</h3>
          
          <form @submit.prevent="submit" class="space-y-6 flex-grow flex flex-col">
            <div>
              <label for="bank_name" class="block text-sm font-medium text-gray-700">Bank Asal</label>
              <input type="text" id="bank_name" v-model="form.bank_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" placeholder="Misal: Bank Mandiri" />
            </div>

            <div>
              <label for="account_name" class="block text-sm font-medium text-gray-700">Nama Pemilik Rekening</label>
              <input type="text" id="account_name" v-model="form.account_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border" placeholder="Nama pengirim" />
            </div>

            <div class="mt-auto pt-6">
              <Button type="submit" :disabled="form.processing" class="w-full justify-center py-4 text-lg">
                <span v-if="form.processing">Memverifikasi...</span>
                <span v-else>Verifikasi Pembayaran</span>
              </Button>
              <p class="text-xs text-center text-gray-500 mt-4">*Ini adalah simulasi statis. Mengklik tombol di atas akan langsung menyetujui pembayaran Anda.</p>
            </div>
          </form>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const form = useForm({
    bank_name: '',
    account_name: '',
});

const submit = () => {
    form.post(route('payment.verify'), {
        preserveScroll: true,
    });
};
</script>
