<template>
    <Head title="Pembayaran Berhasil" />
  <AppLayout :hide-navbar="true" :hide-footer="true">
    <div class="py-16 bg-gray-50 flex items-center justify-center min-h-[70vh]">
      <div class="max-w-md w-full px-4 text-center">
        <Card class="p-10 shadow-2xl border-t-8 border-green-500 transform transition-all hover:scale-105 duration-300">
          <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
            <svg class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">TERVERIFIKASI</h2>
          <p class="text-md text-gray-600 mt-4 mb-8">Pembayaran dan keanggotaan Anda telah berhasil diverifikasi oleh sistem kami.</p>
          
          <Link :href="route('member.dashboard')">
            <Button class="w-full justify-center py-4 text-lg bg-green-600 hover:bg-green-700 border-none shadow-lg">
              Menuju Dashboard
            </Button>
          </Link>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
</script>
