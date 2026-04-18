<template>
    <AuthenticatedLayout>
        <Head title="Profil Member - HDII JATIM" />
        <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header Dashboard -->
                <div class="mb-8">
                    <h2
                        class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight"
                    >
                        Selamat datang, {{ user.name.split(" ")[0] }}!
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Kelola data diri, pencapaian, dan sertifikasi Anda di
                        sini.
                    </p>
                </div>
<!-- Profile Detail Section -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <ProfileEditor class="col-span-1 lg:col-span-2" :user="user" updateRouteName="member.profile.update" />

                    <!-- Status Card -->
                    <Card
                        :class="[
                            'col-span-1 p-6 shadow-sm border-t-4',
                            statusCardBorderColor,
                        ]"
                    >
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            Status & Keanggotaan
                        </h3>
                        <div class="space-y-4">
                            <!-- Status Badge Dinamis -->
                            <div
                                :class="[
                                    'flex items-start p-4 rounded-xl border',
                                    statusBadgeClass,
                                ]"
                            >
                                <div class="flex-shrink-0 mt-0.5 mr-3">
                                    <!-- Icon Unpaid -->
                                    <svg
                                        v-if="memberStatus === 'unpaid'"
                                        class="w-5 h-5"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <!-- Icon Paid (loading/clock) -->
                                    <svg
                                        v-else-if="memberStatus === 'paid'"
                                        class="w-5 h-5"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <!-- Icon Verified (checkmark) -->
                                    <svg
                                        v-else
                                        class="w-5 h-5"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-sm font-semibold leading-snug"
                                    >
                                        {{ statusText }}
                                    </p>
                                    <p
                                        v-if="memberStatus === 'verified'"
                                        :title="user.member_number"
                                        class="mt-1.5 text-[10px] sm:text-xs font-mono font-bold tracking-wider bg-white/60 px-2 py-1 rounded-md block truncate max-w-full"
                                    >
                                        {{ user.member_number }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 border-t pt-4">
                                <h4
                                    class="text-sm font-bold text-gray-700 mb-2"
                                >
                                    Syarat Pengajuan SKA
                                </h4>
                                <div
                                    class="flex justify-between items-end mb-2"
                                >
                                    <span
                                        class="text-xs font-semibold text-gray-500"
                                        >Progres Event:</span
                                    >
                                    <span
                                        class="text-sm font-bold text-[#2264EB]"
                                        >{{ eventsCount }} / 5</span
                                    >
                                </div>
                                <div
                                    class="w-full bg-gray-200 rounded-full h-2.5"
                                >
                                    <div
                                        class="bg-[#2264EB] h-2.5 rounded-full transition-all duration-500"
                                        :style="{
                                            width:
                                                Math.min(
                                                    (eventsCount / 5) * 100,
                                                    100,
                                                ) + '%',
                                        }"
                                    ></div>
                                </div>
                                <p
                                    class="text-xs text-gray-500 mt-2"
                                    v-if="!is_eligible"
                                >
                                    Ikuti {{ 5 - eventsCount }} event lagi untuk
                                    mulai mendaftar SKA.
                                </p>
                                <p
                                    class="text-xs text-green-600 mt-2 font-bold flex items-center"
                                    v-else
                                >
                                    <svg
                                        class="w-4 h-4 mr-1"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                    Anda memenuhi syarat mendaftar SKA!
                                </p>
                            </div>
                        </div>
                    </Card>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Card from "@/Components/Card.vue";
import ProfileEditor from "@/Components/ProfileEditor.vue";

const props = defineProps({
    user: Object,
    is_eligible: Boolean,
    eventsCount: Number,
});

// ── Status Keanggotaan ────────────────────────────────────────────────────────
// Verified  : is_paid = true  AND member_number != null  (admin sudah verifikasi)
// Paid      : is_paid = true  AND member_number = null   (menunggu verifikasi)
// Unpaid    : is_paid = false                            (belum bayar)

const memberStatus = computed(() => {
    if (props.user.is_paid && props.user.member_number) return "verified";
    if (props.user.is_paid) return "paid";
    return "unpaid";
});

const statusText = computed(() => {
    if (memberStatus.value === "verified") return "Terverifikasi";
    if (memberStatus.value === "paid") return "Sedang dalam proses verifikasi";
    return "Belum melakukan pembayaran";
});

const statusBadgeClass = computed(() => {
    if (memberStatus.value === "verified")
        return "bg-green-50 border-green-200 text-green-800";
    if (memberStatus.value === "paid")
        return "bg-amber-50 border-amber-200 text-amber-800";
    return "bg-red-50 border-red-200 text-red-700";
});

const statusCardBorderColor = computed(() => {
    if (memberStatus.value === "verified") return "border-green-500";
    if (memberStatus.value === "paid") return "border-amber-400";
    return "border-red-400";
});
// ─────────────────────────────────────────────────────────────────────────────

// ─────────────────────────────────────────────────────────────────────────────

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
