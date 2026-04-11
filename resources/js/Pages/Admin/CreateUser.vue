<template>
  <AuthenticatedLayout>
    <div class="py-12">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <Link :href="route('admin.users')" class="text-[#2264EB] hover:underline font-bold mb-4 inline-block">&larr; Kembali ke Daftar Sistem User</Link>
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mt-2">Tambah User Baru</h2>
          <p class="mt-2 text-sm text-gray-600">Buat akun untuk digunakan oleh Admin atau Sponsor.</p>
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

              <div>
                <InputLabel for="password" value="Password" />
                <TextInput
                  id="password"
                  v-model="form.password"
                  type="password"
                  class="mt-1 block w-full"
                  required
                  autocomplete="new-password"
                  placeholder="Minimal 8 karakter"
                />
                <InputError class="mt-2" :message="form.errors.password" />
              </div>

              <div>
                <InputLabel for="role" value="Pilih Role (Hak Akses)" />
                <select
                  id="role"
                  v-model="form.role"
                  class="mt-1 block w-full border-gray-300 focus:border-[#2264EB] focus:ring-[#2264EB] rounded-md shadow-sm"
                  required
                >
                  <option value="" disabled>-- Pilih Role --</option>
                  <option value="Admin">Admin</option>
                  <option value="Sponsor">Sponsor</option>
                </select>
                <InputError class="mt-2" :message="form.errors.role" />
              </div>

            </div>

            <div class="flex items-center justify-end mt-8">
              <Button type="submit" class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                Simpan User Baru
              </Button>
            </div>
          </form>
        </Card>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Button from '@/Components/Button.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: '',
});

const submit = () => {
    form.post(route('admin.users.store'), {
        onFinish: () => form.reset('password'),
    });
};
</script>
