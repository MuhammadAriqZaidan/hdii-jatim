<template>
  <div class="min-h-screen bg-gray-50 flex flex-col font-sans">
    <Navbar />

    <!-- Page Content -->
    <main class="flex-grow pb-12">
      <slot />
    </main>

    <Footer />
  </div>
</template>

<script setup>
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
</script>
