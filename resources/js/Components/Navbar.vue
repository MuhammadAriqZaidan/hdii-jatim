<template>
  <nav :class="['fixed w-full top-0 z-50 transition-all duration-300', isScrolled ? 'bg-white shadow-md' : 'bg-transparent']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        
        <!-- Logo -->
        <div class="shrink-0 flex items-center">
          <Link :href="route('home')">
            <img src="/images/logo-hdii.png" alt="HDII Logo" :class="['h-12 w-auto transition-all duration-300', !isScrolled ? 'invert brightness-0' : '']" />
          </Link>
        </div>

        <!-- Right Side: Nav Items & Login -->
        <div class="hidden lg:flex lg:items-center lg:ml-auto">
          
          <div class="flex space-x-6 mr-6 h-10 items-center">
             <Link :href="route('home')" :class="['inline-flex items-center text-sm font-semibold transition duration-150 ease-in-out h-full', isScrolled ? 'text-gray-900 hover:text-[#2264EB]' : 'text-white hover:text-gray-200 drop-shadow-md']">
               Home
             </Link>

             <!-- Tentang HDII Dropdown -->
             <div class="relative flex" @mouseover="showTentang = true" @mouseleave="showTentang = false">
               <button :class="['inline-flex items-center text-sm font-semibold transition duration-150 ease-in-out h-full py-2', isScrolled ? 'text-gray-900 hover:text-[#2264EB]' : 'text-white hover:text-gray-200 drop-shadow-md']">
                 <span>Tentang HDII</span>
                 <ChevronDownIcon class="ml-1 h-4 w-4" />
               </button>
               <div v-show="showTentang" class="absolute z-50 left-0 top-full mt-0 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                 <div class="py-1">
                   <Link :href="route('about.history')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Sejarah</Link>
                   <Link :href="route('about.structure')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Struktur Organisasi</Link>
                 </div>
               </div>
             </div>

             <!-- Keanggotaan Dropdown -->
             <div class="relative flex" @mouseover="showMembership = true" @mouseleave="showMembership = false">
                <button :class="['inline-flex items-center text-sm font-semibold transition duration-150 ease-in-out h-full py-2', isScrolled ? 'text-gray-900 hover:text-[#2264EB]' : 'text-white hover:text-gray-200 drop-shadow-md']">
                 <span>Keanggotaan</span>
                 <ChevronDownIcon class="ml-1 h-4 w-4" />
               </button>
               <div v-show="showMembership" class="absolute z-50 left-0 top-full mt-0 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                 <div class="py-1">
                   <Link :href="route('membership.types')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Jenis Keanggotaan</Link>
                   <Link :href="route('membership.directory')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Direktori Anggota</Link>
                   <Link :href="route('membership.register')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Pendaftaran Anggota</Link>
                 </div>
               </div>
             </div>

             <!-- Event Dropdown -->
             <div class="relative flex" @mouseover="showEvent = true" @mouseleave="showEvent = false">
                <button :class="['inline-flex items-center text-sm font-semibold transition duration-150 ease-in-out h-full py-2', isScrolled ? 'text-gray-900 hover:text-[#2264EB]' : 'text-white hover:text-gray-200 drop-shadow-md']">
                 <span>Event</span>
                 <ChevronDownIcon class="ml-1 h-4 w-4" />
               </button>
               <div v-show="showEvent" class="absolute z-50 left-0 top-full mt-0 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                 <div class="py-1">
                   <Link :href="route('events.activities')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Kalender Kegiatan</Link>
                   <Link :href="route('events.competitions')" class="block px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-[#2264EB]">Kalender Kompetisi</Link>
                 </div>
               </div>
             </div>
          </div>

          <!-- Login Button -->
          <div v-if="$page.props.auth.user" class="flex items-center space-x-4">
             <Link :href="dashboardRoute">
                <button :class="['px-6 py-2 rounded-md font-bold uppercase tracking-wide text-sm transition shadow-sm', isScrolled ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-white text-green-700 hover:bg-gray-100']">
                  Dashboard
                </button>
             </Link>
             <Link :href="route('logout')" method="post" as="button" :class="['text-sm font-semibold transition drop-shadow-md', isScrolled ? 'text-gray-900 hover:text-red-600' : 'text-white hover:text-red-300']">
                Logout
             </Link>
          </div>
          <template v-else>
             <Link :href="route('login')">
                <button :class="['px-6 py-2 rounded-md font-bold uppercase tracking-wide text-sm transition shadow-sm', isScrolled ? 'bg-[#2264EB] text-white hover:bg-blue-800' : 'bg-white text-gray-900 hover:bg-gray-200']">
                  Login
                </button>
             </Link>
          </template>
          
        </div>

        <!-- Mobile Menu Button -->
        <div class="flex items-center lg:hidden">
          <button @click="openMenu = !openMenu" :class="['inline-flex items-center justify-center p-2 rounded-md focus:outline-none transition', isScrolled ? 'text-gray-900 hover:bg-gray-100' : 'text-white hover:bg-black/20']">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :class="{'hidden': openMenu, 'inline-flex': !openMenu}" d="M4 6h16M4 12h16M4 18h16" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :class="{'hidden': !openMenu, 'inline-flex': openMenu}" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

      </div>
    </div>

    <!-- Mobile menu dropdown -->
    <div v-show="openMenu" class="lg:hidden bg-white border-t border-gray-200 shadow-md">
      <div class="pt-2 pb-3 space-y-1">
        <Link :href="route('home')" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out" :class="route().current('home') ? 'border-[#2264EB] text-[#2264EB] bg-blue-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300'">Home</Link>
        
        <div class="pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600">Tentang HDII</div>
        <div class="pl-6 space-y-1 bg-gray-50/50 py-1">
          <Link :href="route('about.history')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Sejarah</Link>
          <Link :href="route('about.structure')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Struktur Organisasi</Link>
        </div>

        <div class="pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 mt-2">Keanggotaan</div>
        <div class="pl-6 space-y-1 bg-gray-50/50 py-1">
          <Link :href="route('membership.types')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Jenis Keanggotaan</Link>
          <Link :href="route('membership.directory')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Direktori Anggota</Link>
          <Link :href="route('membership.register')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Pendaftaran Anggota</Link>
        </div>

        <div class="pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 mt-2">Event</div>
        <div class="pl-6 space-y-1 bg-gray-50/50 py-1">
          <Link :href="route('events.activities')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Kalender Kegiatan</Link>
          <Link :href="route('events.competitions')" class="block pr-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-800">Kalender Kompetisi</Link>
        </div>

        <div v-if="$page.props.auth.user" class="border-t border-gray-200 pt-4 mt-2">
            <Link :href="dashboardRoute" class="block pl-3 pr-4 py-3 border-l-4 border-green-500 text-base font-bold text-green-700 bg-green-50 hover:bg-green-100">Dashboard</Link>
            <Link :href="route('logout')" method="post" as="button" class="w-full text-left block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-red-600 hover:bg-red-50 hover:border-red-300">Logout</Link>
        </div>
        <Link v-else :href="route('login')" class="block pl-3 pr-4 py-3 border-l-4 border-[#2264EB] text-base font-bold text-[#2264EB] bg-blue-50 hover:bg-blue-100 mt-4">Login Anggota</Link>

      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDownIcon } from '@heroicons/vue/20/solid';

const page = usePage();

const dashboardRoute = computed(() => {
    const user = page.props.auth.user;
    if (!user) return route('login');
    if (user.is_admin) return route('admin.dashboard');
    if (user.is_sponsor) return route('sponsor.dashboard');
    return route('dashboard');
});

const showTentang = ref(false);
const showMembership = ref(false);
const showEvent = ref(false);
const openMenu = ref(false);
const isScrolled = ref(false);

const handleScroll = () => {
  isScrolled.value = window.scrollY > 100;
};

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  handleScroll(); // Trigger initial check
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>
