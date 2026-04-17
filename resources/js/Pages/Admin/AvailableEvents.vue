<template>
    <AuthenticatedLayout>
        <Head title="Daftar Event - HDII JATIM" />
        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2
                        class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight"
                    >
                        Daftar Event
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Telusuri dan daftar event terbaru dari HDII Jawa Timur.
                    </p>
                </div>

                <!-- Navigation Tabs -->
                <AdminNavTabs />

                <!-- Events List -->
                <div>
                    <DashboardEvents
                        :events="availableEvents"
                        :user-events="user.events?.map((e) => e.id) || []"
                        :paymentRoute="'admin.available-events.payment'"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import AdminNavTabs from "@/Components/Admin/AdminNavTabs.vue";
import DashboardEvents from "@/Pages/Member/DashboardEvents.vue";

const props = defineProps({
    user: Object,
    availableEvents: Array,
});

// Format status SKA display string
const formatSkaStatus = (status) => {
    const map = {
        not_eligible: "Belum Layak",
        eligible: "Layak",
        applied: "Diproses",
        certified: "Tersertifikasi",
    };
    return map[status] || status;
};
</script>
