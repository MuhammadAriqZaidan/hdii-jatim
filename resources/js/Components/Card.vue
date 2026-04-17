<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-lg flex flex-col">
    <slot name="image" />
    <div class="p-6 flex flex-col flex-grow">
      <slot />
    </div>
  </div>
</template>
