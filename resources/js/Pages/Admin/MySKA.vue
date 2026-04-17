<template>
    <AuthenticatedLayout>
        <Head title="Pendaftaran SKA - HDII JATIM" />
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
                        Pendaftaran SKA
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Ajukan Sertifikat Keahlian (SKA) Anda di sini setelah
                        memenuhi persyaratan.
                    </p>
                </div>

                <!-- Navigation Tabs -->
                <AdminNavTabs />

                <!-- SKA Registration Content -->
                <div class="max-w-3xl mx-auto">
                    <Card class="p-8">
                        <div class="flex items-center mb-6 border-b pb-4">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <svg
                                    class="w-8 h-8 text-[#2264EB]"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    ></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">
                                    Sertifikat Keahlian (SKA)
                                </h2>
                                <p class="text-sm text-gray-500">
                                    Area pengajuan perizinan dan lisensi praktik
                                    profesional HDII.
                                </p>
                            </div>
                        </div>

                        <!-- ALREADY CERTIFIED / APPLIED -->
                        <div
                            v-if="user.ska_status === 'certified'"
                            class="text-center py-8"
                        >
                            <div
                                class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4"
                            >
                                <svg
                                    class="h-8 w-8 text-green-600"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"
                                    ></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-gray-900">
                                Anda telah tersertifikasi SKA!
                            </h3>
                        </div>

                        <div
                            v-else-if="user.ska_status === 'applied'"
                            class="text-center py-8"
                        >
                            <div
                                class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-4"
                            >
                                <svg
                                    class="h-8 w-8 text-yellow-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-gray-900">
                                Pendaftaran SKA sedang diproses
                            </h3>
                            <p class="text-gray-500 mt-2">
                                Pendaftaran Anda dilakukan pada:
                                {{
                                    new Date(
                                        user.ska_application_date,
                                    ).toLocaleDateString()
                                }}. Tim kami sedang memverifikasi dokumen Anda.
                            </p>
                        </div>

                        <!-- NOT ELIGIBLE -->
                        <div
                            v-else-if="!is_eligible"
                            class="text-center py-8 bg-gray-50 rounded-lg border border-gray-200"
                        >
                            <div
                                class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gray-200 mb-4"
                            >
                                <svg
                                    class="h-6 w-6 text-gray-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    ></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-700">
                                Belum Memenuhi Syarat
                            </h3>
                            <p
                                class="text-sm text-gray-500 mt-2 mb-4 max-w-md mx-auto"
                            >
                                Untuk dapat mengajukan SKA, Anda harus tergabung
                                / mengikuti secara aktif
                                <strong
                                    >minimal 5 Event
                                    (Kegiatan/Kompetisi)</strong
                                >
                                yang diselenggarakan oleh HDII Jawa Timur.
                            </p>
                            <div
                                class="bg-blue-50 text-blue-800 text-sm py-2 px-4 rounded-full inline-block font-semibold"
                            >
                                Event yang diikuti: {{ eventsCount }} / 5
                            </div>
                        </div>

                        <!-- ELIGIBLE & READY TO APPLY -->
                        <div v-else class="py-4">
                            <div
                                class="bg-green-50 border-l-4 border-green-500 p-4 mb-6"
                            >
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg
                                            class="h-5 w-5 text-green-400"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p
                                            class="text-sm text-green-700 font-medium"
                                        >
                                            Selamat! Anda telah memenuhi syarat
                                            administratif untuk mendaftar SKA.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <form @submit.prevent="submitSka">
                                <div class="mb-6">
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                        >Upload Dokumen Pendukung (CV,
                                        Portfolio, KTP dijadiakan 1 file
                                        PDF)</label
                                    >
                                    <div
                                        class="border-2 border-dashed border-gray-300 rounded-lg px-6 py-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer"
                                    >
                                        <input
                                            type="file"
                                            id="ska_document"
                                            ref="fileInput"
                                            @change="handleFileDrop"
                                            accept=".pdf"
                                            class="hidden"
                                        />
                                        <label
                                            for="ska_document"
                                            class="cursor-pointer"
                                        >
                                            <svg
                                                class="mx-auto h-12 w-12 text-gray-400 mb-3"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                                ></path>
                                            </svg>
                                            <span
                                                class="text-sm font-medium text-[#2264EB] hover:text-blue-500"
                                                >Pilih file PDF</span
                                            >
                                            atau drag & drop ke sini
                                            <p
                                                class="text-xs text-gray-500 mt-1"
                                            >
                                                Maksimal ukuran: 2MB
                                            </p>
                                        </label>
                                    </div>
                                    <!-- File Name Indicator -->
                                    <div
                                        v-if="skaForm.ska_document"
                                        class="mt-2 text-sm font-medium text-gray-800 flex items-center"
                                    >
                                        <svg
                                            class="w-4 h-4 mr-2 text-green-500"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        {{ skaForm.ska_document.name }}
                                    </div>
                                    <div
                                        v-if="skaForm.errors.ska_document"
                                        class="text-red-500 text-xs mt-1"
                                    >
                                        {{ skaForm.errors.ska_document }}
                                    </div>
                                </div>

                                <Button
                                    type="submit"
                                    :disabled="skaForm.processing"
                                    class="w-full text-lg py-3"
                                >
                                    <span v-if="skaForm.processing"
                                        >Sedang Mengirim...</span
                                    >
                                    <span v-else>Kirim Permohonan SKA</span>
                                </Button>
                            </form>
                        </div>
                    </Card>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import AdminNavTabs from "@/Components/Admin/AdminNavTabs.vue";
import Card from "@/Components/Card.vue";
import Button from "@/Components/Button.vue";

const props = defineProps({
    user: Object,
    is_eligible: Boolean,
    eventsCount: Number,
});

// SKA Application Form
const fileInput = ref(null);
const skaForm = useForm({
    ska_document: null,
});

const handleFileDrop = (e) => {
    skaForm.ska_document = e.target.files[0];
};

const submitSka = () => {
    skaForm.post(route("admin.ska.apply"), {
        preserveScroll: true,
        onSuccess: () => {
            skaForm.reset();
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
