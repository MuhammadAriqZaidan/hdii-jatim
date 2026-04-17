<template>
  <AuthenticatedLayout>
    <Head title="Tambah Akun Baru" />
    <div class="py-12">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <Link :href="route('admin.users')" class="px-4 py-2 bg-[#2264EB] text-white font-bold rounded-lg hover:bg-blue-800 transition flex items-center shadow-sm w-fit">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Data Akun
          </Link>
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mt-2">Tambah Data Akun Sponsor</h2>
          <p class="mt-2 text-sm text-gray-600">Password default (HDII98765432PW) otomatis diberikan untuk direset oleh Sponsor setelah login pertama.</p>
        </div>

        <Card class="p-6">
          <form @submit.prevent="submit">
            <div class="space-y-6">
              
              <div>
                <InputLabel for="name" value="Nama Lengkap" />
                <TextInput
                  id="name"
                  v-model="form.name"
                  type="text"
                  class="mt-1 block w-full"
                  required
                  autofocus
                  autocomplete="name"
                  placeholder="Masukkan nama lengkap"
                />
                <InputError class="mt-2" :message="form.errors.name" />
              </div>

              <div>
                <InputLabel for="email" value="Alamat Email" />
                <TextInput
                  id="email"
                  v-model="form.email"
                  type="email"
                  class="mt-1 block w-full"
                  required
                  autocomplete="email"
                  placeholder="admin@hdiijatim.org"
                />
                <InputError class="mt-2" :message="form.errors.email" />
              </div>



            </div>

            <div class="flex items-center justify-end mt-8">
              <Button type="submit" class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                Simpan Akun Sponsor
              </Button>
            </div>
          </form>
        </Card>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Button from '@/Components/Button.vue';

const form = useForm({
    name: '',
    email: '',
});

const submit = () => {
    form.post(route('admin.users.store'));
};
</script>
