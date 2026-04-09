<template>
  <div class="mb-10 text-center">
    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
      {{ title }}
    </h2>
    <p v-if="subtitle" class="mt-4 text-lg text-gray-500">
      {{ subtitle }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  subtitle: {
    type: String,
    default: null
  }
});
</script>
