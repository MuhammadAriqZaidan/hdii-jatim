<template>
  <footer class="bg-[#111111] border-t border-gray-800 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12 border-b border-gray-800 pb-12">
        <!-- Brand / Identity -->
        <div class="col-span-1">
          <Link :href="route('home')" class="flex items-center gap-3 mb-6">
             <img src="/images/logo-hdii.png" alt="HDII Jawa Timur" class="w-12 h-auto" />
             <span class="text-white text-2xl font-bold">HDII Jatim</span>
          </Link>
          <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
            Himpunan Desainer Interior Indonesia wilayah Jawa Timur yang mewadahi profesionalisme para desainer interior.
          </p>
        </div>

        <!-- Kontak -->
        <div class="col-span-1 lg:flex lg:justify-end">
           <div class="w-full lg:w-auto xl:w-96">
             <h3 class="text-white font-bold mb-4 text-lg">Hubungi Kami</h3>
             <div class="space-y-4 text-sm text-gray-400">
               <a href="mailto:hdiijatim@gmail.com" class="flex gap-3 hover:text-white transition items-center">
                 <EnvelopeIcon class="w-5 h-5 text-gray-400" />
                 <span class="text-gray-300">hdiijatim@gmail.com</span>
               </a>
               <a href="tel:0311234567" class="flex gap-3 hover:text-white transition items-center">
                 <PhoneIcon class="w-5 h-5 text-gray-400" />
                 <span class="text-gray-300">(031) 1234567</span>
               </a>
               <a href="https://www.instagram.com/hdiijatim/" target="_blank" class="flex gap-3 hover:text-white transition items-center">
                 <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                 </svg>
                 <span class="text-gray-300">@hdiijatim</span>
               </a>
               <a href="https://www.tiktok.com/@hdiijatim" target="_blank" class="flex gap-3 hover:text-white transition items-center">
                 <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.95v7.4c-.01 2.1-1.07 4.1-2.8 5.25-1.59 1.05-3.66 1.34-5.46.75-1.81-.59-3.27-2.02-3.89-3.8-.62-1.78-.39-3.82.6-5.38 1.06-1.68 2.94-2.73 4.93-2.79.03 1.38.03 2.75 0 4.13-1.07.12-2.14.7-2.61 1.63-.49.97-.24 2.22.56 2.95.83.74 2.15.86 3.1.28.84-.52 1.25-1.47 1.24-2.44V.02z" />
                 </svg>
                 <span class="text-gray-300">hdiijatim</span>
               </a>
             </div>
           </div>
        </div>
      </div>
      
      <div class="text-center text-sm text-gray-500 pb-2">
        <p>&copy; {{ new Date().getFullYear() }} HDII Jawa Timur. Hak Cipta Dilindungi.</p>
      </div>

    </div>
  </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { EnvelopeIcon, PhoneIcon } from '@heroicons/vue/24/outline';
</script>
