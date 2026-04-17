<template>
  <Head title="Home" />
  <AppLayout>
    <!-- Jumbotron Section -->
    <div class="relative overflow-hidden bg-cover bg-center" style="background-image: url('/images/jumbotron.jpg');">
      <!-- Blue overlay -->
      <div class="absolute inset-0 bg-[#2264EB] opacity-50 mix-blend-multiply"></div>
      
      <div class="max-w-7xl mx-auto relative z-10 px-4 sm:px-6 lg:px-8 py-32 lg:py-48 flex flex-col items-start text-left">
        <span class="text-white text-sm md:text-base tracking-[0.2em] font-medium uppercase mb-4 opacity-90">HDII JAWA TIMUR</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white tracking-tight mb-6 max-w-4xl">
          HIMPUNAN DESAINER<br />INTERIOR INDONESIA
        </h1>
        <p class="text-xl md:text-2xl text-blue-100 font-semibold mb-6 max-w-3xl">
          Membangun Masa Depan Desain Interior Indonesia
        </p>
        <p class="mt-2 text-base md:text-lg text-blue-50 sm:max-w-2xl mb-12 font-light">
          Wadah profesional desainer interior Jawa Timur &ndash; bersama berkarya, berkembang, dan menginspirasi.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-start w-full max-w-lg">
          <Link :href="route('membership.register')" class="w-full sm:w-auto">
             <button class="w-full bg-[#2264EB] text-white hover:bg-blue-800 border border-[#2264EB] px-8 py-4 rounded-md font-bold text-sm tracking-widest uppercase transition shadow-lg">
              Gabung Sekarang
            </button>
          </Link>
          <Link :href="route('about.history')" class="w-full sm:w-auto">
            <button class="w-full bg-transparent text-white hover:bg-white/10 border border-white px-8 py-4 rounded-md font-bold text-sm tracking-widest uppercase transition backdrop-blur-sm">
              Pelajari Lebih Lanjut
            </button>
          </Link>
        </div>
      </div>
    </div>

    <!-- Tentang HDII Jatim -->
    <div class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <div>
            <h4 class="text-[#2264EB] font-bold tracking-widest uppercase mb-2 text-sm">Tentang HDII Jatim</h4>
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl lg:text-5xl mb-6 leading-tight">Mewadahi Profesionalisme Desain Interior</h2>
            <p class="text-gray-600 text-lg leading-relaxed mb-8">
              HDII Jawa Timur adalah organisasi profesi desainer interior di Jawa Timur yang berkomitmen mengembangkan kapasitas anggota melalui edukasi, kompetisi, dan kolaborasi industri.
            </p>
            <Link :href="route('about.history')">
               <button class="inline-flex items-center text-[#2264EB] font-bold hover:text-blue-800 transition tracking-wide group">
                 Baca Sejarah HDII <span class="ml-2 transform group-hover:translate-x-1 transition">&rarr;</span>
               </button>
            </Link>
          </div>
          <div class="grid grid-cols-2 gap-4 md:gap-6">
            <Card class="text-center p-6 lg:p-8 border border-blue-100 shadow-lg hover:shadow-xl transition bg-white rounded-xl transform hover:-translate-y-2">
              <div class="text-4xl lg:text-5xl font-extrabold text-[#2264EB] mb-3">200+</div>
              <div class="text-xs md:text-sm font-bold tracking-wider text-gray-500 uppercase">Anggota Aktif</div>
            </Card>
            <Card class="text-center p-6 lg:p-8 border border-blue-100 shadow-lg hover:shadow-xl transition bg-white rounded-xl transform hover:-translate-y-2">
              <div class="text-4xl lg:text-5xl font-extrabold text-[#2264EB] mb-3">50+</div>
              <div class="text-xs md:text-sm font-bold tracking-wider text-gray-500 uppercase">Event Per Tahun</div>
            </Card>
            <Card class="text-center p-6 lg:p-8 border border-blue-100 shadow-lg hover:shadow-xl transition bg-white rounded-xl transform hover:-translate-y-2">
              <div class="text-4xl lg:text-5xl font-extrabold text-[#2264EB] mb-3">15+</div>
              <div class="text-xs md:text-sm font-bold tracking-wider text-gray-500 uppercase">Tahun Berdiri</div>
            </Card>
            <Card class="text-center p-6 lg:p-8 border border-blue-100 shadow-lg hover:shadow-xl transition bg-white rounded-xl transform hover:-translate-y-2">
              <div class="text-4xl lg:text-5xl font-extrabold text-[#2264EB] mb-3">100+</div>
              <div class="text-xs md:text-sm font-bold tracking-wider text-gray-500 uppercase">Proyek Kolaborasi</div>
            </Card>
          </div>
        </div>
      </div>
    </div>

    <!-- Program Unggulan -->
    <div class="py-24 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h4 class="text-[#2264EB] font-bold tracking-widest uppercase mb-2 text-sm">PROGRAM UNGGULAN</h4>
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl lg:text-5xl mb-16">Kegiatan & Inisiatif</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left max-w-6xl mx-auto">
          <Card class="w-full p-2 sm:p-4 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col h-full border border-gray-200 border-t-4 border-t-[#2264EB]">
            <span class="text-5xl lg:text-6xl font-extrabold text-gray-200 mb-6 block -ml-2">01</span>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Seminar & Workshop</h3>
            <p class="text-gray-600 flex-grow leading-relaxed">
              Program edukasi profesional untuk mengembangkan kompetensi desainer interior melalui seminar, workshop, dan pelatihan berkala.
            </p>
          </Card>
          <Card class="w-full p-2 sm:p-4 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col h-full border border-gray-200 border-t-4 border-t-[#2264EB]">
            <span class="text-5xl lg:text-6xl font-extrabold text-gray-200 mb-6 block -ml-2">02</span>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Kompetisi Desain</h3>
            <p class="text-gray-600 flex-grow leading-relaxed">
              Ajang kompetisi desain interior tingkat regional dan nasional untuk menunjukkan kreativitas dan inovasi anggota.
            </p>
          </Card>
          <Card class="w-full p-2 sm:p-4 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col h-full border border-gray-200 border-t-4 border-t-[#2264EB]">
            <span class="text-5xl lg:text-6xl font-extrabold text-gray-200 mb-6 block -ml-2">03</span>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Networking & Kolaborasi</h3>
            <p class="text-gray-600 flex-grow leading-relaxed">
              Mempertemukan desainer, arsitek, kontraktor, dan supplier dalam event networking dan pameran industri.
            </p>
          </Card>
        </div>
      </div>
    </div>

    <!-- Ajakan Pendaftaran -->
    <div class="py-24 bg-[#2264EB] text-center relative overflow-hidden">
      <!-- Decor -->
      <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white opacity-10 mix-blend-overlay"></div>
      <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-white opacity-10 mix-blend-overlay"></div>
      
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
         <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Bergabunglah dengan Kami</h2>
         <p class="text-lg md:text-xl text-blue-100 mb-10 leading-relaxed font-light">
           Jadilah bagian dari komunitas desainer interior profesional terbesar di Jawa Timur. Kembangkan karir, perluas jaringan, dan wujudkan karya terbaik Anda.
         </p>
         <Link :href="route('membership.register')">
            <button class="text-[#2264EB] bg-white px-10 py-5 rounded-md font-bold hover:bg-gray-100 transition shadow-xl uppercase tracking-widest text-sm hover:-translate-y-1 transform duration-200">
              Daftar Keanggotaan &rarr;
            </button>
         </Link>
      </div>
    </div>

    <!-- Sponsors -->
    <div class="py-24 bg-white border-t border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
         <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mb-16">Mitra Kami</h2>
         
         <div class="flex flex-col items-center gap-16">
            
            <!-- Baris 1: Platinum Sponsor (2 Besar) -->
            <div class="w-full">
              <h4 class="text-sm font-bold text-gray-400 tracking-widest uppercase mb-8">Platinum Sponsor</h4>
              <div class="flex flex-wrap justify-center gap-10 md:gap-20">
                 <component 
                    :is="sponsor.is_placeholder ? 'div' : 'a'" 
                    v-for="(sponsor, index) in platinumSponsors" 
                    :key="'plat-'+index"
                    :href="!sponsor.is_placeholder ? (sponsor.sponsor_promo_link || route('sponsor.packages')) : undefined" 
                    :target="!sponsor.is_placeholder && sponsor.sponsor_promo_link ? '_blank' : undefined"
                    class="group flex flex-col items-center"
                    :class="{'cursor-default': sponsor.is_placeholder}"
                 >
                    <img :src="sponsor.logo" :alt="sponsor.name" class="w-40 md:w-56 h-24 md:h-32 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 transform group-hover:scale-110 drop-shadow-sm group-hover:drop-shadow-md" :class="{'opacity-50': sponsor.is_placeholder}" />
                    <span class="mt-4 text-sm font-bold text-gray-800" :class="{'text-gray-400': sponsor.is_placeholder}">{{ sponsor.name }}</span>
                 </component>
              </div>
            </div>

            <!-- Baris 2: Gold Sponsor (3 Sedang) -->
            <div class="w-full">
              <h4 class="text-xs font-bold text-gray-400 tracking-widest uppercase mb-6">Gold Sponsor</h4>
              <div class="flex flex-wrap justify-center gap-8 md:gap-16">
                 <component 
                    :is="sponsor.is_placeholder ? 'div' : 'a'" 
                    v-for="(sponsor, index) in goldSponsors" 
                    :key="'gold-'+index"
                    :href="!sponsor.is_placeholder ? (sponsor.sponsor_promo_link || route('sponsor.packages')) : undefined" 
                    :target="!sponsor.is_placeholder && sponsor.sponsor_promo_link ? '_blank' : undefined"
                    class="group flex flex-col items-center"
                    :class="{'cursor-default': sponsor.is_placeholder}"
                 >
                    <img :src="sponsor.logo" :alt="sponsor.name" class="w-32 md:w-40 h-20 md:h-24 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 transform group-hover:scale-110 drop-shadow-sm group-hover:drop-shadow-md" :class="{'opacity-50': sponsor.is_placeholder}" />
                    <span class="mt-3 text-sm font-bold text-gray-700" :class="{'text-gray-400': sponsor.is_placeholder}">{{ sponsor.name }}</span>
                 </component>
              </div>
            </div>

            <!-- Baris 3: Silver Sponsor (3 Kecil) -->
            <div class="w-full">
              <h4 class="text-xs font-bold text-gray-400 tracking-widest uppercase mb-6">Silver Sponsor</h4>
              <div class="flex flex-wrap justify-center gap-6 md:gap-12">
                 <component 
                    :is="sponsor.is_placeholder ? 'div' : 'a'" 
                    v-for="(sponsor, index) in silverSponsors" 
                    :key="'silv-'+index"
                    :href="!sponsor.is_placeholder ? (sponsor.sponsor_promo_link || route('sponsor.packages')) : undefined" 
                    :target="!sponsor.is_placeholder && sponsor.sponsor_promo_link ? '_blank' : undefined"
                    class="group flex flex-col items-center"
                    :class="{'cursor-default': sponsor.is_placeholder}"
                 >
                    <img :src="sponsor.logo" :alt="sponsor.name" class="w-24 md:w-32 h-16 md:h-20 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 transform group-hover:scale-110 drop-shadow-sm group-hover:drop-shadow-md" :class="{'opacity-50': sponsor.is_placeholder}" />
                    <span class="mt-2 text-xs font-bold text-gray-600" :class="{'text-gray-400': sponsor.is_placeholder}">{{ sponsor.name }}</span>
                 </component>
              </div>
            </div>

         </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import { Head, Link } from '@inertiajs/vue3';
import { BuildingStorefrontIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    sponsors: {
        type: Object,
        default: () => ({ platinum: [], gold: [], silver: [] })
    }
});

// Create a generic placeholder object
const createPlaceholder = () => ({
    name: 'Your Brand Here',
    logo: 'https://placehold.co/400x200/F3F4F6/9CA3AF?font=montserrat&text=YOUR+LOGO',
    sponsor_promo_link: null,
    is_placeholder: true
});

// Format real sponsor data to standard format
const formatSponsor = (sponsor) => ({
    name: sponsor.company_name || sponsor.name,
    logo: sponsor.sponsor_logo_url || createPlaceholder().logo,
    sponsor_promo_link: sponsor.sponsor_promo_link,
    is_placeholder: false
});

// Pad an array with placeholders until it reaches the minLength
const padSponsors = (arr, minLength) => {
    const formatted = (arr || []).map(formatSponsor);
    const needed = Math.max(0, minLength - formatted.length);
    for (let i = 0; i < needed; i++) {
        formatted.push(createPlaceholder());
    }
    return formatted;
};

// Computed properties with minimum slots guarantee
const platinumSponsors = computed(() => padSponsors(props.sponsors?.platinum, 2));
const goldSponsors = computed(() => padSponsors(props.sponsors?.gold, 3));
const silverSponsors = computed(() => padSponsors(props.sponsors?.silver, 3));

</script>
