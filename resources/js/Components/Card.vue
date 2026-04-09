<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 transition-transform duration-300 hover:shadow-lg hover:-translate-y-1 flex flex-col h-full w-full">
    <slot name="image" />
    <div class="p-6 flex flex-col flex-grow w-full h-full">
      <slot />
    </div>
  </div>
</template>
