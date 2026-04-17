<template>
    <AppLayout>
        <Head title="Pendaftaran Tamu" />
        <div
            class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]"
            style="background-image: url(&quot;/images/headers/event.jpg&quot;)"
        >
            <div
                class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"
            ></div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    Pendaftaran Tamu (Umum)
                </h1>
                <p class="text-xl text-white">
                    Daftar akun untuk mengikuti kegiatan HDII Jawa Timur
                </p>
            </div>
        </div>

        <div class="py-16 bg-gray-50 flex items-center justify-center min-h-[50vh]">
            <div class="max-w-xl w-full px-4">
                <Card class="p-8 shadow-xl border-t-4 border-[#2264EB]">
                    <div class="mb-8 text-center">
                        <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
                        <p class="text-gray-600 mt-2">Lengkapi data diri Anda di bawah ini</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    id="name"
                                    v-model="form.name"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="Nama Lengkap"
                                />
                                <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    v-model="form.email"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="you@example.com"
                                />
                                <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Nomor HP <span class="text-red-500">*</span></label>
                                <input
                                    type="tel"
                                    id="phone"
                                    v-model="form.phone"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="08123456789"
                                />
                                <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</div>
                            </div>

                            <div>
                                <label for="institution" class="block text-sm font-medium text-gray-700">Institusi <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    id="institution"
                                    v-model="form.institution"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="Misal: Umum / Nama Perusahaan"
                                />
                                <div v-if="form.errors.institution" class="text-red-500 text-xs mt-1">{{ form.errors.institution }}</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                                <input
                                    type="password"
                                    id="password"
                                    v-model="form.password"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="••••••••"
                                />
                                <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                    placeholder="••••••••"
                                />
                            </div>
                        </div>

                        <div class="pt-4">
                            <Button
                                type="submit"
                                :disabled="form.processing"
                                class="w-full justify-center py-3 text-base"
                            >
                                <span v-if="form.processing">Mendaftarkan...</span>
                                <span v-else>Daftar Sekarang</span>
                            </Button>
                        </div>
                    </form>

                    <div class="mt-6 text-center text-sm text-gray-600">
                        Sudah punya akun?
                        <Link
                            :href="route('login')"
                            class="text-[#2264EB] font-bold hover:underline"
                            >Masuk di sini</Link
                        >
                    </div>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head, useForm, Link } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import Card from "@/Components/Card.vue";
import Button from "@/Components/Button.vue";

const form = useForm({
    name: "",
    email: "",
    phone: "",
    institution: "",
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post(route("register.guest.submit"), {
        preserveScroll: true,
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>
