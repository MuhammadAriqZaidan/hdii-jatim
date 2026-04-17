<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <div class="mb-8 border-b border-gray-200 overflow-x-auto scrollbar-hide">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link
                :href="route('admin.dashboard')"
                :class="[
                    $page.component === 'Admin/Dashboard'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-bold transition-colors duration-200',
                ]"
            >
                Data Diri & Profil Admin
            </Link>
            <Link
                :href="route('admin.registrants')"
                :class="[
                    $page.component === 'Admin/Registrants' || $page.component === 'Admin/RegistrantDetail' || $page.component === 'Admin/Members'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Data Pendaftar & Keanggotaan
            </Link>
            <Link
                :href="route('admin.events')"
                :class="[
                    $page.component.startsWith('Admin/Events')
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Data Event
            </Link>
            <Link
                :href="route('admin.users')"
                :class="[
                    $page.component === 'Admin/Users' || $page.component === 'Admin/UserDetail'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Data Akun
            </Link>
            <Link
                :href="route('admin.sponsors')"
                :class="[
                    $page.component === 'Admin/Sponsors'
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                Data Sponsor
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
