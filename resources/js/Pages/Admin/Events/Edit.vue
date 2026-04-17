<template>
  <AuthenticatedLayout>
    <Head title="Edit Event" />
    <div class="py-12 bg-gray-50 min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
          <Link :href="route('admin.events')" class="inline-flex items-center text-sm font-bold text-[#2264EB] hover:text-blue-800 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar Event
          </Link>
          <h2 class="mt-4 text-3xl font-extrabold text-gray-900 tracking-tight">Edit Event: {{ event.title }}</h2>
          <p class="mt-2 text-sm text-gray-600">Perbarui informasi event di bawah ini. Kosongkan gambar jika tidak ingin diubah.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
          <Card class="p-8 shadow-xl border-t-4 border-[#2264EB] rounded-2xl">
            <div v-if="$page.props.flash && $page.props.flash.success" class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm font-bold">
               {{ $page.props.flash.success }}
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              
              <!-- Title -->
              <div class="md:col-span-2">
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Judul Event</label>
                <input 
                  type="text" 
                  v-model="form.title"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 font-bold bg-gray-50 transition-all focus:bg-white"
                  required
                />
                <div v-if="form.errors.title" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.title }}</div>
              </div>

              <!-- Type -->
              <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tipe Event</label>
                <select 
                  v-model="form.type"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 font-semibold bg-gray-50"
                  required
                >
                  <option value="kegiatan">Kegiatan (Seminar/Workshop)</option>
                  <option value="kompetisi">Kompetisi (Lomba)</option>
                </select>
                <div v-if="form.errors.type" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.type }}</div>
              </div>

              <!-- Date -->
              <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Event</label>
                <input 
                  type="date" 
                  v-model="form.date"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 bg-gray-50 font-semibold"
                  required
                />
                <div v-if="form.errors.date" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.date }}</div>
              </div>

              <!-- Location -->
              <div class="md:col-span-2">
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Lokasi</label>
                <input 
                  type="text" 
                  v-model="form.location"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 bg-gray-50"
                />
                <div v-if="form.errors.location" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.location }}</div>
              </div>

              <!-- Price -->
              <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Harga (Rp)</label>
                <div class="relative">
                  <span class="absolute left-4 top-4 text-gray-400 font-bold">Rp</span>
                  <input 
                    type="number" 
                    v-model="form.price"
                    class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 pl-12 bg-gray-50 font-bold"
                    required
                  />
                </div>
                <div v-if="form.errors.price" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.price }}</div>
              </div>

              <!-- Max Participants -->
              <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kuota Peserta</label>
                <input 
                  type="number" 
                  v-model="form.max_participants"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 bg-gray-50 font-bold"
                />
                <div v-if="form.errors.max_participants" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.max_participants }}</div>
              </div>

              <!-- Description -->
              <div class="md:col-span-2">
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Lengkap</label>
                <textarea 
                  v-model="form.description"
                  rows="5"
                  class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-4 bg-gray-50 transition-all focus:bg-white"
                ></textarea>
                <div v-if="form.errors.description" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.description }}</div>
              </div>

              <!-- Current Image -->
              <div v-if="event.image_url && !imagePreview" class="md:col-span-2">
                 <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Gambar Saat Ini</label>
                 <div class="relative inline-block rounded-xl overflow-hidden border border-gray-200 group">
                    <img :src="event.image_url" class="h-48 w-auto object-cover" />
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                       <p class="text-white text-xs font-bold">Image Active</p>
                    </div>
                 </div>
              </div>

              <!-- Image Upload -->
              <div class="md:col-span-2">
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Ganti Gambar Event (Opsional)</label>
                <div 
                  class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-xl transition-all duration-300 cursor-pointer"
                  :class="[
                    isDragging 
                      ? 'border-[#2264EB] bg-blue-50 scale-[1.01] shadow-inner' 
                      : 'border-gray-300 bg-gray-50/50 hover:border-[#2264EB]'
                  ]"
                  @click="$refs.fileInput.click()"
                  @dragover.prevent="handleDragOver"
                  @dragleave.prevent="handleDragLeave"
                  @drop.prevent="handleDrop"
                >
                  <div class="space-y-1 text-center">
                    <svg 
                      class="mx-auto h-12 w-12 transition-colors duration-300" 
                      :class="isDragging ? 'text-[#2264EB]' : 'text-gray-400'"
                      stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true"
                    >
                      <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                      <span class="relative cursor-pointer rounded-md font-bold text-[#2264EB] hover:text-blue-500">
                        {{ isDragging ? 'Lepaskan gambar di sini' : 'Upload berkas baru' }}
                      </span>
                      <p v-if="!isDragging" class="pl-1 text-gray-500"> atau drag and drop</p>
                    </div>
                    <div v-if="imagePreview" class="mt-4 ring-2 ring-[#2264EB] rounded-lg overflow-hidden inline-block shadow-lg">
                        <img :src="imagePreview" class="h-32 w-auto object-cover" />
                    </div>
                  </div>
                  <input ref="fileInput" type="file" class="hidden" @change="handleFileChange" accept="image/*" />
                </div>
                <div v-if="form.errors.image" class="text-red-500 text-xs mt-2 font-bold">{{ form.errors.image }}</div>
              </div>

            </div>

            <div class="mt-10 pt-8 border-t border-gray-100 flex justify-end space-x-4">
              <Link 
                :href="route('admin.events')" 
                class="inline-flex items-center px-6 py-3 border border-gray-300 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-all"
              >
                Batal
              </Link>
              <Button 
                type="submit" 
                class="px-10 py-3 bg-[#2264EB] hover:bg-blue-700 text-white font-black"
                :disabled="form.processing"
              >
                {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
              </Button>
            </div>
          </Card>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    event: Object,
});

const form = useForm({
    _method: 'PUT', // Needed for multipart/form-data PUT request in Laravel
    title: props.event.title,
    type: props.event.type,
    date: props.event.date,
    location: props.event.location,
    description: props.event.description,
    price: props.event.price,
    max_participants: props.event.max_participants,
    image: null,
});

const imagePreview = ref(null);
const isDragging = ref(false);

const handleDragOver = () => {
    isDragging.value = true;
};

const handleDragLeave = () => {
    isDragging.value = false;
};

const handleDrop = (e) => {
    isDragging.value = false;
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        processFile(file);
    }
};

const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        processFile(file);
    }
};

const processFile = (file) => {
    form.image = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

const submit = () => {
    // using POST with _method trick for file uploads on update
    form.post(route('admin.events.update', props.event.id), {
        forceFormData: true,
        onSuccess: () => {
            // Inertia will handle redirect
        },
    });
};
</script>
