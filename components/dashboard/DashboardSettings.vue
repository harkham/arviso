<template>
  <div class="flex flex-col gap-8">
    <!-- Page Header -->
    <div class="mb-2">
      <div class="mb-2">
        <h1 class="text-3xl font-bold mb-2 bg-gradient-to-br from-white to-slate-300 bg-clip-text text-transparent">⚙️ {{ $t('dashboard.settings.title') }}</h1>
        <p class="text-slate-400 text-sm">{{ $t('dashboard.settings.subtitle') }}</p>
      </div>
    </div>

    <!-- Settings Grid -->
    <div class="flex flex-col gap-7">
      
      <!-- Company Profile Card -->
      <section class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden transition-all hover:border-white/20 hover:shadow-2xl">
        <div class="flex flex-wrap items-center gap-4 p-6 border-b border-white/10 bg-black/10">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-lg shadow-indigo-500/30 text-white">🏢</div>
          <div>
            <h2 class="text-lg font-semibold text-white">{{ $t('dashboard.settings.profile.title') }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $t('dashboard.settings.profile.subtitle') }}</p>
          </div>
        </div>
        
        <form @submit.prevent="updateProfile" class="p-7">
          <div class="flex flex-col md:flex-row gap-10 items-start">
            <!-- Logo Upload -->
            <div class="flex flex-col items-center gap-3 w-full md:w-auto">
              <div class="relative w-[140px] h-[140px] rounded-3xl overflow-hidden bg-white/5 border-2 border-dashed border-white/20 group hover:border-indigo-500 hover:border-solid transition-all cursor-pointer" :class="{ 'border-solid border-white/10': localCompanyForm.company_logo }">
                <img 
                  v-if="localCompanyForm.company_logo" 
                  :src="`/storage/${localCompanyForm.company_logo}`" 
                  alt="Logo"
                  class="w-full h-full object-cover"
                />
                <div v-else class="flex flex-col items-center justify-center h-full gap-2 opacity-50">
                  <span class="text-3xl">📷</span>
                  <span class="text-xs text-slate-400">{{ $t('dashboard.settings.profile.yourLogo') }}</span>
                </div>
                <label class="absolute inset-0 bg-black/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                  <input type="file" @change="handleLogoChange" accept="image/*" hidden />
                  <span class="text-white text-center flex flex-col items-center gap-1">
                    <span class="text-2xl">📷</span>
                    <span class="text-xs">{{ logoFile ? logoFile.name : $t('dashboard.settings.profile.logoChange') }}</span>
                  </span>
                </label>
              </div>
              <p class="text-[11px] text-slate-500 text-center">{{ $t('dashboard.settings.profile.logoHint') }}</p>
            </div>

            <!-- Form Fields -->
            <div class="flex-1 w-full space-y-6">
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.profile.companyName') }}</label>
                <input 
                  v-model="localCompanyForm.company_name" 
                  type="text"
                  :placeholder="$t('dashboard.settings.profile.companyNamePlaceholder')"
                  class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all placeholder-slate-600"
                />
              </div>
              
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.profile.description') }} <span class="text-xs font-normal text-slate-500">({{ $t('dashboard.settings.profile.optional') }})</span></label>
                <textarea 
                  v-model="localCompanyForm.company_description" 
                  rows="4"
                  :placeholder="$t('dashboard.settings.profile.descriptionPlaceholder')"
                  class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all placeholder-slate-600 min-h-[100px] resize-y"
                ></textarea>
              </div>
            </div>
          </div>
          
          <div class="mt-8 flex justify-end pt-5 border-t border-white/10">
            <button type="submit" class="flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-br from-indigo-500 to-indigo-600 hover:from-indigo-400 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition-all">
              <span class="text-base">💾</span>
              {{ $t('dashboard.settings.profile.saveProfile') }}
            </button>
          </div>
        </form>
      </section>

      <!-- Showroom Configuration Card -->
      <section class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden transition-all hover:border-white/20 hover:shadow-2xl">
        <div class="flex flex-wrap items-center gap-4 p-6 border-b border-white/10 bg-black/10">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/30 text-white">🎨</div>
          <div>
            <h2 class="text-lg font-semibold text-white">{{ $t('dashboard.settings.showroom.title') }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $t('dashboard.settings.showroom.subtitle') }}</p>
          </div>
          <div class="ml-auto flex items-center gap-3">
            <span class="text-xs font-medium text-slate-400">{{ localShowroomForm.showroom_enabled ? $t('dashboard.settings.showroom.active') : $t('dashboard.settings.showroom.inactive') }}</span>
            <label class="relative inline-block w-[52px] h-[28px] cursor-pointer">
              <input type="checkbox" v-model="localShowroomForm.showroom_enabled" class="peer sr-only" />
              <span class="absolute inset-0 bg-white/10 rounded-full transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-emerald-500 peer-checked:to-emerald-600"></span>
              <span class="absolute top-[3px] left-[3px] bg-white w-[22px] h-[22px] rounded-full shadow-md transition-all duration-300 peer-checked:translate-x-[24px]"></span>
            </label>
          </div>
        </div>
        
        <div class="p-7 transition-opacity duration-300" :class="{ 'opacity-50 pointer-events-none': !localShowroomForm.showroom_enabled }">
          <!-- Status Banner -->
          <div class="flex items-center gap-3 px-5 py-4 rounded-xl mb-7 text-sm border" 
            :class="localShowroomForm.showroom_enabled ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400' : 'bg-white/5 border-white/10 text-slate-400'">
            <span class="text-lg">{{ localShowroomForm.showroom_enabled ? '✅' : '🌙' }}</span>
            <span>
              {{ localShowroomForm.showroom_enabled 
                ? $t('dashboard.settings.showroom.statusActive') 
                : $t('dashboard.settings.showroom.statusInactive') }}
            </span>
          </div>

          <!-- URL & Visibility Section -->
          <div class="mb-8">
            <h3 class="text-base font-semibold text-white mb-5 pb-3 border-b border-white/10">🔗 {{ $t('dashboard.settings.showroom.accessSection') }}</h3>
            
            <div class="mb-6">
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.visibility') }}</label>
                <div class="flex flex-col md:flex-row gap-3">
                  <button 
                    type="button"
                    class="flex-1 flex flex-col items-center gap-2 p-5 bg-slate-900/40 border-2 rounded-2xl cursor-pointer transition-all hover:bg-white/5"
                    :class="localShowroomForm.showroom_visibility === 'public' ? 'border-indigo-500 bg-indigo-500/10 shadow-[0_0_20px_rgba(99,102,241,0.2)]' : 'border-white/10 text-slate-400'"
                    @click="localShowroomForm.showroom_visibility = 'public'"
                  >
                    <span class="text-2xl">🌍</span>
                    <span class="text-sm font-semibold text-white">{{ $t('dashboard.settings.showroom.public') }}</span>
                  </button>
                  <button 
                    type="button"
                    class="flex-1 flex flex-col items-center gap-2 p-5 bg-slate-900/40 border-2 rounded-2xl cursor-pointer transition-all hover:bg-white/5"
                    :class="localShowroomForm.showroom_visibility === 'private' ? 'border-indigo-500 bg-indigo-500/10 shadow-[0_0_20px_rgba(99,102,241,0.2)]' : 'border-white/10 text-slate-400'"
                    @click="localShowroomForm.showroom_visibility = 'private'"
                  >
                    <span class="text-2xl">🔒</span>
                    <span class="text-sm font-semibold text-white">{{ $t('dashboard.settings.showroom.private') }}</span>
                  </button>
                  <button 
                    type="button"
                    class="flex-1 flex flex-col items-center gap-2 p-5 bg-slate-900/40 border-2 rounded-2xl cursor-pointer transition-all hover:bg-white/5"
                    :class="localShowroomForm.showroom_visibility === 'password' ? 'border-indigo-500 bg-indigo-500/10 shadow-[0_0_20px_rgba(99,102,241,0.2)]' : 'border-white/10 text-slate-400'"
                    @click="localShowroomForm.showroom_visibility = 'password'"
                  >
                    <span class="text-2xl">🔑</span>
                    <span class="text-sm font-semibold text-white">{{ $t('dashboard.settings.showroom.password') }}</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Public URL Input -->
            <div v-if="localShowroomForm.showroom_visibility === 'public'" class="mt-6">
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.urlLabel') }}</label>
                <div class="flex items-center bg-slate-900/50 border rounded-xl px-4 transition-all focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500" :class="slugStatus === 'taken' ? 'border-red-500/50' : 'border-white/10'">
                  <span class="text-slate-500 text-sm whitespace-nowrap">{{ origin }}/showroom/</span>
                  <input 
                    v-model="localShowroomForm.showroom_slug" 
                    type="text"
                    :placeholder="$t('dashboard.settings.showroom.urlPlaceholder')"
                    class="flex-1 px-2 py-3.5 bg-transparent border-none text-white text-sm focus:outline-none"
                    @input="checkSlugAvailability"
                  />
                  <div class="flex items-center text-sm font-medium ml-2">
                    <span v-if="slugStatus === 'checking'" class="text-amber-500">checking...</span>
                    <span v-else-if="slugStatus === 'available'" class="text-emerald-500">✅ Available</span>
                    <span v-else-if="slugStatus === 'taken'" class="text-red-500">❌ Taken</span>
                  </div>
                </div>
                <p v-if="slugStatus === 'taken'" class="text-red-500 text-xs mt-1 ml-1">
                  Ce lien est déjà utilisé. Essayez-en un autre.
                </p>
              </div>
              
              <div v-if="showroomUrl" class="mt-5 p-5 bg-indigo-500/10 border border-indigo-500/20 rounded-2xl">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                  <span class="bg-indigo-500/20 text-indigo-400 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase">🌍 {{ $t('dashboard.settings.showroom.publicUrl') }}</span>
                  <a :href="showroomUrl" target="_blank" class="text-white text-sm hover:underline break-all">{{ showroomUrl }}</a>
                </div>
                <div class="flex flex-wrap gap-2.5">
                  <button type="button" @click="copyShowroomUrl" class="px-4 py-2.5 bg-white/10 border border-white/10 rounded-xl text-white text-xs hover:bg-white/15 transition-colors flex items-center gap-1.5">
                    📋 {{ $t('dashboard.settings.showroom.copy') }}
                  </button>
                  <button type="button" @click="openShowroomQR" class="px-4 py-2.5 bg-white/10 border border-white/10 rounded-xl text-white text-xs hover:bg-white/15 transition-colors flex items-center gap-1.5">
                    📱 {{ $t('dashboard.settings.showroom.qrCode') }}
                  </button>
                  <a :href="showroomUrl" target="_blank" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-white text-xs font-semibold transition-colors flex items-center gap-1.5 no-underline shadow-lg shadow-indigo-500/20">
                    🔗 {{ $t('dashboard.settings.showroom.open') }}
                  </a>
                </div>
              </div>
            </div>

            <!-- Private Link Section -->
            <div v-if="localShowroomForm.showroom_visibility !== 'public'" class="mt-6">
              <div class="p-5 bg-amber-500/10 border border-amber-500/20 rounded-2xl mb-5">
                <div class="flex items-center gap-3 mb-4">
                  <span class="bg-amber-500/20 text-amber-500 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase">🔒 {{ $t('dashboard.settings.showroom.privateLink') }}</span>
                  <span class="text-slate-400 text-xs">{{ $t('dashboard.settings.showroom.privateLinkHint') }}</span>
                </div>
                <div v-if="privateShowroomUrl" class="flex gap-2.5">
                  <input type="text" :value="privateShowroomUrl" readonly class="flex-1 px-4 py-3 bg-black/20 border border-amber-500/20 rounded-xl text-slate-300 text-xs font-mono" />
                  <button type="button" @click="copyPrivateLink" class="px-5 py-3 bg-amber-500/20 text-amber-500 rounded-xl text-xs font-bold hover:bg-amber-500/30 transition-colors">
                    📋 {{ $t('dashboard.settings.showroom.copy') }}
                  </button>
                </div>
                <p v-else class="text-slate-400 text-sm m-0">
                  💡 {{ $t('dashboard.settings.showroom.savePending') }}
                </p>
              </div>

              <!-- Password Field -->
              <div v-if="localShowroomForm.showroom_visibility === 'password'" class="mt-5 space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.passwordLabel') }}</label>
                <input 
                  type="password"
                  v-model="newShowroomPassword" 
                  :placeholder="$t('dashboard.settings.showroom.passwordPlaceholder')"
                  class="w-full px-4 py-3.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all placeholder-slate-600"
                />
                <p class="text-xs text-slate-500 mt-2">{{ $t('dashboard.settings.showroom.passwordHint') }}</p>
              </div>
            </div>
          </div>

          <!-- Appearance Section -->
          <div class="mb-8">
            <h3 class="text-base font-semibold text-white mb-5 pb-3 border-b border-white/10">🎨 {{ $t('dashboard.settings.showroom.appearanceSection') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-7">
              <!-- Theme Color -->
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.themeColor') }}</label>
                <div class="flex items-center gap-4 p-3 bg-slate-900/50 border border-white/10 rounded-xl text-white">
                  <input type="color" v-model="localShowroomForm.theme_color" class="w-12 h-12 rounded-xl border-none cursor-pointer bg-transparent" />
                  <span class="font-mono text-sm text-slate-400">{{ localShowroomForm.theme_color }}</span>
                </div>
              </div>
              <!-- Intro Configuration -->
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">Intro Cinématique</label>
                <div class="flex items-center gap-4 p-3 bg-slate-900/50 border border-white/10 rounded-xl text-white">
                  <div class="flex items-center gap-3 w-full">
                    <span class="p-2 bg-indigo-500/10 rounded-lg text-lg">🎬</span>
                    <div class="flex-1">
                      <div class="flex items-center gap-2">
                        <div class="text-sm font-semibold">Activer l'intro</div>
                        <span v-if="user?.plan === 'free'" class="px-1.5 py-0.5 bg-indigo-500 text-[10px] font-bold text-white rounded uppercase">PRO</span>
                      </div>
                      <div class="text-xs text-slate-400">
                        {{ user?.plan === 'free' ? 'Inclus dans la version gratuite' : 'Joue une animation before-show avec logo & icon AR' }}
                      </div>
                    </div>
                    <label class="relative inline-block w-[42px] h-[24px]" :class="user?.plan === 'free' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'">
                      <input 
                        type="checkbox" 
                        v-model="localShowroomForm.showroom_intro_enabled" 
                        class="peer sr-only"
                        :disabled="user?.plan === 'free'" 
                      />
                      <span class="absolute inset-0 bg-white/10 rounded-full transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-indigo-500 peer-checked:to-indigo-600 peer-disabled:bg-slate-700"></span>
                      <span class="absolute top-[2px] left-[2px] bg-white w-[20px] h-[20px] rounded-full shadow-md transition-all duration-300 peer-checked:translate-x-[18px]"></span>
                    </label>
                  </div>
                </div>
              </div>
              <!-- Banner Upload -->
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.bannerLabel') }} <span class="text-xs font-normal text-slate-500">({{ $t('dashboard.settings.profile.optional') }})</span></label>
                <div class="border-2 border-dashed border-white/10 rounded-2xl overflow-hidden hover:border-indigo-500 transition-colors bg-white/[0.02]">
                  <div v-if="localShowroomForm.showroom_banner" class="relative group">
                    <img :src="`/storage/${localShowroomForm.showroom_banner}`" alt="Banner" class="w-full h-[120px] object-cover" />
                    <button type="button" @click="removeBanner" class="absolute top-2 right-2 w-8 h-8 rounded-full bg-black/60 backdrop-blur text-white hover:bg-red-500 transition-colors flex items-center justify-center text-sm">✕</button>
                  </div>
                  <label v-else class="flex flex-col items-center justify-center p-8 cursor-pointer hover:bg-white/5 transition-colors">
                    <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                    <span class="text-2xl mb-2">🖼️</span>
                    <span class="text-sm text-white mb-1">{{ bannerFile ? bannerFile.name : $t('dashboard.settings.showroom.addBanner') }}</span>
                    <span class="text-xs text-slate-500">{{ $t('dashboard.settings.showroom.bannerRecommended') }}</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Theme Selector -->
            <div class="space-y-2.5">
              <label class="block text-sm font-medium text-white">{{ $t('dashboard.settings.showroom.themeLabel') }}</label>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
                <div 
                  v-for="theme in themes"
                  :key="theme.id"
                  class="relative flex flex-col items-center gap-2 p-5 bg-slate-900/40 border-2 rounded-2xl cursor-pointer transition-all hover:bg-white/5 hover:-translate-y-0.5"
                  :class="[
                    localShowroomForm.showroom_theme === theme.id 
                      ? 'border-indigo-500 bg-indigo-500/10 shadow-[0_0_20px_rgba(99,102,241,0.2)]' 
                      : 'border-white/10 hover:border-white/20',
                    isThemeLocked(theme.id) ? 'active:transform-none cursor-not-allowed hover:transform-none hover:shadow-none hover:border-amber-500/30' : ''
                  ]"
                  @click="selectTheme(theme.id)"
                >
                  <div v-if="isThemeLocked(theme.id)" class="absolute top-2 right-2 bg-gradient-to-br from-indigo-500 to-indigo-600 text-white text-[10px] font-extrabold px-2 py-1 rounded shadow-lg shadow-indigo-500/40 z-10">PRO</div>
                  
                  <!-- Grayed Content Wrapper -->
                  <div class="flex flex-col items-center gap-2 w-full" :class="{ 'opacity-60 grayscale': isThemeLocked(theme.id) }">
                    <span class="text-3xl drop-shadow-md pb-1">{{ theme.icon }}</span>
                    <span class="text-sm font-semibold text-white">{{ $t(`dashboard.settings.themes.${theme.id}.name`) }}</span>
                    <span class="text-[10px] text-slate-400 uppercase font-medium tracking-wide">{{ $t(`dashboard.settings.themes.${theme.id}.desc`) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Embed Section (Pro & Enterprise) -->
          <div v-if="['pro', 'enterprise'].includes(user?.plan)" class="mb-8">
            <h3 class="text-base font-semibold text-white mb-5 pb-3 border-b border-white/10">🔌 {{ $t('dashboard.settings.showroom.embedSection') }}</h3>
            
            <div class="bg-black/20 border border-white/10 rounded-2xl p-5">
              <div class="mb-4">
                <strong class="block text-sm text-white mb-1">{{ $t('dashboard.settings.showroom.embedTitle') }}</strong>
                <p class="text-xs text-slate-400 m-0">{{ $t('dashboard.settings.showroom.embedDesc') }}</p>
              </div>
              
              <div class="relative bg-black/40 border border-white/5 rounded-xl p-4 mb-3">
                <code class="block font-mono text-xs text-indigo-300 whitespace-pre-wrap break-all mb-3 leading-relaxed">
                  &lt;iframe 
                    src="{{ showroomUrl }}?embed=true" 
                    width="100%" 
                    height="600px" 
                    frameborder="0" 
                    allow="camera; microphone; fullscreen; accelerometer; gyroscope; magnetometer" 
                    allowfullscreen
                  &gt;&lt;/iframe&gt;
                </code>
                <div class="flex justify-end">
                   <button type="button" @click="copyEmbedCode" class="flex items-center gap-2 text-xs font-semibold text-white bg-white/10 border border-white/10 px-4 py-2 rounded-lg hover:bg-white/15 transition-colors">
                    📋 {{ $t('dashboard.settings.showroom.embedCopy') }}
                  </button>
                </div>
              </div>
              <p class="text-xs text-slate-400 m-0">💡 {{ $t('dashboard.settings.showroom.embedHelp') }}</p>
            </div>
          </div>
        </div>
        
        <div class="p-5 border-t border-white/10 bg-black/10 flex justify-end">
          <button @click="updateShowroom" class="flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-br from-indigo-500 to-indigo-600 hover:from-indigo-400 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition-all disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none" :disabled="showroomLoading">
            <span class="text-base">{{ showroomLoading ? '⏳' : '💾' }}</span>
            {{ showroomLoading ? $t('dashboard.settings.showroom.saving') : $t('dashboard.settings.showroom.saveShowroom') }}
          </button>
        </div>
      </section>

      <!-- Enterprise Section (Teaser for non-Enterprise) -->
      <section 
        class="bg-gradient-to-br from-amber-500/5 to-transparent border border-amber-500/20 rounded-3xl overflow-hidden backdrop-blur-xl relative"
        :class="{ 'border-amber-500/30': user?.plan !== 'enterprise' }"
      >
        <div class="flex flex-wrap items-center gap-4 p-6 border-b border-white/10 bg-black/10">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/30 text-white">🌐</div>
          <div>
            <h2 class="text-lg font-semibold text-white">{{ $t('dashboard.customDomain.title') }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $t('dashboard.customDomain.description') }}</p>
          </div>
          <span class="ml-auto px-4 py-1.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-full text-[11px] font-bold uppercase tracking-wide shadow-lg shadow-amber-500/30">Enterprise</span>
        </div>
        
        <div class="p-7 relative">
          <!-- Locked Overlay -->
          <div v-if="user?.plan !== 'enterprise'" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-[90%] text-center">
             <div class="inline-block bg-slate-900/90 backdrop-blur-md px-6 py-4 rounded-xl border border-amber-500/30 text-white font-semibold shadow-2xl">
               {{ $t('dashboard.customDomain.upgradePrompt') }}
             </div>
          </div>

          <div :class="{ 'blur-sm pointer-events-none opacity-50 select-none': user?.plan !== 'enterprise' }">
            <!-- DNS Instructions -->
            <div class="flex items-start gap-4 p-5 bg-blue-500/10 border border-blue-500/20 rounded-2xl mb-6">
              <span class="text-2xl">📋</span>
              <div>
                <strong class="block text-sm text-white mb-2">{{ $t('dashboard.customDomain.dnsTitle') }}</strong>
                <code class="inline-block px-3 py-1.5 bg-black/30 rounded-lg font-mono text-sm text-blue-400 mb-2">CNAME → arviso.com</code>
                <p class="text-[13px] text-slate-400 m-0">{{ $t('dashboard.customDomain.dnsHint') }}</p>
              </div>
            </div>

            <!-- Current Status -->
            <div v-if="customDomain.request" class="mb-5">
              <div class="p-5 rounded-2xl border bg-white/5" :class="{
                'border-amber-500/30 bg-amber-500/5': customDomain.request.status === 'pending',
                'border-emerald-500/30 bg-emerald-500/5': customDomain.request.status === 'active',
                'border-red-500/30 bg-red-500/5': customDomain.request.status === 'rejected'
              }">
                <div class="flex justify-between items-center mb-0">
                  <span class="font-mono text-lg font-semibold text-white">{{ customDomain.request.domain }}</span>
                  <span class="px-3 py-1.5 rounded-full text-xs font-bold" :class="{
                    'bg-amber-500/20 text-amber-500': customDomain.request.status === 'pending',
                    'bg-emerald-500/20 text-emerald-500': customDomain.request.status === 'active',
                    'bg-red-500/20 text-red-500': customDomain.request.status === 'rejected'
                  }">
                    {{ customDomain.request.status === 'pending' ? '⏳ ' + $t('dashboard.customDomain.pending') : 
                       customDomain.request.status === 'active' ? '✅ ' + $t('dashboard.customDomain.active') : '❌ ' + $t('dashboard.customDomain.rejected') }}
                  </span>
                </div>
                <p v-if="customDomain.request.message" class="mt-4 text-sm text-slate-400">
                  💬 {{ customDomain.request.message }}
                </p>
                
                <div class="mt-4 pt-4 border-t border-white/10 flex justify-end">
                  <button @click="resetDomainRequest" class="bg-transparent border border-white/20 text-white px-4 py-2 rounded-lg text-xs cursor-pointer hover:bg-white/10 hover:border-white/30 transition-all flex items-center gap-1.5">
                    🔄 {{ $t('dashboard.customDomain.change') }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Request Form -->
            <div v-else>
              <div class="space-y-2.5">
                <label class="block text-sm font-medium text-white">{{ $t('dashboard.customDomain.label') }}</label>
                <div class="flex gap-3 flex-col md:flex-row">
                  <div class="flex-1 flex items-center bg-slate-900/50 border border-white/10 rounded-xl px-4 transition-all focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500">
                    <span class="text-slate-500 text-sm">https://</span>
                    <input 
                      v-model="customDomain.newDomain" 
                      type="text"
                      :placeholder="$t('dashboard.customDomain.placeholder')"
                      class="flex-1 px-2 py-3.5 bg-transparent border-none text-white text-sm focus:outline-none"
                      :disabled="customDomain.loading"
                    />
                  </div>
                  <button 
                    @click="submitDomainRequest" 
                    class="px-6 py-3.5 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl text-white text-sm font-semibold hover:-translate-y-0.5 shadow-lg shadow-amber-500/30 hover:shadow-amber-500/40 transition-all flex items-center gap-2 justify-center whitespace-nowrap disabled:opacity-60 disabled:cursor-not-allowed disabled:transform-none"
                    :disabled="customDomain.loading || !customDomain.newDomain"
                  >
                    {{ customDomain.loading ? '⏳' : '🚀' }}
                    {{ customDomain.loading ? $t('dashboard.customDomain.sending') : $t('dashboard.customDomain.submit') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'
import { useI18n } from 'vue-i18n'
import { useApi } from '~/composables/useApi'

const props = defineProps<{
  user: any
}>()

const emit = defineEmits(['open-qr', 'refresh'])

const { t } = useI18n()
const toast = useToast()
const { fetchUser } = useAuth()

// Theme options (icons only, names come from translations)
const themes = [
  { id: 'grid', icon: '📦' },
  { id: 'hero', icon: '✨' },
  { id: 'list', icon: '📝' },
  { id: 'carousel', icon: '🎠' },
  { id: 'immersive', icon: '🏛️' },
  { id: 'technical', icon: '🔬' },
  { id: 'storytelling', icon: '📚' },
  { id: 'instagram', icon: '📱' },
  { id: 'cinematic', icon: '🎬' }
]

// State
const localCompanyForm = ref({
  company_name: '',
  company_description: '',
  company_logo: ''
})

const localShowroomForm = ref({
  showroom_enabled: false,
  showroom_slug: '',
  showroom_visibility: 'public',
  showroom_private_token: '',
  showroom_password: '',
  showroom_theme: 'grid',
  showroom_intro_enabled: false,
  theme_color: '#6366f1',
  showroom_banner: ''
})

const logoFile = ref<File | null>(null)
const bannerFile = ref<File | null>(null)
const newShowroomPassword = ref('')
const showroomLoading = ref(false)

const customDomain = ref<{ request: any; newDomain: string; loading: boolean }>({
  request: null,
  newDomain: '',
  loading: false
})

const slugStatus = ref<'idle' | 'checking' | 'available' | 'taken'>('idle')
let slugCheckTimeout: any = null

const origin = ref('')

onMounted(async () => {
  origin.value = window.location.origin
  syncLocalForms()
  if (props.user?.plan === 'enterprise') {
    await fetchCustomDomain()
  }
})

watch(() => props.user, (newUser) => {
  if (newUser) syncLocalForms()
}, { deep: true })

const syncLocalForms = () => {
  if (!props.user) return
  
  localCompanyForm.value = { 
    company_name: props.user.company_name || '',
    company_description: props.user.company_description || '',
    company_logo: props.user.company_logo || ''
  }
  
  localShowroomForm.value = {
    showroom_enabled: Boolean(props.user.showroom_enabled),
    showroom_slug: props.user.showroom_slug || '',
    showroom_visibility: props.user.showroom_visibility || 'public',
    showroom_private_token: props.user.showroom_private_token || '',
    showroom_password: '',
    theme_color: props.user.theme_color || '#6366f1',
    showroom_banner: props.user.showroom_banner || '',
    showroom_theme: props.user.showroom_theme || 'grid',
    showroom_intro_enabled: Boolean(props.user.showroom_intro_enabled)
  }
}

// Computed
const showroomUrl = computed(() => {
  if (localShowroomForm.value.showroom_slug) {
    return `${origin.value}/showroom/${localShowroomForm.value.showroom_slug}`
  }
  return ''
})

const privateShowroomUrl = computed(() => {
  if (!localShowroomForm.value.showroom_private_token) return ''
  return `${origin.value}/presentation/${localShowroomForm.value.showroom_private_token}`
})

// Actions
const handleLogoChange = (e: Event) => {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (file) logoFile.value = file
}

const updateProfile = async () => {
  try {
    const formData = new FormData()
    formData.append('company_name', localCompanyForm.value.company_name || '')
    formData.append('company_description', localCompanyForm.value.company_description || '')
    
    if (logoFile.value) {
      formData.append('company_logo', logoFile.value)
    }

    await useApi('/api/user/profile', {
      method: 'POST',
      body: formData
    })
    
    toast.success(t('dashboard.settings.profile.success'))
    logoFile.value = null
    await fetchUser()
    emit('refresh')
  } catch (e: any) {
    toast.error(t('dashboard.settings.profile.error'))
  }
}

const handleBannerChange = (e: Event) => {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (file) bannerFile.value = file
}

const removeBanner = async () => {
  try {
    await useApi('/api/user/profile', {
      method: 'POST',
      body: { showroom_banner: null }
    })
    localShowroomForm.value.showroom_banner = ''
    await fetchUser()
    toast.success(t('dashboard.banner.deleted'))
  } catch (e) {
    toast.error(t('dashboard.banner.deleteError'))
  }
}

const updateShowroom = async () => {
  showroomLoading.value = true
  try {
    const formData = new FormData()
    formData.append('showroom_enabled', localShowroomForm.value.showroom_enabled ? '1' : '0')
    formData.append('showroom_slug', localShowroomForm.value.showroom_slug)
    formData.append('showroom_visibility', localShowroomForm.value.showroom_visibility)
    formData.append('theme_color', localShowroomForm.value.theme_color)
    formData.append('showroom_theme', localShowroomForm.value.showroom_theme)
    formData.append('showroom_intro_enabled', localShowroomForm.value.showroom_intro_enabled ? '1' : '0')
    
    if (newShowroomPassword.value) {
      formData.append('showroom_password', newShowroomPassword.value)
    }
    
    if (bannerFile.value) {
      formData.append('showroom_banner', bannerFile.value)
    }

    const result = await useApi<any>('/api/user/showroom', {
      method: 'POST',
      body: formData
    })
    
    if (result.private_link) {
      localShowroomForm.value.showroom_private_token = result.private_link.split('/').pop() || ''
    }

    toast.success(t('dashboard.settings.showroom.success'))
    bannerFile.value = null
    newShowroomPassword.value = ''
    await fetchUser()
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.settings.showroom.error'))
  } finally {
    showroomLoading.value = false
  }
}

const copyShowroomUrl = () => {
  if (showroomUrl.value) {
    navigator.clipboard.writeText(showroomUrl.value)
    toast.success(t('dashboard.settings.showroom.linkCopied'))
  }
}

const copyPrivateLink = () => {
  if (privateShowroomUrl.value) {
    navigator.clipboard.writeText(privateShowroomUrl.value)
    toast.success(t('dashboard.settings.showroom.privateLinkCopied'))
  }
}

const copyEmbedCode = () => {
  const code = `<iframe src="${showroomUrl.value}?embed=true" width="100%" height="600px" frameborder="0" allow="camera; microphone; fullscreen; accelerometer; gyroscope; magnetometer" allowfullscreen></iframe>`
  navigator.clipboard.writeText(code)
  toast.success(t('dashboard.settings.showroom.embedCopied'))
}

const openShowroomQR = () => {
  if (!showroomUrl.value) return
  emit('open-qr', {
    url: showroomUrl.value,
    title: 'Showroom',
    filename: 'qr-showroom'
  })
}

const fetchCustomDomain = async () => {
  try {
    const response = await useApi<any>('/api/custom-domain/status')
    if (response.allowed && response.request) {
      customDomain.value.request = response.request
    }
  } catch (e) {
    console.error('Failed to fetch custom domain status', e)
  }
}

const submitDomainRequest = async () => {
  if (!customDomain.value.newDomain) return
  
  customDomain.value.loading = true
  try {
    const res = await useApi<any>('/api/custom-domain/request', {
      method: 'POST',
      body: { domain: customDomain.value.newDomain }
    })
    
    customDomain.value.request = res.request
    customDomain.value.newDomain = ''
    toast.success(t('dashboard.customDomain.success'))
    emit('refresh')
  } catch (e: any) {
    toast.error(e.data?.message || t('dashboard.customDomain.error'))
  } finally {
    customDomain.value.loading = false
  }
}

const isThemeLocked = (themeId: string) => {
  if (themeId === 'grid') return false
  return props.user?.plan === 'free'
}

const selectTheme = (themeId: string) => {
  if (isThemeLocked(themeId)) {
    toast.error(t('dashboard.settings.themes.locked'))
    return
  }
  localShowroomForm.value.showroom_theme = themeId
}

const checkSlugAvailability = () => {
  if (slugCheckTimeout) clearTimeout(slugCheckTimeout)
  slugStatus.value = 'checking'
  
  slugCheckTimeout = setTimeout(async () => {
    if (!localShowroomForm.value.showroom_slug) {
      slugStatus.value = 'idle'
      return
    }
    
    try {
      const res = await useApi<{available: boolean}>('/api/user/check-slug', {
        method: 'POST',
        body: { slug: localShowroomForm.value.showroom_slug }
      })
      slugStatus.value = res.available ? 'available' : 'taken'
    } catch (e) {
      console.error(e)
      slugStatus.value = 'idle'
    }
  }, 500)
}

const resetDomainRequest = () => {
  customDomain.value.request = null
  customDomain.value.newDomain = ''
}
</script>
