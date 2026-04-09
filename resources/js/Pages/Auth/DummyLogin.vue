<template>
  <AppLayout>
    <div class="py-24 bg-[#2264EB] min-h-screen flex items-center justify-center">
      <Card class="max-w-md w-full text-center p-12">
         <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-6">
           <LockClosedIcon class="h-8 w-8 text-[#2264EB]" aria-hidden="true" />
         </div>
         <h2 class="text-2xl font-extrabold text-gray-900">Sign In</h2>
         <p class="mt-4 text-gray-600 text-lg">
           Halaman login akan segera tersedia.
         </p>
         <div class="mt-8">
           <Link :href="route('home')">
             <Button class="w-full">Kembali Ke Beranda</Button>
           </Link>
         </div>
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import { Link } from '@inertiajs/vue3';
import { LockClosedIcon } from '@heroicons/vue/24/outline';
</script>
