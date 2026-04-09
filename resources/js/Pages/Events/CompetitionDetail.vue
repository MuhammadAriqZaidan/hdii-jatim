<template>
  <AppLayout>
    <!-- Navbar Background Block -->
    <div class="bg-[#2264EB] h-24 md:h-32 w-full border-b-[8px] border-blue-700"></div>
    
    <div v-if="event" class="pt-8 md:pt-12 pb-16 bg-white min-h-screen">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-8">
          <Link href="/events/competitions" class="inline-flex items-center justify-center px-6 py-3 border-2 border-[#2264EB] bg-[#2264EB] text-white font-bold rounded-lg hover:bg-transparent hover:text-[#2264EB] transition-all duration-300 gap-2 group">
             <span class="transform group-hover:-translate-x-1 transition">&larr;</span> Kembali ke Kalender Kompetisi
          </Link>
        </div>
        
        <!-- Header & Image -->
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">{{ event.title }}</h1>
        
        <div class="flex flex-wrap items-center gap-6 text-gray-600 mb-8 border-b border-gray-100 pb-6">
          <div class="flex items-center gap-2">
            <span class="font-bold text-gray-800">📅 Tanggal:</span>
            <span>{{ event.date }}</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="font-bold text-gray-800">📍 Tempat:</span>
            <span>{{ event.location }}</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">🏆 Kompetisi</span>
          </div>
        </div>

        <div class="rounded-xl overflow-hidden mb-12 shadow-lg border border-gray-100 bg-gray-50 aspect-video flex items-center justify-center">
          <img :src="event.image" :alt="event.title" class="w-full h-full object-cover" />
        </div>
        
        <!-- Content -->
        <article class="prose prose-lg px-2 max-w-none text-gray-700 leading-relaxed space-y-6">
          <p class="text-xl font-medium text-gray-800">{{ event.longDesc }}</p>
          
          <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mt-8 mb-6">
             <h3 class="font-bold text-gray-900 text-lg mb-3">📝 Syarat & Ketentuan Umum:</h3>
             <ul class="list-disc pl-5 space-y-2 text-sm">
                <li>Terbuka untuk desainer interior profesional, mahasiswa, maupun umum (sesuai kategori kompetisi).</li>
                <li>Setiap desain harus menyertakan konsep orisinal, gambar kerja detail, dan visualisasi 3D rendering.</li>
                <li>Format karya harus dikumpulkan melalui panel digital A2 dengan spesifikasi teknis tinggi (minimal resolusi 300dpi).</li>
                <li>Pemenang akan mempresentasikan langsung hasil karyanya di hadapan juri di acara final.</li>
             </ul>
          </div>
          
          <p>Buktikan kemampuan Anda di ajang prestise ini! Karya yang masuk akan dinilai oleh panel juri kehormatan yang terdiri dari akademisi senior, desainer papan atas tingkat nasional, serta perwakilan dari industri konstruksi terkait.</p>
        </article>
      </div>
    </div>
    <div v-else class="pt-40 pb-20 text-center min-h-screen bg-gray-50 flex flex-col justify-center items-center">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Event tidak ditemukan.</h2>
      <Link href="/events/competitions" class="text-white bg-[#2264EB] px-6 py-3 rounded-md hover:bg-blue-800 transition">
        Kembali ke Kalender
      </Link>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  slug: String
});

const competitions = [
  {
    title: "HDII Design Award 2026",
    slug: "hdii-design-award-2026",
    date: "1-30 Juni 2026",
    location: "Online",
    image: "/images/kompetisi/hdii_award.jpg",
    longDesc: "Kompetisi bergengsi tahunan yang diadakan oleh HDII untuk menemukan karya desain interior terbaik dari seluruh Indonesia. Pendaftaran dibuka mulai 1 Mei 2026. Kategori prestise ini meliputi Hunian, Area Komersial, Fasilitas Publik, serta Ruang Residensial Mikro."
  },
  {
    title: "Lomba Desain Interior Muda",
    slug: "lomba-desain-interior-muda",
    date: "15 Juli 2026",
    location: "Surabaya",
    image: "/images/kompetisi/lomba_muda.jpg",
    longDesc: "Khusus untuk desainer di bawah 30 tahun. Tema: 'Hunian Minimalis Modern'. Membuka ruang eksplorasi desain ruangan dengan footprint terbatas. Peserta wajib mengirimkan portofolio, moodboard komprehensif, dan gambar kerja sebelum batas waktu pengumpulan."
  },
  {
    title: "Inovasi Desain Ramah Lingkungan",
    slug: "inovasi-desain-ramah-lingkungan",
    date: "20 Agustus 2026",
    location: "Virtual",
    image: "/images/kompetisi/inovasi_lingkungan.jpg",
    longDesc: "Kompetisi hijau yang secara spesifik mengutamakan penggunaan material daur ulang, minim emisi (low VOCs), dan memanfaatkan cahaya alami untuk mendukung efisiensi operasional. Pemenang akan mendapatkan fasilitas pembinaan berkelanjutan dari biro desain ternama."
  }
];

const event = computed(() => competitions.find(a => a.slug === props.slug));
</script>
