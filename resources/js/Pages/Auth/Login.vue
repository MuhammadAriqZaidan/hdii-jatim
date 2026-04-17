<template>
    <AppLayout>
        <Head title="Login Anggota" />
        <div
            class="relative bg-cover bg-center text-center border-b-[8px] border-[#2264EB]"
            style="background-image: url(&quot;/images/headers/event.jpg&quot;)"
        >
            <div
                class="absolute inset-0 bg-[#2264EB] opacity-75 mix-blend-multiply"
            ></div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 pt-32 pb-20">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    Login Anggota
                </h1>
                <p class="text-xl text-white">
                    Masuk ke dashboard HDII Jawa Timur
                </p>
            </div>
        </div>

        <div
            class="py-16 bg-gray-50 flex items-center justify-center min-h-[50vh]"
        >
            <div class="max-w-md w-full px-4">
                <Card class="p-8 shadow-xl border-t-4 border-[#2264EB]">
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

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label
                                for="email"
                                class="block text-sm font-medium text-gray-700"
                                >Email</label
                            >
                            <input
                                type="email"
                                id="email"
                                v-model="form.email"
                                required
                                autofocus
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 border"
                                placeholder="you@example.com"
                            />
                            <div
                                v-if="form.errors.email"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.email }}
                            </div>
                        </div>

                        <div class="relative">
                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-700"
                                >Password</label
                            >
                            <div class="relative mt-1">
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    id="password"
                                    v-model="form.password"
                                    required
                                    class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] py-2 px-3 pr-10 border"
                                    placeholder="••••••••"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-400 hover:text-gray-600 focus:outline-none"
                                >
                                    <svg
                                        v-if="!showPassword"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                        />
                                    </svg>
                                    <svg
                                        v-else
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"
                                        />
                                    </svg>
                                </button>
                            </div>
                            <div
                                v-if="form.errors.password"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.password }}
                            </div>
                        </div>

                        <Button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full justify-center py-3"
                        >
                            <span v-if="form.processing">Memproses...</span>
                            <span v-else>Masuk</span>
                        </Button>
                    </form>
                    <div class="mt-6 text-center text-sm text-gray-600">
                        Belum punya akun?
                        <Link
                            :href="route('register.guest')"
                            class="text-[#2264EB] font-bold hover:underline"
                            >Daftar menjadi tamu</Link
                        >
                    </div>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from "vue";
import { Head, useForm, Link, usePage } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import Card from "@/Components/Card.vue";
import Button from "@/Components/Button.vue";

const showPassword = ref(false);

const form = useForm({
    email: "",
    password: "",
});

const submit = () => {
    form.post(route("login"), {
        preserveScroll: true,
        onError: () => form.reset("password"),
    });
};
</script>
