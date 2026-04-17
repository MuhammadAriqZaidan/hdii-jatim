<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <div class="mb-8 border-b border-gray-200 overflow-x-auto scrollbar-hide">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link
                :href="route('sponsor.dashboard')"
                :class="[
                    $page.component === 'Sponsor/Dashboard'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Data Perusahaan & Profil
            </Link>
            <Link
                :href="route('sponsor.packages')"
                :class="[
                    $page.component === 'Sponsor/Packages'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Paket Sponsor
            </Link>
            <Link
                :href="route('sponsor.events')"
                :class="[
                    $page.component === 'Sponsor/Events' || $page.url.startsWith('/sponsor/events/')
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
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
