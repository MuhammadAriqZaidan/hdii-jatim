<template>
  <div class="min-h-screen bg-gray-50 flex flex-col font-sans">
    <Navbar v-if="!hideNavbar" />

    <!-- Page Content -->
    <main :class="['flex-grow', !hideNavbar ? 'pb-12' : '']">
      <slot />
    </main>

    <Footer v-if="!hideFooter" />
  </div>
</template>

<script setup>
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';

defineProps({
    hideNavbar: {
        type: Boolean,
        default: false
    },
    hideFooter: {
        type: Boolean,
        default: false
    }
});
</script>
