<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();
const user = computed(() => page.props.auth.user);

const tabs = computed(() => {
    const defaultTabs = [
        {
            name: "Data Diri & Profil",
            route: "member.dashboard",
            component: "Member/Dashboard",
        },
        {
            name: "Pencapaian (Events)",
            route: "member.achievements",
            component: "Member/Achievements",
        },
    ];

    if (user.value.is_pengurus) {
        defaultTabs.push({
            name: "Pencapaian Kepanitiaan",
            route: "member.committee-achievements",
            component: "Member/CommitteeAchievements",
        });
    }

    defaultTabs.push(
        {
            name: "Daftar Event",
            route: "member.events",
            component: "Member/Events",
        },
        {
            name: "Pendaftaran SKA",
            route: "member.ska",
            component: "Member/SKA",
        }
    );

    return defaultTabs;
});
</script>

<template>
    <div class="mb-8 border-b border-gray-200 overflow-x-auto scrollbar-hide">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <Link
                v-for="tab in tabs"
                :key="tab.route"
                :href="tab.route ? route(tab.route) : '#'"
                :class="[
                    $page.component === tab.component
                        ? 'border-[#2264EB] text-[#2264EB]'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors duration-200',
                ]"
            >
                {{ tab.name }}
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
