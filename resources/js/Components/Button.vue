<template>
  <component
    :is="href ? 'a' : 'button'"
    :href="href"
    :type="href ? undefined : type"
    class="inline-flex items-center justify-center px-4 py-2 bg-[#2264EB] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-[#2264EB] focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm"
  >
    <slot />
  </component>
</template>

<script setup>
defineProps({
  type: {
    type: String,
    default: 'button',
  },
  href: {
    type: String,
    default: null,
  }
});
</script>
