<template>
    <AuthenticatedLayout>
        <Head title="Profil Member - HDII JATIM" />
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
                <div
                    v-if="$page.props.flash.error"
                    class="mb-6 p-4 rounded-md bg-red-50 border border-red-200"
                >
                    <p class="text-sm font-medium text-red-800">
                        {{ $page.props.flash.error }}
                    </p>
                </div>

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

                <!-- Navigation Tabs -->
                <MemberTabs />

                <!-- Profile Detail Section -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <Card
                        class="col-span-1 lg:col-span-2 p-6 shadow-sm border-t-4 border-[#2264EB]"
                    >
                        <div
                            class="flex items-center justify-between border-b pb-6 mb-6"
                        >
                            <div class="flex items-center space-x-5">
                                <div class="flex-shrink-0">
                                    <div
                                        class="h-16 w-16 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-2xl font-bold uppercase"
                                    >
                                        {{ user.name.substring(0, 2) }}
                                    </div>
                                </div>
                                <div>
                                    <h1
                                        class="text-2xl font-bold text-gray-900"
                                    >
                                        {{ user.name }}
                                    </h1>
                                    <p
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        {{ user.email }}
                                    </p>
                                </div>
                            </div>
                            <Button
                                v-if="!isEditing"
                                @click="toggleEdit"
                                type="button"
                                class="bg-white !text-gray-700 border border-gray-300 hover:bg-gray-50 shadow-none px-4 py-2"
                            >
                                <svg
                                    class="w-4 h-4 mr-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    ></path>
                                </svg>
                                Edit Profil
                            </Button>
                        </div>

                        <form @submit.prevent="submitProfile">
                            <dl
                                class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2"
                            >
                                <div class="sm:col-span-1">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Nama Lengkap
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900 font-semibold"
                                    >
                                        {{ user.name }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="text"
                                            v-model="profileForm.name"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        />
                                        <div
                                            v-if="profileForm.errors.name"
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.name }}
                                        </div>
                                    </dd>
                                </div>

                                <div class="sm:col-span-1">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Email (Permanen)
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-500">
                                        {{ user.email }}
                                    </dd>
                                </div>

                                <div
                                    class="sm:col-span-1 border-t border-gray-100 pt-4 sm:border-0 sm:pt-0"
                                >
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Jenis Keanggotaan
                                    </dt>
                                    <dd
                                        class="mt-1 text-sm text-gray-900 font-semibold"
                                    >
                                        {{
                                            user.membership_type ||
                                            "Belum diatur"
                                        }}
                                    </dd>
                                </div>

                                <div class="sm:col-span-1">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Institusi
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900"
                                    >
                                        {{ user.institution || "-" }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="text"
                                            v-model="profileForm.institution"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        />
                                        <div
                                            v-if="
                                                profileForm.errors.institution
                                            "
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.institution }}
                                        </div>
                                    </dd>
                                </div>

                                <div class="sm:col-span-1">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Nomor Telepon
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900"
                                    >
                                        {{ user.phone || "-" }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="text"
                                            v-model="profileForm.phone"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        />
                                        <div
                                            v-if="profileForm.errors.phone"
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.phone }}
                                        </div>
                                    </dd>
                                </div>

                                <div class="sm:col-span-1">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Kota
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900"
                                    >
                                        {{ user.city || "-" }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="text"
                                            v-model="profileForm.city"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        />
                                        <div
                                            v-if="profileForm.errors.city"
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.city }}
                                        </div>
                                    </dd>
                                </div>

                                <div
                                    class="sm:col-span-2 pt-4 border-t border-gray-100"
                                >
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Pendidikan
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900"
                                    >
                                        {{ user.education || "-" }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="text"
                                            v-model="profileForm.education"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        />
                                        <div
                                            v-if="profileForm.errors.education"
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.education }}
                                        </div>
                                    </dd>
                                </div>

                                <div class="sm:col-span-2">
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Pengalaman
                                    </dt>
                                    <dd
                                        v-if="!isEditing"
                                        class="mt-1 text-sm text-gray-900"
                                    >
                                        {{ user.experience || "-" }}
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <textarea
                                            v-model="profileForm.experience"
                                            rows="3"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                        ></textarea>
                                        <div
                                            v-if="profileForm.errors.experience"
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{ profileForm.errors.experience }}
                                        </div>
                                    </dd>
                                </div>

                                <div
                                    class="sm:col-span-2 border-t border-gray-100 pt-4"
                                >
                                    <dt
                                        class="text-sm font-medium text-gray-500"
                                    >
                                        Portfolio (Link)
                                    </dt>
                                    <dd v-if="!isEditing" class="mt-1 text-sm">
                                        <a
                                            v-if="user.portfolio_link"
                                            :href="user.portfolio_link"
                                            target="_blank"
                                            class="text-[#2264EB] hover:underline"
                                            >Lihat Portfolio</a
                                        >
                                        <span v-else class="text-gray-900"
                                            >-</span
                                        >
                                    </dd>
                                    <dd v-else class="mt-1">
                                        <input
                                            type="url"
                                            v-model="profileForm.portfolio_link"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"
                                            placeholder="https://..."
                                        />
                                        <div
                                            v-if="
                                                profileForm.errors
                                                    .portfolio_link
                                            "
                                            class="text-red-500 text-xs mt-1"
                                        >
                                            {{
                                                profileForm.errors
                                                    .portfolio_link
                                            }}
                                        </div>
                                    </dd>
                                </div>

                                <!-- Action Buttons -->
                                <div
                                    v-if="isEditing"
                                    class="sm:col-span-2 pt-6 flex justify-end space-x-3"
                                >
                                    <button
                                        type="button"
                                        @click="cancelEdit"
                                        class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2264EB]"
                                    >
                                        Batal
                                    </button>
                                    <Button
                                        type="submit"
                                        :disabled="profileForm.processing"
                                        class="inline-flex justify-center py-2 px-4 shadow-sm text-sm font-medium"
                                    >
                                        <span v-if="profileForm.processing"
                                            >Menyimpan...</span
                                        >
                                        <span v-else>Simpan Perubahan</span>
                                    </Button>
                                </div>
                            </dl>
                        </form>
                    </Card>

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
                                        class="mt-1.5 text-xs font-mono font-bold tracking-wider bg-white/60 px-2 py-1 rounded-md inline-block"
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
import MemberTabs from "@/Components/MemberTabs.vue";
import Card from "@/Components/Card.vue";
import Button from "@/Components/Button.vue";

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

// Profile Editing Logic
const isEditing = ref(false);
const profileForm = useForm({
    name: props.user.name,
    institution: props.user.institution,
    phone: props.user.phone,
    city: props.user.city,
    education: props.user.education,
    experience: props.user.experience,
    portfolio_link: props.user.portfolio_link,
});

const toggleEdit = () => {
    isEditing.value = true;
};

const cancelEdit = () => {
    isEditing.value = false;
    profileForm.reset();
};

const submitProfile = () => {
    profileForm.post(route("member.profile.update"), {
        preserveScroll: true,
        onSuccess: () => {
            isEditing.value = false;
        },
    });
};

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
