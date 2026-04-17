<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="mb-8 border-b border-gray-200 overflow-x-auto scrollbar-hide">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link 
                :href="route('guest.dashboard')"
                :class="[$page.component === 'Guest/Dashboard' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200']"
            >
                Data Diri & Profil
            </Link>
            <Link 
                :href="route('guest.achievements')"
                :class="[$page.component === 'Guest/Achievements' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200']"
            >
                Pencapaian Event
            </Link>
            <Link 
                :href="route('guest.events')"
                :class="[$page.component === 'Guest/Events' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200']"
            >
                Daftar Event
            </Link>
        </nav>
    </div>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
