<template>
  <div class="flex flex-col gap-4">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
      <h1 class="text-xl font-bold bg-gradient-to-br from-white to-slate-300 bg-clip-text text-transparent">⚙️ {{ $t('dashboard.settings.title') }}</h1>
    </div>

    <!-- Unified Settings Card with Tabs -->
    <section class="bg-slate-800/50 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden">
      <!-- Tab Navigation -->
      <div class="flex border-b border-white/10 bg-black/20">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          class="flex items-center gap-2 px-4 py-3 text-sm font-medium transition-all relative"
          :class="activeTab === tab.id 
            ? 'text-white bg-white/5' 
            : 'text-slate-400 hover:text-white hover:bg-white/5'"
        >
          <span>{{ tab.icon }}</span>
          <span class="hidden sm:inline">{{ tab.label }}</span>
          <div v-if="activeTab === tab.id" class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-500"></div>
        </button>
      </div>

      <!-- Tab Content -->
      <div class="p-5 sm:p-6">
        <!-- Profile Tab -->
        <div v-show="activeTab === 'profile'">
          <form @submit.prevent="updateProfile" class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4 items-start">
              <!-- Logo Upload - Compact -->
              <div class="flex flex-col items-center gap-1.5">
                <div class="relative w-16 h-16 rounded-xl overflow-hidden bg-white/5 border border-dashed border-white/20 group hover:border-indigo-500 transition-all cursor-pointer" :class="{ 'border-solid border-white/10': localCompanyForm.company_logo }">
                  <img v-if="localCompanyForm.company_logo" :src="getLogoUrl()" alt="Logo" class="w-full h-full object-cover" />
                  <div v-else class="flex items-center justify-center h-full opacity-50">
                    <span class="text-xl">📷</span>
                  </div>
                  <label class="absolute inset-0 bg-black/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                    <input type="file" @change="handleLogoChange" accept="image/*" hidden />
                    <span class="text-white text-xs">{{ $t('dashboard.settings.profile.logoChange') }}</span>
                  </label>
                </div>
                <span class="text-[9px] text-slate-500">PNG, JPG</span>
              </div>

              <!-- Form Fields - Compact -->
              <div class="flex-1 w-full space-y-3">
                <div>
                  <label class="block text-xs font-medium text-slate-300 mb-1">{{ $t('dashboard.settings.profile.companyName') }}</label>
                  <input
                    v-model="localCompanyForm.company_name"
                    type="text"
                    :placeholder="$t('dashboard.settings.profile.companyNamePlaceholder')"
                    class="w-full px-3 py-2 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-all placeholder-slate-600"
                  />
                </div>
                <div>
                  <label class="block text-xs font-medium text-slate-300 mb-1">{{ $t('dashboard.settings.profile.description') }} <span class="text-slate-500">({{ $t('dashboard.settings.profile.optional') }})</span></label>
                  <textarea
                    v-model="localCompanyForm.company_description"
                    rows="2"
                    :placeholder="$t('dashboard.settings.profile.descriptionPlaceholder')"
                    class="w-full px-3 py-2 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-all placeholder-slate-600 resize-none"
                  ></textarea>
                </div>
              </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-white/10">
              <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition-all">
                💾 {{ $t('dashboard.settings.profile.saveProfile') }}
              </button>
            </div>
          </form>
        </div>

        <!-- Showroom Tab -->
        <div v-show="activeTab === 'showroom'" class="space-y-6">
          <!-- Status & Main Toggle -->
          <div class="flex items-center justify-between p-4 bg-slate-800 border border-white/5 rounded-xl">
            <div>
              <h3 class="font-medium text-white">{{ localShowroomForm.showroom_enabled ? $t('dashboard.settings.showroom.statusActive') : $t('dashboard.settings.showroom.statusInactive') }}</h3>
              <p class="text-xs text-slate-400">{{ $t('dashboard.settings.showroom.statusInactive') }}</p>
            </div>
            <label class="relative inline-block w-12 h-6 cursor-pointer">
              <input type="checkbox" v-model="localShowroomForm.showroom_enabled" class="peer sr-only" />
              <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-emerald-500"></span>
              <span class="absolute top-1 left-1 bg-white w-4 h-4 rounded-full transition-all peer-checked:translate-x-6"></span>
            </label>
          </div>

          <div :class="{ 'opacity-50 pointer-events-none': !localShowroomForm.showroom_enabled }" class="space-y-6">
            
            <!-- SECTION 1: ADDRESSE & SÉCURITÉ -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <!-- Colonne Gauche: URL -->
              <div class="p-5 bg-slate-900/30 border border-white/5 rounded-xl space-y-4">
                <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider mb-2">🔗 {{ $t('dashboard.settings.showroom.urlLabel') }}</h3>
                
                <!-- URL Type Selection -->
                <div class="flex p-1 bg-black/20 rounded-lg">
                  <button type="button" @click="localShowroomForm.url_type = 'custom'" 
                    class="flex-1 py-1.5 text-xs font-medium rounded-md transition-all"
                    :class="localShowroomForm.url_type === 'custom' ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:text-white'">
                    {{ $t('dashboard.settings.showroom.urlTypes.custom') }}
                  </button>
                  <button type="button" @click="localShowroomForm.url_type = 'generated'" 
                    class="flex-1 py-1.5 text-xs font-medium rounded-md transition-all"
                    :class="localShowroomForm.url_type === 'generated' ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:text-white'">
                    {{ $t('dashboard.settings.showroom.urlTypes.generated') }}
                  </button>
                  <button type="button" @click="localShowroomForm.url_type = 'domain'" 
                    class="flex-1 py-1.5 text-xs font-medium rounded-md transition-all relative"
                    :class="localShowroomForm.url_type === 'domain' ? 'bg-amber-600 text-white shadow-lg' : 'text-slate-400 hover:text-white'">
                    {{ $t('dashboard.settings.showroom.urlTypes.domain') }}
                    <span v-if="user?.plan !== 'enterprise'" class="absolute -top-1.5 -right-1.5 px-1 bg-amber-500 text-[6px] font-bold text-white rounded">ENTERPRISE</span>
                  </button>
                </div>

                <!-- Custom URL Input -->
                <div v-if="localShowroomForm.url_type === 'custom'" class="space-y-2">
                  <div class="group flex items-center bg-slate-800 border transition-colors rounded-lg px-3 py-2" :class="slugStatus === 'taken' ? 'border-red-500/50' : 'border-white/10 focus-within:border-indigo-500'">
                    <span class="text-slate-500 text-sm select-none">arviso.com/s/</span>
                    <input
                      v-model="localShowroomForm.showroom_slug"
                      type="text"
                      :placeholder="$t('dashboard.settings.showroom.urlPlaceholder')"
                      class="flex-1 bg-transparent border-none text-white text-sm focus:outline-none ml-1 placeholder-slate-600"
                      @input="checkSlugAvailability"
                    />
                    <div class="ml-2">
                      <span v-if="slugStatus === 'checking'" class="text-amber-500 text-xs animate-pulse">...</span>
                      <span v-else-if="slugStatus === 'available'" class="text-emerald-500 text-xs">OK</span>
                      <span v-else-if="slugStatus === 'taken'" class="text-red-500 text-xs">Pris</span>
                    </div>
                  </div>
                  <p class="text-[10px] text-slate-500">{{ $t('dashboard.settings.showroom.slugHint') }}</p>
                </div>

                <!-- Generated URL Display -->
                <div v-else-if="localShowroomForm.url_type === 'generated'" class="p-3 bg-black/20 border border-white/5 rounded-lg">
                  <p class="text-xs text-slate-400 mb-1">{{ $t('dashboard.settings.showroom.privateLink') }} :</p>
                  <div class="flex items-center gap-2 font-mono text-xs text-indigo-300 break-all select-all">
                    {{ privateShowroomUrl || $t('dashboard.settings.showroom.savePending') }}
                  </div>
                </div>

                 <!-- Domain Info -->
                <div v-else-if="localShowroomForm.url_type === 'domain'" class="p-4 bg-gradient-to-br from-slate-900 to-amber-900/20 border border-amber-500/20 rounded-lg">
                  <div v-if="user?.plan !== 'enterprise'" class="text-center space-y-3">
                     <div class="inline-flex items-center gap-2 px-2 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full mb-1">
                        <span class="text-amber-400 text-[10px] font-bold tracking-wider">OPTION ENTERPRISE</span>
                     </div>
                     <h4 class="text-sm font-bold text-white">{{ $t('dashboard.customDomain.upsell.title') }}</h4>
                     <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $t('dashboard.customDomain.upsell.description') }}
                     </p>
                     
                     <!-- Preview Fake -->
                     <div class="mx-auto max-w-[200px] bg-slate-950 rounded border border-white/5 p-2 mt-2 opacity-80">
                        <div class="h-2 w-16 bg-white/10 rounded mb-2"></div>
                        <div class="h-1.5 w-full bg-indigo-500/20 rounded mb-1"></div>
                        <div class="h-1.5 w-2/3 bg-slate-800 rounded"></div>
                     </div>

                     <button @click="activeTab = 'domain'" class="w-full py-2 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 text-white text-xs font-bold rounded-lg shadow-lg shadow-amber-900/20 transition-all mt-2">
                        {{ $t('dashboard.customDomain.upsell.cta') }}
                     </button>
                  </div>
                  <div v-else class="text-center text-xs text-slate-300">
                    <p class="mb-2">{{ $t('dashboard.customDomain.active') }}</p>
                    <button @click="activeTab = 'domain'" class="text-indigo-400 underline hover:text-white transition-colors">{{ $t('dashboard.customDomain.change') }}</button>
                  </div>
                </div>

                <!-- Actions Rapides -->
                <div v-if="currentShowroomUrl" class="flex gap-2 pt-2">
                  <button type="button" @click="copyCurrentUrl" class="flex-1 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-xs font-medium text-white transition-colors border border-white/5">
                    📋 {{ $t('dashboard.settings.showroom.copy') }}
                  </button>
                  <button type="button" @click="openShowroomQR" class="flex-1 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-xs font-medium text-white transition-colors border border-white/5">
                    📱 {{ $t('dashboard.settings.showroom.qrCode') }}
                  </button>
                  <a :href="currentShowroomUrl" target="_blank" class="flex-1 py-2 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 rounded-lg text-xs font-medium text-center transition-colors border border-indigo-500/20 no-underline">
                    ↗️ {{ $t('dashboard.settings.showroom.open') }}
                  </a>
                </div>
              </div>

              <!-- Colonne Droite: Sécurité & Options -->
              <div class="space-y-4">
                 <!-- Password & Contact Row -->
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Password Card -->
                    <div class="p-5 bg-slate-900/30 border border-white/5 rounded-xl">
                       <div class="flex items-center justify-between mb-3">
                         <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider">🔒 {{ $t('dashboard.settings.showroom.visibility.password') }}</h3>
                         <label class="relative inline-block w-9 h-5 cursor-pointer">
                           <input type="checkbox" v-model="localShowroomForm.password_enabled" class="peer sr-only" />
                           <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-emerald-500"></span>
                           <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-all peer-checked:translate-x-4"></span>
                         </label>
                       </div>
                       
                       <div v-if="localShowroomForm.password_enabled">
                         <input type="password" v-model="newShowroomPassword" :placeholder="$t('dashboard.settings.showroom.passwordPlaceholder')" class="w-full px-3 py-2 bg-slate-800 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors" />
                         <p class="text-[10px] text-slate-500 mt-1.5 ml-1">🔒 {{ $t('dashboard.settings.showroom.passwordHint') }}</p>
                       </div>
                       <div v-else>
                         <p class="text-xs text-slate-500">{{ $t('dashboard.settings.showroom.visibility.publicDesc') }}</p>
                       </div>
                    </div>

                    <!-- Contact Card -->
                    <div class="p-5 bg-slate-900/30 border border-white/5 rounded-xl">
                       <div class="flex items-center justify-between mb-3">
                         <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider">✉️ {{ $t('dashboard.settings.showroom.contactMode') }}</h3>
                         <label class="relative inline-block w-9 h-5 cursor-pointer">
                           <input type="checkbox" v-model="localShowroomForm.showroom_contact_enabled" class="peer sr-only" />
                           <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-emerald-500"></span>
                           <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-all peer-checked:translate-x-4"></span>
                         </label>
                       </div>
                       
                       <div v-if="localShowroomForm.showroom_contact_enabled">
                         <input 
                           type="email" 
                           v-model="localShowroomForm.showroom_contact_email"
                           :placeholder="user.email"
                           class="w-full px-3 py-2 bg-slate-800 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-emerald-500 transition-colors"
                         />
                         <p class="text-[10px] text-slate-500 mt-1.5 ml-1">{{ $t('dashboard.settings.showroom.contactEmailHint') }}</p>
                       </div>
                       <div v-else>
                         <p class="text-xs text-slate-500">{{ $t('dashboard.settings.showroom.enableContact') }}</p>
                       </div>
                    </div>
                 </div>

                 <!-- Options Grid -->
                 <div class="grid grid-cols-3 gap-4">
                    <!-- Embed Box -->
                    <div class="p-4 bg-slate-900/30 border border-white/5 rounded-xl group hover:border-indigo-500/30 transition-colors">
                       <div class="flex items-center justify-between mb-2">
                          <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $t('dashboard.settings.showroom.embedTitle') }}</h3>
                          <span class="px-1.5 py-0.5 bg-indigo-500/20 text-indigo-400 text-[10px] font-bold rounded" v-if="user?.plan === 'free'">PRO</span>
                       </div>
                       <button @click="copyEmbedCode" class="w-full py-2 flex items-center justify-center gap-2 bg-black/20 hover:bg-black/40 border border-white/5 rounded-lg text-xs text-slate-300 transition-all font-mono">
                          <span>&lt;/&gt; Code</span>
                       </button>
                    </div>

                    <!-- Intro Page Box -->
                    <div class="p-4 bg-slate-900/30 border border-white/5 rounded-xl group hover:border-indigo-500/30 transition-colors relative overflow-hidden">
                       <div class="flex items-center justify-between mb-2 z-10 relative">
                          <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $t('dashboard.settings.showroom.introPage') }}</h3>
                          <span class="px-1.5 py-0.5 bg-indigo-500/20 text-indigo-400 text-[10px] font-bold rounded" v-if="user?.plan === 'free'">PRO</span>
                       </div>
                       <div class="flex items-center gap-2 z-10 relative">
                          <label class="relative inline-block w-8 h-4 cursor-pointer">
                            <input type="checkbox" v-model="localShowroomForm.showroom_intro_enabled" class="peer sr-only" :disabled="user?.plan === 'free'" />
                            <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-indigo-500 peer-disabled:opacity-50"></span>
                            <span class="absolute top-0.5 left-0.5 bg-white w-3 h-3 rounded-full transition-all peer-checked:translate-x-4"></span>
                          </label>
                          <span class="text-xs text-slate-300">{{ $t('dashboard.settings.showroom.showIntro') }}</span>
                       </div>
                    </div>

                    <!-- Studio Mode Box -->
                    <div class="p-4 bg-slate-900/30 border border-white/5 rounded-xl group hover:border-violet-500/30 transition-colors relative overflow-hidden">
                       <div class="flex items-center justify-between mb-2 z-10 relative">
                          <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $t('dashboard.settings.showroom.studioMode') }}</h3>
                          <span class="px-1.5 py-0.5 bg-violet-500/20 text-violet-400 text-[10px] font-bold rounded">AR</span>
                       </div>
                       <div class="flex items-center gap-2 z-10 relative">
                          <label class="relative inline-block w-8 h-4 cursor-pointer">
                            <input type="checkbox" v-model="localShowroomForm.showroom_studio_enabled" class="peer sr-only" />
                            <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-violet-500"></span>
                            <span class="absolute top-0.5 left-0.5 bg-white w-3 h-3 rounded-full transition-all peer-checked:translate-x-4"></span>
                          </label>
                          <span class="text-xs text-slate-300">{{ $t('dashboard.settings.showroom.enableStudio') }}</span>
                       </div>
                    </div>
                 </div>
              </div>
            </div>

            <!-- SECTION 2: APPARENCE & THÈME -->
            <div class="p-6 bg-slate-900/30 border border-white/5 rounded-xl space-y-6">
              <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider border-b border-white/5 pb-2">🎨 {{ $t('dashboard.settings.showroom.appearanceSection') }}</h3>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Color & Banner -->
                <div class="space-y-6">
                  <!-- Main Color -->
                  <div>
                    <label class="block text-xs font-medium text-slate-400 mb-2">{{ $t('dashboard.settings.showroom.themeColor') }}</label>
                    <div class="flex items-center gap-3">
                      <input type="color" v-model="localShowroomForm.theme_color" class="w-12 h-12 rounded-lg cursor-pointer bg-transparent border-none p-0" />
                      <div class="flex flex-col">
                        <span class="text-sm font-mono text-white">{{ localShowroomForm.theme_color }}</span>
                        <span class="text-xs text-slate-500">Hex Code</span>
                      </div>
                    </div>
                  </div>

                  <!-- Banner Upload -->
                  <div>
                    <label class="block text-xs font-medium text-slate-400 mb-2">{{ $t('dashboard.settings.showroom.bannerLabel') }}</label>
                    <div class="relative group w-full h-32 rounded-lg border-2 border-dashed border-white/10 hover:border-indigo-500/50 transition-colors overflow-hidden bg-black/20">
                      <img v-if="localShowroomForm.showroom_banner || bannerFile" 
                           :src="bannerFile ? URL.createObjectURL(bannerFile) : (localShowroomForm.showroom_banner.startsWith('http') ? localShowroomForm.showroom_banner : `/storage/${localShowroomForm.showroom_banner}`)" 
                           class="w-full h-full object-cover opacity-60 group-hover:opacity-40 transition-opacity" />
                      
                      <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl mb-1">🖼️</span>
                        <span class="text-xs text-slate-400 font-medium">{{ $t('dashboard.settings.showroom.bannerUpload') }}</span>
                      </div>
                      
                      <input type="file" accept="image/*" @change="handleBannerChange" class="absolute inset-0 opacity-0 cursor-pointer" />
                      
                      <button v-if="localShowroomForm.showroom_banner || bannerFile" @click.prevent="removeBanner" class="absolute top-2 right-2 p-1 bg-red-500/80 hover:bg-red-500 text-white rounded shadow-lg z-10 transition-colors">
                        🗑️
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Themes Grid -->
                <div>
                   <label class="block text-xs font-medium text-slate-400 mb-3">{{ $t('dashboard.settings.showroom.visualStyle') }}</label>
                   <div class="grid grid-cols-3 gap-3">
                      <button 
                        v-for="theme in themes" 
                        :key="theme.id"
                        @click="selectTheme(theme.id)"
                        class="relative aspect-video rounded-lg border transition-all flex flex-col items-center justify-center gap-1 group overflow-hidden"
                        :class="localShowroomForm.showroom_theme === theme.id ? 'bg-indigo-600/20 border-indigo-500 shadow-[0_0_15px_rgba(99,102,241,0.3)]' : 'bg-slate-800 border-white/5 hover:border-white/20'"
                      >
                         <span class="text-xl group-hover:scale-110 transition-transform duration-300">{{ theme.icon }}</span>
                         <span class="text-[10px] font-medium text-slate-300">{{ $t(`dashboard.settings.themes.${theme.id}.name`) }}</span>
                         
                         <!-- Locked Badge -->
                         <div v-if="isThemeLocked(theme.id)" class="absolute inset-0 bg-black/60 backdrop-blur-[1px] flex items-center justify-center z-10">
                            <span class="px-1.5 py-0.5 bg-indigo-500/20 border border-indigo-500/30 text-indigo-400 text-[8px] font-bold rounded backdrop-blur-md uppercase tracking-wide">PRO</span>
                         </div>
                         
                         <!-- Active Indicator -->
                         <div v-if="localShowroomForm.showroom_theme === theme.id" class="absolute top-1 right-1 w-2 h-2 bg-indigo-500 rounded-full shadow-lg shadow-indigo-500/50"></div>
                      </button>
                   </div>
                </div>
              </div>
            </div>

            <!-- Save Action Bar -->
            <div class="sticky bottom-0 -mx-6 -mb-6 p-4 bg-slate-900/90 backdrop-blur-md border-t border-white/10 flex justify-end items-center z-10 rounded-b-xl">
               <button @click="updateShowroom" :disabled="showroomLoading"
                 class="ml-auto flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white rounded-lg font-bold shadow-lg shadow-indigo-500/25 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                  <span v-if="showroomLoading" class="animate-spin">⏳</span>
                  <span>{{ $t('dashboard.settings.showroom.saveShowroom') }}</span>
               </button>
            </div>

          </div>
        </div>

        <!-- Domain Tab (Enterprise only + Upsell) -->
        <div v-show="activeTab === 'domain'">
          <!-- Upsell for Non-Enterprise -->
          <div v-if="user?.plan !== 'enterprise'" class="flex flex-col items-center justify-center py-8 text-center space-y-6">
             <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/20 mb-2">
                <span class="text-3xl">🌐</span>
             </div>
             
             <div class="max-w-md mx-auto space-y-2">
                <h3 class="text-xl font-bold text-white">{{ $t('dashboard.customDomain.upsell.title') }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                   {{ $t('dashboard.customDomain.upsell.description') }}
                </p>
             </div>

             <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-lg mx-auto py-4">
                <div class="p-4 bg-white/5 border border-white/5 rounded-xl flex flex-col items-center gap-2">
                   <span class="text-2xl">🏷️</span>
                   <span class="text-sm font-medium text-white">{{ $t('dashboard.customDomain.upsell.features.whitelabel.title') }}</span>
                   <span class="text-xs text-slate-500">{{ $t('dashboard.customDomain.upsell.features.whitelabel.desc') }}</span>
                </div>
                <div class="p-4 bg-white/5 border border-white/5 rounded-xl flex flex-col items-center gap-2">
                   <span class="text-2xl">🔒</span>
                   <span class="text-sm font-medium text-white">{{ $t('dashboard.customDomain.upsell.features.ssl.title') }}</span>
                   <span class="text-xs text-slate-500">{{ $t('dashboard.customDomain.upsell.features.ssl.desc') }}</span>
                </div>
             </div>

             <NuxtLink to="/pricing" class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-bold shadow-xl shadow-amber-500/20 hover:scale-105 transition-transform no-underline">
                {{ $t('dashboard.customDomain.upsell.cta') }}
             </NuxtLink>
             
             <p class="text-xs text-slate-500">{{ $t('dashboard.customDomain.upsell.footer') }}</p>
          </div>

          <!-- Enterprise User Content -->
          <div v-else class="space-y-4">
            <!-- DNS Info -->
            <div class="flex items-start gap-3 p-3 bg-blue-500/10 border border-blue-500/20 rounded-lg">
              <span>📋</span>
              <div>
                <strong class="block text-xs text-white mb-1">{{ $t('dashboard.customDomain.dnsTitle') }}</strong>
                <code class="inline-block px-2 py-1 bg-black/30 rounded text-xs text-blue-400">CNAME → arviso.com</code>
              </div>
            </div>

            <!-- Current Status -->
            <div v-if="customDomain.request" class="p-3 rounded-lg border" :class="{
              'border-amber-500/30 bg-amber-500/5': customDomain.request.status === 'pending',
              'border-emerald-500/30 bg-emerald-500/5': customDomain.request.status === 'active',
              'border-red-500/30 bg-red-500/5': customDomain.request.status === 'rejected'
            }">
              <div class="flex justify-between items-center">
                <span class="font-mono text-sm text-white">{{ customDomain.request.domain }}</span>
                <span class="px-2 py-1 rounded-full text-[10px] font-bold" :class="{
                  'bg-amber-500/20 text-amber-500': customDomain.request.status === 'pending',
                  'bg-emerald-500/20 text-emerald-500': customDomain.request.status === 'active',
                  'bg-red-500/20 text-red-500': customDomain.request.status === 'rejected'
                }">
                  {{ customDomain.request.status === 'pending' ? '⏳ Pending' : customDomain.request.status === 'active' ? '✅ Active' : '❌ Rejected' }}
                </span>
              </div>
              <button @click="resetDomainRequest" class="mt-2 text-xs text-slate-400 hover:text-white">🔄 {{ $t('dashboard.customDomain.change') }}</button>
            </div>

            <!-- Request Form -->
            <div v-else class="flex gap-2">
              <div class="flex-1 flex items-center bg-slate-900/50 border border-white/10 rounded-lg px-3">
                <span class="text-slate-500 text-xs">https://</span>
                <input v-model="customDomain.newDomain" type="text" :placeholder="$t('dashboard.customDomain.placeholder')" class="flex-1 px-2 py-2.5 bg-transparent border-none text-white text-sm focus:outline-none" />
              </div>
              <button @click="submitDomainRequest" class="px-4 py-2.5 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-400 disabled:opacity-50" :disabled="customDomain.loading || !customDomain.newDomain">
                {{ customDomain.loading ? '⏳' : '🚀' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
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

// Tabs - Showroom first, Domain tab visible for everyone (upsell for non-enterprise)
const activeTab = ref('showroom')
const tabs = computed(() => {
  return [
    { id: 'showroom', icon: '🎨', label: t('dashboard.settings.showroom.title') },
    { id: 'profile', icon: '🏢', label: t('dashboard.settings.profile.title') },
    { id: 'domain', icon: '🌐', label: t('dashboard.customDomain.title') }
  ]
})

// Themes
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
  showroom_studio_enabled: true,
  showroom_contact_enabled: true,
  showroom_contact_email: '',
  theme_color: '#6366f1',
  showroom_banner: '',
  url_type: 'custom' as 'custom' | 'generated' | 'domain',
  password_enabled: false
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
    showroom_intro_enabled: Boolean(props.user.showroom_intro_enabled),
    showroom_studio_enabled: props.user.showroom_studio_enabled !== false,
    showroom_contact_enabled: props.user.showroom_contact_enabled !== false,
    showroom_contact_email: props.user.showroom_contact_email || '',
    url_type: props.user.showroom_private_token ? 'generated' : 'custom',
    password_enabled: Boolean(props.user.showroom_password)
  }
}

// Helper to get logo URL (handle cloud vs local storage)
const getLogoUrl = () => {
  const logo = localCompanyForm.value.company_logo
  if (!logo) return ''
  if (logo.startsWith('http://') || logo.startsWith('https://')) return logo
  return `/storage/${logo}`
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
  return `${origin.value}/s/${localShowroomForm.value.showroom_private_token}`
})

// Custom domain URL
const customDomainUrl = computed(() => {
  if (!customDomain.value.request?.domain || customDomain.value.request?.status !== 'active') return ''
  const slug = localShowroomForm.value.showroom_slug || ''
  return `https://${customDomain.value.request.domain}/${slug}`
})

// Current URL based on type
const currentShowroomUrl = computed(() => {
  if (localShowroomForm.value.url_type === 'custom') {
    return showroomUrl.value
  } else if (localShowroomForm.value.url_type === 'domain') {
    return customDomainUrl.value || showroomUrl.value
  }
  return privateShowroomUrl.value
})

const copyCurrentUrl = () => {
  if (currentShowroomUrl.value) {
    navigator.clipboard.writeText(currentShowroomUrl.value)
    toast.success(t('dashboard.settings.showroom.linkCopied'))
  }
}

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
    formData.append('showroom_studio_enabled', localShowroomForm.value.showroom_studio_enabled ? '1' : '0')
    formData.append('showroom_contact_enabled', localShowroomForm.value.showroom_contact_enabled ? '1' : '0')
    formData.append('showroom_contact_email', localShowroomForm.value.showroom_contact_email || '')
    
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
  if (!currentShowroomUrl.value) return
  emit('open-qr', {
    url: currentShowroomUrl.value,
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
