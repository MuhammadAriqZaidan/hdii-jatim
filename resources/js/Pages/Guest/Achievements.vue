<template>
    <AuthenticatedLayout>
        <Head title="Riwayat Partisipasi - Guest HDII JATIM" />
        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Flash Message -->
                <div
                    v-if="$page.props.flash.success"
                    class="mb-6 p-4 rounded-md bg-green-50 border border-green-200"
                >
                    <p class="text-sm font-medium text-green-800">
                        {{ $page.props.flash.success }}
                    </p>
                </div>

                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2
                        class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight"
                    >
                        Riwayat Partisipasi (Event & Kegiatan)
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Lihat riwayat partisipasi Anda dalam event dan kompetisi
                        HDII Jawa Timur sebagai Guest.
                    </p>
                </div>

                <!-- Navigation Tabs -->
                <GuestNavTabs />

                <!-- Achievements Content -->
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900">
                            Pencapaian (Events)
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Box Kegiatan -->
                        <Card class="p-6">
                            <h4
                                class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"
                            >
                                Kegiatan (Sertifikasi & Edukasi)
                            </h4>
                            <div
                                v-if="filteredEvents('kegiatan').length === 0"
                                class="text-center py-8 text-gray-500 text-sm"
                            >
                                Belum ada kegiatan yang diikuti.
                            </div>
                            <ul v-else class="divide-y divide-gray-200">
                                <li
                                    v-for="item in filteredEvents('kegiatan')"
                                    :key="item.id"
                                    class="py-4 flex gap-4"
                                >
                                    <img
                                        :src="item.image_url"
                                        class="w-16 h-16 object-cover rounded-md bg-gray-100"
                                    />
                                    <div>
                                        <p
                                            class="text-sm font-bold text-[#2264EB]"
                                        >
                                            {{ item.title }}
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 mt-1 inline-flex items-center"
                                        >
                                            <svg
                                                class="w-3 h-3 mr-1"
                                                fill="currentColor"
                                                viewBox="0 0 20 20"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                    clip-rule="evenodd"
                                                ></path>
                                            </svg>
                                            {{ item.date }} &bull;
                                            {{ item.location }}
                                        </p>
                                        <div class="mt-2 flex items-center space-x-2">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase tracking-wider"
                                            >
                                                {{
                                                    item.pivot?.status || "Diikuti"
                                                }}
                                            </span>
                                            <!-- Certificate link placeholder -->
                                            <span class="text-[10px] text-gray-400 font-medium italic">Sertifikat tersedia segera</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </Card>

                        <!-- Box Kompetisi -->
                        <Card class="p-6">
                            <h4
                                class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"
                            >
                                Kompetisi (Penghargaan)
                            </h4>
                            <div
                                v-if="
                                    filteredEvents('kompetisi').length === 0
                                "
                                class="text-center py-8 text-gray-500 text-sm"
                            >
                                Belum ada kompetisi yang diikuti.
                            </div>
                            <ul v-else class="divide-y divide-gray-200">
                                <li
                                    v-for="item in filteredEvents(
                                        'kompetisi',
                                    )"
                                    :key="item.id"
                                    class="py-4 flex gap-4"
                                >
                                    <img
                                        :src="item.image_url"
                                        class="w-16 h-16 object-cover rounded-md bg-gray-100"
                                    />
                                    <div>
                                        <p
                                            class="text-sm font-bold text-[#2264EB]"
                                        >
                                            {{ item.title }}
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 mt-1 inline-flex items-center"
                                        >
                                            <svg
                                                class="w-3 h-3 mr-1"
                                                fill="currentColor"
                                                viewBox="0 0 20 20"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                    clip-rule="evenodd"
                                                ></path>
                                            </svg>
                                            {{ item.date }} &bull;
                                            {{ item.location }}
                                        </p>
                                        <div class="mt-2 flex items-center space-x-2">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase tracking-wider"
                                            >
                                                {{
                                                    item.pivot?.status || "Peserta"
                                                }}
                                            </span>
                                            <!-- Certificate link placeholder -->
                                            <span class="text-[10px] text-gray-400 font-medium italic">Sertifikat tersedia segera</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </Card>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import GuestNavTabs from "@/Components/Guest/GuestNavTabs.vue";
import Card from "@/Components/Card.vue";

const props = defineProps({
    user: Object,
});

// Filter user joined events by type
const filteredEvents = (type) => {
    if (!props.user || !props.user.events) return [];
    return props.user.events.filter((e) => e.type === type);
};
</script>
