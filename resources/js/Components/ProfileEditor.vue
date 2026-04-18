<template>
    <Card class="p-6 shadow-sm border-t-4" :class="themeClass">
        <div class="flex items-center justify-between border-b pb-6 mb-6">
            <div class="flex items-center space-x-5">
                <div class="flex-shrink-0">
                    <div class="h-16 w-16 rounded-full flex items-center justify-center text-white text-2xl font-bold uppercase shadow-sm" :class="bgThemeClass">
                        {{ user.name.substring(0, 2) }}
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ user.name }}</h1>
                    <p class="text-sm font-medium text-gray-500">{{ user.email }}</p>
                </div>
            </div>
            <Button
                v-if="!isEditing"
                @click="toggleEdit"
                type="button"
                class="bg-white !text-gray-700 border border-gray-300 hover:bg-gray-50 shadow-none px-4 py-2"
            >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Profil
            </Button>
        </div>

        <form @submit.prevent="submitProfile">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 font-bold border-b border-gray-50 pb-2">{{ user.name }}</dd>
                    <dd v-else class="mt-1">
                        <input type="text" v-model="profileForm.name" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                        <div v-if="profileForm.errors.name" class="text-red-500 text-xs mt-1">{{ profileForm.errors.name }}</div>
                    </dd>
                </div>

                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Email (Utama)</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.email }}</dd>
                </div>

                <div v-show="!isSponsor" class="sm:col-span-1 border-t border-gray-100 pt-4 sm:border-0 sm:pt-0">
                    <dt class="text-sm font-medium text-gray-500">Jenis Keanggotaan / Akses</dt>
                    <dd class="mt-1 inline-block text-sm text-gray-900 font-bold bg-blue-50 px-2 py-1 rounded border border-blue-100">{{ user.membership_type || "Administrator" }}</dd>
                </div>

                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Institusi</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.institution || "HDII Jawa Timur" }}</dd>
                    <dd v-else class="mt-1">
                        <input type="text" v-model="profileForm.institution" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="HDII Jawa Timur" />
                        <div v-if="profileForm.errors.institution" class="text-red-500 text-xs mt-1">{{ profileForm.errors.institution }}</div>
                    </dd>
                </div>

                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nomor Telepon</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.phone || "-" }}</dd>
                    <dd v-else class="mt-1">
                        <input type="text" v-model="profileForm.phone" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                        <div v-if="profileForm.errors.phone" class="text-red-500 text-xs mt-1">{{ profileForm.errors.phone }}</div>
                    </dd>
                </div>

                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Kota</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 font-semibold border-b border-gray-50 pb-2">{{ user.city || "-" }}</dd>
                    <dd v-else class="mt-1">
                        <input type="text" v-model="profileForm.city" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                        <div v-if="profileForm.errors.city" class="text-red-500 text-xs mt-1">{{ profileForm.errors.city }}</div>
                    </dd>
                </div>

                <div v-show="!isSponsor" class="sm:col-span-2 pt-4 border-t border-gray-100">
                    <dt class="text-sm font-medium text-gray-500">Pendidikan</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 border-b border-gray-50 pb-2">{{ user.education || "-" }}</dd>
                    <dd v-else class="mt-1">
                        <input type="text" v-model="profileForm.education" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                        <div v-if="profileForm.errors.education" class="text-red-500 text-xs mt-1">{{ profileForm.errors.education }}</div>
                    </dd>
                </div>

                <div v-show="!isSponsor" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Pengalaman</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100">{{ user.experience || "-" }}</dd>
                    <dd v-else class="mt-1">
                        <textarea v-model="profileForm.experience" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"></textarea>
                        <div v-if="profileForm.errors.experience" class="text-red-500 text-xs mt-1">{{ profileForm.errors.experience }}</div>
                    </dd>
                </div>

                <div v-show="!isAdmin" class="sm:col-span-2 border-t border-gray-100 pt-4">
                    <dt class="text-sm font-medium text-gray-500">Portfolio (Link)</dt>
                    <dd v-if="!isEditing" class="mt-1 text-sm">
                        <a v-if="user.portfolio_link" :href="user.portfolio_link" target="_blank" class="text-[#2264EB] hover:underline font-bold">Lihat Portfolio</a>
                        <span v-else class="text-gray-900">-</span>
                    </dd>
                    <dd v-else class="mt-1">
                        <input type="url" v-model="profileForm.portfolio_link" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="https://..." />
                        <div v-if="profileForm.errors.portfolio_link" class="text-red-500 text-xs mt-1">{{ profileForm.errors.portfolio_link }}</div>
                    </dd>
                </div>
                
                <!-- Additional Custom Fields Slot -->
                <slot name="extra-fields" :isEditing="isEditing" />

                <!-- Footer Slot -->
                <slot name="footer" :isEditing="isEditing" />

                <div v-if="isEditing" class="sm:col-span-2 pt-6 flex justify-end space-x-3">
                    <button type="button" @click="cancelEdit" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-bold rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Batal
                    </button>
                    <Button type="submit" :disabled="profileForm.processing" class="inline-flex justify-center py-2 px-4 shadow-sm text-sm font-bold">
                        <span v-if="profileForm.processing">Menyimpan...</span>
                        <span v-else>Simpan Perubahan</span>
                    </Button>
                </div>
            </dl>
        </form>
    </Card>
</template>

<script setup>
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import Card from "@/Components/Card.vue";
import Button from "@/Components/Button.vue";

const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    updateRouteName: {
        type: String,
        default: 'member.profile.update'
    }
});

const isEditing = ref(false);

const profileForm = useForm({
    name: props.user.name || '',
    institution: props.user.institution || '',
    phone: props.user.phone || '',
    city: props.user.city || '',
    education: props.user.education || '',
    experience: props.user.experience || '',
    portfolio_link: props.user.portfolio_link || ''
});

const toggleEdit = () => {
    isEditing.value = true;
};

const cancelEdit = () => {
    isEditing.value = false;
    profileForm.reset();
};

const submitProfile = () => {
    profileForm.post(route(props.updateRouteName), {
        preserveScroll: true,
        onSuccess: () => {
            isEditing.value = false;
        }
    });
};

const isAdmin = computed(() => props.user.is_admin);
const isSponsor = computed(() => props.user.is_sponsor);

const themeClass = computed(() => {
    if (isAdmin.value) return 'border-[#2264EB]'; // Consistent corporate theme across profile
    if (isSponsor.value) return 'border-[#2264EB]';
    return 'border-[#2264EB]';
});

const bgThemeClass = computed(() => {
    if (isAdmin.value) return 'bg-[#2264EB]';
    if (isSponsor.value) return 'bg-[#2264EB]';
    return 'bg-[#2264EB]';
});
</script>
