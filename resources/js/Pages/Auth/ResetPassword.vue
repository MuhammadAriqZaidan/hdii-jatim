<template>
    <Head title="Reset Password" />
  <AppLayout :hide-navbar="true" :hide-footer="true">
    <div class="py-16 bg-gray-50 flex items-center justify-center min-h-[70vh]">
      <div class="max-w-md w-full px-4">
        <Card class="p-8 shadow-xl border-t-4 border-[#2264EB]">
          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Ganti Password Wajib</h2>
            <p class="text-sm text-gray-600 mt-2">Anda masih menggunakan password bawaan sistem. Demi keamanan, silakan ganti dengan password baru.</p>
          </div>

          <form @submit.prevent="submit" class="space-y-6">
            <div>
              <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
              <div class="relative mt-1">
                <input :type="showPassword ? 'text' : 'password'" id="password" v-model="form.password" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 pr-10 border" placeholder="Minimal 8 karakter" />
                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-400 hover:text-gray-600 focus:outline-none">
                  <svg v-if="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                  <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                  </svg>
                </button>
              </div>
              <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
            </div>

            <div>
              <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
              <div class="relative mt-1">
                <input :type="showConfirmPassword ? 'text' : 'password'" id="password_confirmation" v-model="form.password_confirmation" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 pr-10 border" placeholder="Ketik ulang password baru" />
                <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-400 hover:text-gray-600 focus:outline-none">
                  <svg v-if="!showConfirmPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                  <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                  </svg>
                </button>
              </div>
            </div>

            <Button type="submit" :disabled="form.processing" class="w-full justify-center py-3 mt-4">
              <span v-if="form.processing">Menyimpan...</span>
              <span v-else>Simpan Password Baru</span>
            </Button>
          </form>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.reset'), {
        preserveScroll: true,
        onError: () => {
            form.reset('password', 'password_confirmation');
        }
    });
};
</script>
