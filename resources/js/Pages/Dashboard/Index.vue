<template>
  <AuthenticatedLayout>
    <div class="py-4 sm:py-8 bg-gray-50 min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Flash Message -->
        <div v-if="$page.props.flash.success" class="mb-6 p-4 rounded-md bg-green-50 border border-green-200">
          <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
        </div>
        <div v-if="$page.props.flash.error" class="mb-6 p-4 rounded-md bg-red-50 border border-red-200">
          <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
        </div>
        
        <!-- Header Dashboard -->
        <div class="mb-8">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Selamat datang, {{ user.name.split(' ')[0] }}!
          </h2>
          <p class="mt-2 text-sm text-gray-600">Kelola data diri, pencapaian, dan sertifikasi Anda di sini.</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="mb-8 border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button 
              @click="activeTab = 'profile'"
              :class="[activeTab === 'profile' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']"
            >
              Data Diri & Profil
            </button>
            <button 
              @click="activeTab = 'achievements'"
              :class="[activeTab === 'achievements' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']"
            >
              Pencapaian (Events)
            </button>
            <button 
              @click="activeTab = 'events'"
              :class="[activeTab === 'events' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']"
            >
              Daftar Event
            </button>
            <button 
              @click="activeTab = 'ska'"
              :class="[activeTab === 'ska' ? 'border-[#2264EB] text-[#2264EB]' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium flex items-center']"
            >
              Pendaftaran SKA
              <span v-if="user.ska_status !== 'not_eligible'" class="ml-2 bg-green-100 text-green-600 py-0.5 px-2 rounded-full text-xs font-bold">{{ formatSkaStatus(user.ska_status) }}</span>
            </button>
          </nav>
        </div>

        <!-- Tab Content: Profile -->
        <div v-show="activeTab === 'profile'" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <Card class="col-span-1 lg:col-span-2 p-6 shadow-sm border-t-4 border-[#2264EB]">
            <div class="flex items-center justify-between border-b pb-6 mb-6">
              <div class="flex items-center space-x-5">
                <div class="flex-shrink-0">
                  <div class="h-16 w-16 rounded-full bg-[#2264EB] flex items-center justify-center text-white text-2xl font-bold uppercase">
                    {{ user.name.substring(0, 2) }}
                  </div>
                </div>
                <div>
                  <h1 class="text-2xl font-bold text-gray-900">{{ user.name }}</h1>
                  <p class="text-sm font-medium text-gray-500">{{ user.email }}</p>
                </div>
              </div>
              <Button v-if="!isEditing" @click="toggleEdit" type="button" class="bg-white !text-gray-700 border border-gray-300 hover:bg-gray-50 shadow-none px-4 py-2">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Profil
              </Button>
            </div>

            <form @submit.prevent="submitProfile">
              <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900 font-semibold">{{ user.name }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.name" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.name" class="text-red-500 text-xs mt-1">{{ profileForm.errors.name }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Email (Permanen)</dt>
                  <dd class="mt-1 text-sm text-gray-500">{{ user.email }}</dd>
                </div>

                <div class="sm:col-span-1 border-t border-gray-100 pt-4 sm:border-0 sm:pt-0">
                  <dt class="text-sm font-medium text-gray-500">Jenis Keanggotaan</dt>
                  <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ user.membership_type || 'Belum diatur' }}</dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Institusi</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900">{{ user.institution || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.institution" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.institution" class="text-red-500 text-xs mt-1">{{ profileForm.errors.institution }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Nomor Telepon</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900">{{ user.phone || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.phone" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.phone" class="text-red-500 text-xs mt-1">{{ profileForm.errors.phone }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-1">
                  <dt class="text-sm font-medium text-gray-500">Kota</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900">{{ user.city || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.city" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.city" class="text-red-500 text-xs mt-1">{{ profileForm.errors.city }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-2 pt-4 border-t border-gray-100">
                  <dt class="text-sm font-medium text-gray-500">Pendidikan</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900">{{ user.education || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <input type="text" v-model="profileForm.education" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" />
                    <div v-if="profileForm.errors.education" class="text-red-500 text-xs mt-1">{{ profileForm.errors.education }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-2">
                  <dt class="text-sm font-medium text-gray-500">Pengalaman</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm text-gray-900">{{ user.experience || '-' }}</dd>
                  <dd v-else class="mt-1">
                    <textarea v-model="profileForm.experience" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2"></textarea>
                    <div v-if="profileForm.errors.experience" class="text-red-500 text-xs mt-1">{{ profileForm.errors.experience }}</div>
                  </dd>
                </div>

                <div class="sm:col-span-2 border-t border-gray-100 pt-4">
                  <dt class="text-sm font-medium text-gray-500">Portfolio (Link)</dt>
                  <dd v-if="!isEditing" class="mt-1 text-sm">
                    <a v-if="user.portfolio_link" :href="user.portfolio_link" target="_blank" class="text-[#2264EB] hover:underline">Lihat Portfolio</a>
                    <span v-else class="text-gray-900">-</span>
                  </dd>
                  <dd v-else class="mt-1">
                    <input type="url" v-model="profileForm.portfolio_link" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#2264EB] focus:border-[#2264EB] sm:text-sm border p-2" placeholder="https://..." />
                    <div v-if="profileForm.errors.portfolio_link" class="text-red-500 text-xs mt-1">{{ profileForm.errors.portfolio_link }}</div>
                  </dd>
                </div>

                <!-- Action Buttons -->
                <div v-if="isEditing" class="sm:col-span-2 pt-6 flex justify-end space-x-3">
                  <button type="button" @click="cancelEdit" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2264EB]">
                    Batal
                  </button>
                  <Button type="submit" :disabled="profileForm.processing" class="inline-flex justify-center py-2 px-4 shadow-sm text-sm font-medium">
                    <span v-if="profileForm.processing">Menyimpan...</span>
                    <span v-else>Simpan Perubahan</span>
                  </Button>
                </div>
              </dl>
            </form>
          </Card>

          <!-- Status Card -->
          <Card class="col-span-1 p-6 shadow-sm border-t-4 border-green-500">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Status & Keanggotaan</h3>
            <div class="space-y-4">
              <div class="flex items-center p-3 text-sm rounded-lg bg-green-50 text-green-800">
                <svg class="w-5 h-5 mr-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">Keanggotaan Aktif</span>
              </div>
              
              <div class="mt-6 border-t pt-4">
                 <h4 class="text-sm font-bold text-gray-700 mb-2">Syarat Pengajuan SKA</h4>
                 <div class="flex justify-between items-end mb-2">
                    <span class="text-xs font-semibold text-gray-500">Progres Event:</span>
                    <span class="text-sm font-bold text-[#2264EB]">{{ eventsCount }} / 5</span>
                 </div>
                 <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-[#2264EB] h-2.5 rounded-full transition-all duration-500" :style="{ width: Math.min((eventsCount / 5) * 100, 100) + '%' }"></div>
                 </div>
                 <p class="text-xs text-gray-500 mt-2" v-if="!is_eligible">Ikuti {{ 5 - eventsCount }} event lagi untuk mulai mendaftar SKA.</p>
                 <p class="text-xs text-green-600 mt-2 font-bold flex items-center" v-else>
                   <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                   Anda memenuhi syarat mendaftar SKA!
                 </p>
              </div>
            </div>
          </Card>
        </div>

        <!-- Tab Content: Pencapaian -->
        <div v-show="activeTab === 'achievements'">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Riwayat Partisipasi (Event & Kegiatan)</h3>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Box Kegiatan -->
            <Card class="p-6">
              <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Kegiatan (Sertifikasi & Edukasi)</h4>
              <div v-if="filteredEvents('activity').length === 0" class="text-center py-8 text-gray-500 text-sm">
                 Belum ada kegiatan yang diikuti.
              </div>
              <ul v-else class="divide-y divide-gray-200">
                <li v-for="item in filteredEvents('activity')" :key="item.id" class="py-4 flex gap-4">
                   <img :src="item.image" class="w-16 h-16 object-cover rounded-md bg-gray-100" />
                   <div>
                     <p class="text-sm font-bold text-[#2264EB]">{{ item.title }}</p>
                     <p class="text-xs text-gray-500 mt-1 inline-flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg> {{ item.date }} &bull; {{ item.location }}</p>
                     <span class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase tracking-wider">
                       {{ item.pivot?.status || 'Diikuti' }}
                     </span>
                   </div>
                </li>
              </ul>
            </Card>

            <!-- Box Kompetisi -->
            <Card class="p-6">
              <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Kompetisi (Penghargaan)</h4>
              <div v-if="filteredEvents('competition').length === 0" class="text-center py-8 text-gray-500 text-sm">
                 Belum ada kompetisi yang diikuti.
              </div>
              <ul v-else class="divide-y divide-gray-200">
                <li v-for="item in filteredEvents('competition')" :key="item.id" class="py-4 flex gap-4">
                   <img :src="item.image" class="w-16 h-16 object-cover rounded-md bg-gray-100" />
                   <div>
                     <p class="text-sm font-bold text-[#2264EB]">{{ item.title }}</p>
                     <p class="text-xs text-gray-500 mt-1 inline-flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg> {{ item.date }} &bull; {{ item.location }}</p>
                     <span class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase tracking-wider">
                       {{ item.pivot?.status || 'Peserta' }}
                     </span>
                   </div>
                </li>
              </ul>
            </Card>
          </div>
        </div>

        <!-- Tab Content: Events -->
        <div v-show="activeTab === 'events'">
          <DashboardEvents :events="availableEvents" :user-events="user.events?.map(e => e.id) || []" />
        </div>

        <!-- Tab Content: Pendaftaran SKA -->
        <div v-show="activeTab === 'ska'">
          <div class="max-w-3xl mx-auto">
             <Card class="p-8">
                <div class="flex items-center mb-6 border-b pb-4">
                   <div class="bg-blue-100 p-3 rounded-full mr-4">
                      <svg class="w-8 h-8 text-[#2264EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                   </div>
                   <div>
                      <h2 class="text-2xl font-bold text-gray-900">Sertifikat Keahlian (SKA)</h2>
                      <p class="text-sm text-gray-500">Area pengajuan perizinan dan lisensi praktik profesional HDII.</p>
                   </div>
                </div>

                <!-- ALREADY CERTIFIED / APPLIED -->
                <div v-if="user.ska_status === 'certified'" class="text-center py-8">
                   <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                      <svg class="h-8 w-8 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                   </div>
                   <h3 class="text-xl font-extrabold text-gray-900">Anda telah tersertifikasi SKA!</h3>
                </div>

                <div v-else-if="user.ska_status === 'applied'" class="text-center py-8">
                   <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-4">
                      <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                   </div>
                   <h3 class="text-xl font-extrabold text-gray-900">Pendaftaran SKA sedang diproses</h3>
                   <p class="text-gray-500 mt-2">Pendaftaran Anda dilakukan pada: {{ new Date(user.ska_application_date).toLocaleDateString() }}. Tim kami sedang memverifikasi dokumen Anda.</p>
                </div>

                <!-- NOT ELIGIBLE -->
                <div v-else-if="!is_eligible" class="text-center py-8 bg-gray-50 rounded-lg border border-gray-200">
                   <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gray-200 mb-4">
                      <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                   </div>
                   <h3 class="text-lg font-bold text-gray-700">Belum Memenuhi Syarat</h3>
                   <p class="text-sm text-gray-500 mt-2 mb-4 max-w-md mx-auto">Untuk dapat mengajukan SKA, Anda harus tergabung / mengikuti secara aktif <strong>minimal 5 Event (Kegiatan/Kompetisi)</strong> yang diselenggarakan oleh HDII Jawa Timur.</p>
                   <div class="bg-blue-50 text-blue-800 text-sm py-2 px-4 rounded-full inline-block font-semibold">
                      Event yang diikuti: {{ eventsCount }} / 5
                   </div>
                </div>

                <!-- ELIGIBLE & READY TO APPLY -->
                <div v-else class="py-4">
                   <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                      <div class="flex">
                         <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                         </div>
                         <div class="ml-3">
                            <p class="text-sm text-green-700 font-medium">Selamat! Anda telah memenuhi syarat administratif untuk mendaftar SKA.</p>
                         </div>
                      </div>
                   </div>

                   <form @submit.prevent="submitSka">
                      <div class="mb-6">
                         <label class="block text-sm font-medium text-gray-700 mb-2">Upload Dokumen Pendukung (CV, Portfolio, KTP dijadiakan 1 file PDF)</label>
                         <div class="border-2 border-dashed border-gray-300 rounded-lg px-6 py-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                            <input type="file" id="ska_document" ref="fileInput" @change="handleFileDrop" accept=".pdf" class="hidden" />
                            <label for="ska_document" class="cursor-pointer">
                               <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                               <span class="text-sm font-medium text-[#2264EB] hover:text-blue-500">Pilih file PDF</span>
                               atau drag & drop ke sini
                               <p class="text-xs text-gray-500 mt-1">Maksimal ukuran: 2MB</p>
                            </label>
                         </div>
                         <!-- File Name Indicator -->
                         <div v-if="skaForm.ska_document" class="mt-2 text-sm font-medium text-gray-800 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            {{ skaForm.ska_document.name }}
                         </div>
                         <div v-if="skaForm.errors.ska_document" class="text-red-500 text-xs mt-1">{{ skaForm.errors.ska_document }}</div>
                      </div>

                      <Button type="submit" :disabled="skaForm.processing" class="w-full text-lg py-3">
                         <span v-if="skaForm.processing">Sedang Mengirim...</span>
                         <span v-else>Kirim Permohonan SKA</span>
                      </Button>
                   </form>
                </div>

             </Card>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import DashboardEvents from './Events.vue';

const props = defineProps({
    user: Object,
    is_eligible: Boolean,
    eventsCount: Number,
    availableEvents: Array,
});

const activeTab = ref('profile');

onMounted(() => {
   const urlParams = new URLSearchParams(window.location.search);
   if (urlParams.get('tab') === 'achievements') {
      activeTab.value = 'achievements';
   } else if (urlParams.get('tab') === 'events') {
      activeTab.value = 'events';
   } else if (urlParams.get('tab') === 'ska') {
      activeTab.value = 'ska';
   }
});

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
    profileForm.post(route('dashboard.profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            isEditing.value = false;
        }
    });
};

// Format status SKA display string
const formatSkaStatus = (status) => {
   const map = {
      'not_eligible': 'Belum Layak',
      'eligible': 'Layak',
      'applied': 'Diproses',
      'certified': 'Tersertifikasi'
   };
   return map[status] || status;
};

// Filter user joined events by type
const filteredEvents = (type) => {
   if (!props.user.events) return [];
   return props.user.events.filter(e => e.type === type);
};


// SKA Application Form
const fileInput = ref(null);
const skaForm = useForm({
   ska_document: null
});

const handleFileDrop = (e) => {
   skaForm.ska_document = e.target.files[0];
};

const submitSka = () => {
   skaForm.post(route('dashboard.ska.apply'), {
      preserveScroll: true,
      onSuccess: () => {
         skaForm.reset();
      }
   });
};
</script>
