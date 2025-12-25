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
      <div class="p-4">
        <!-- Profile Tab -->
        <div v-show="activeTab === 'profile'">
          <form @submit.prevent="updateProfile" class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4 items-start">
              <!-- Logo Upload - Compact -->
              <div class="flex flex-col items-center gap-1.5">
                <div class="relative w-16 h-16 rounded-xl overflow-hidden bg-white/5 border border-dashed border-white/20 group hover:border-indigo-500 transition-all cursor-pointer" :class="{ 'border-solid border-white/10': localCompanyForm.company_logo }">
                  <img v-if="localCompanyForm.company_logo" :src="`/storage/${localCompanyForm.company_logo}`" alt="Logo" class="w-full h-full object-cover" />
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
        <div v-show="activeTab === 'showroom'" class="space-y-4">
          <!-- Enable Toggle + Status -->
          <div class="flex items-center justify-between p-3 rounded-lg" :class="localShowroomForm.showroom_enabled ? 'bg-emerald-500/10 border border-emerald-500/20' : 'bg-white/5 border border-white/10'">
            <div class="flex items-center gap-2">
              <span>{{ localShowroomForm.showroom_enabled ? '✅' : '🌙' }}</span>
              <span class="text-sm text-white">{{ localShowroomForm.showroom_enabled ? $t('dashboard.settings.showroom.statusActive') : $t('dashboard.settings.showroom.statusInactive') }}</span>
            </div>
            <label class="relative inline-block w-10 h-5 cursor-pointer">
              <input type="checkbox" v-model="localShowroomForm.showroom_enabled" class="peer sr-only" />
              <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-emerald-500"></span>
              <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-all peer-checked:translate-x-5"></span>
            </label>
          </div>

          <div :class="{ 'opacity-50 pointer-events-none': !localShowroomForm.showroom_enabled }">
            <!-- URL TYPE SECTION -->
            <div class="mb-4 p-3 bg-slate-900/30 rounded-xl border border-white/5">
              <label class="block text-xs font-medium text-white mb-2">🔗 Type d'URL</label>
              
              <!-- URL Type Toggle -->
              <div class="grid grid-cols-3 gap-2 mb-3">
                <button
                  type="button"
                  @click="localShowroomForm.url_type = 'custom'"
                  class="flex items-center justify-center gap-1.5 px-2 py-2.5 bg-slate-900/40 border rounded-lg text-[11px] transition-all"
                  :class="localShowroomForm.url_type === 'custom' ? 'border-indigo-500 bg-indigo-500/10 text-white' : 'border-white/10 text-slate-400 hover:bg-white/5'"
                >
                  <span>✏️</span>
                  <span>Personnalisée</span>
                </button>
                <button
                  type="button"
                  @click="localShowroomForm.url_type = 'generated'"
                  class="flex items-center justify-center gap-1.5 px-2 py-2.5 bg-slate-900/40 border rounded-lg text-[11px] transition-all"
                  :class="localShowroomForm.url_type === 'generated' ? 'border-indigo-500 bg-indigo-500/10 text-white' : 'border-white/10 text-slate-400 hover:bg-white/5'"
                >
                  <span>🔗</span>
                  <span>Lien unique</span>
                </button>
                <button
                  type="button"
                  @click="user?.plan === 'enterprise' ? localShowroomForm.url_type = 'domain' : null"
                  class="relative flex items-center justify-center gap-1.5 px-2 py-2.5 bg-slate-900/40 border rounded-lg text-[11px] transition-all"
                  :class="[
                    localShowroomForm.url_type === 'domain' ? 'border-amber-500 bg-amber-500/10 text-white' : 'border-white/10 text-slate-400',
                    user?.plan !== 'enterprise' ? 'opacity-70 cursor-not-allowed' : 'hover:bg-white/5'
                  ]"
                >
                  <span v-if="user?.plan !== 'enterprise'" class="absolute -top-1.5 -right-1.5 px-1 py-0.5 bg-amber-500 text-[7px] text-white font-bold rounded">ENTERPRISE</span>
                  <span>🌐</span>
                  <span>Domaine</span>
                </button>
              </div>

              <!-- Custom URL Input -->
              <div v-if="localShowroomForm.url_type === 'custom'" class="space-y-2">
                <!-- Custom Domain for Enterprise -->
                <div v-if="user?.plan === 'enterprise' && customDomain.request?.status === 'active'" class="flex items-center bg-emerald-500/10 border border-emerald-500/20 rounded-lg px-2">
                  <span class="text-emerald-400 text-xs font-mono">https://{{ customDomain.request.domain }}/</span>
                  <input
                    v-model="localShowroomForm.showroom_slug"
                    type="text"
                    placeholder="mon-showroom"
                    class="flex-1 px-1 py-2 bg-transparent border-none text-white text-sm focus:outline-none"
                    @input="checkSlugAvailability"
                  />
                  <span v-if="slugStatus === 'available'" class="text-emerald-500 text-xs">✅</span>
                  <span v-else-if="slugStatus === 'taken'" class="text-red-500 text-xs">❌</span>
                </div>
                <!-- Standard custom URL -->
                <div v-else class="flex items-center bg-slate-900/50 border rounded-lg px-2 transition-all focus-within:border-indigo-500" :class="slugStatus === 'taken' ? 'border-red-500/50' : 'border-white/10'">
                  <span class="text-slate-500 text-xs">/showroom/</span>
                  <input
                    v-model="localShowroomForm.showroom_slug"
                    type="text"
                    placeholder="mon-entreprise"
                    class="flex-1 px-1 py-2 bg-transparent border-none text-white text-sm focus:outline-none"
                    @input="checkSlugAvailability"
                  />
                  <span v-if="slugStatus === 'checking'" class="text-amber-500 text-xs">...</span>
                  <span v-else-if="slugStatus === 'available'" class="text-emerald-500 text-xs">✅</span>
                  <span v-else-if="slugStatus === 'taken'" class="text-red-500 text-xs">❌</span>
                </div>
                <!-- Enterprise: Domain upsell -->
                <div v-if="user?.plan === 'enterprise' && !customDomain.request" class="text-[10px] text-amber-400">
                  💡 <button type="button" @click="activeTab = 'domain'" class="underline hover:text-amber-300">Configurer votre domaine personnalisé</button>
                </div>
                <div v-else-if="user?.plan !== 'enterprise'" class="text-[10px] text-slate-500">
                  🌐 Passez en Enterprise pour utiliser votre propre domaine
                </div>
              </div>

              <!-- Generated URL Display -->
              <div v-else-if="localShowroomForm.url_type === 'generated'" class="p-2 bg-indigo-500/10 border border-indigo-500/20 rounded-lg">
                <div class="flex items-center gap-2 mb-1">
                  <span class="text-indigo-400 text-xs font-bold">🔗 Lien unique généré</span>
                </div>
                <div v-if="privateShowroomUrl" class="flex gap-1">
                  <input type="text" :value="privateShowroomUrl" readonly class="flex-1 px-2 py-1.5 bg-black/20 border border-indigo-500/20 rounded text-slate-300 text-xs font-mono" />
                  <button type="button" @click="copyPrivateLink" class="px-2 py-1.5 bg-indigo-500/20 text-indigo-400 rounded text-xs hover:bg-indigo-500/30">📋</button>
                </div>
                <p v-else class="text-slate-400 text-xs m-0">💡 Sauvegardez pour générer votre lien unique</p>
              </div>

              <!-- Custom Domain Display -->
              <div v-else-if="localShowroomForm.url_type === 'domain'" class="p-3 bg-gradient-to-br from-amber-500/10 to-orange-500/5 border border-amber-500/20 rounded-lg">
                <!-- For Enterprise with active domain -->
                <template v-if="user?.plan === 'enterprise' && customDomain.request?.status === 'active'">
                  <div class="flex items-center gap-2 mb-2">
                    <span class="text-amber-400 text-xs font-bold">🌐 Votre domaine personnalisé</span>
                    <span class="px-1.5 py-0.5 bg-emerald-500/20 text-emerald-400 text-[9px] rounded">ACTIF</span>
                  </div>
                  <div class="flex items-center bg-black/20 border border-amber-500/20 rounded-lg px-2">
                    <span class="text-amber-400 text-xs font-mono">https://{{ customDomain.request.domain }}/</span>
                    <input
                      v-model="localShowroomForm.showroom_slug"
                      type="text"
                      placeholder="showroom"
                      class="flex-1 px-1 py-2 bg-transparent border-none text-white text-sm focus:outline-none"
                      @input="checkSlugAvailability"
                    />
                  </div>
                </template>
                <!-- For Enterprise without domain configured -->
                <template v-else-if="user?.plan === 'enterprise' && !customDomain.request">
                  <div class="flex items-center gap-2 mb-2">
                    <span class="text-amber-400 text-xs font-bold">🌐 Domaine personnalisé</span>
                    <span class="px-1.5 py-0.5 bg-amber-500/20 text-amber-400 text-[9px] rounded">À CONFIGURER</span>
                  </div>
                  <p class="text-slate-400 text-xs mb-2">Configurez votre propre domaine pour une URL professionnelle.</p>
                  <button type="button" @click="activeTab = 'domain'" class="w-full px-3 py-2 bg-amber-500/20 text-amber-400 rounded-lg text-xs font-medium hover:bg-amber-500/30 transition-all">
                    ⚙️ Configurer mon domaine
                  </button>
                </template>
                <!-- Upsell for non-Enterprise users -->
                <template v-else>
                  <div class="flex items-center gap-2 mb-2">
                    <span class="text-amber-400 text-xs font-bold">🌐 Domaine personnalisé</span>
                    <span class="px-1.5 py-0.5 bg-amber-500 text-white text-[9px] font-bold rounded">ENTERPRISE</span>
                  </div>
                  <p class="text-slate-400 text-xs mb-2">Utilisez votre propre nom de domaine pour un branding professionnel.</p>
                  <!-- Example Preview -->
                  <div class="p-2 bg-black/20 border border-amber-500/10 rounded-lg mb-2">
                    <div class="text-[10px] text-slate-500 mb-1">Exemple :</div>
                    <div class="font-mono text-xs text-amber-300">https://<span class="text-white">showroom.votre-marque.com</span></div>
                  </div>
                  <NuxtLink to="/pricing" class="flex items-center justify-center gap-2 w-full px-3 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-lg text-xs font-medium hover:from-amber-400 hover:to-orange-400 transition-all no-underline">
                    ✨ Passer à Enterprise
                  </NuxtLink>
                </template>
              </div>

              <!-- Quick Actions -->
              <div v-if="currentShowroomUrl" class="flex flex-wrap gap-2 mt-2">
                <button type="button" @click="copyCurrentUrl" class="px-2 py-1 bg-white/10 rounded text-xs text-white hover:bg-white/20">📋 Copier</button>
                <button type="button" @click="openShowroomQR" class="px-2 py-1 bg-white/10 rounded text-xs text-white hover:bg-white/20">📱 QR</button>
                <a :href="currentShowroomUrl" target="_blank" class="px-2 py-1 bg-indigo-600 rounded text-xs text-white hover:bg-indigo-500 no-underline">🔗 Ouvrir</a>
              </div>
            </div>

            <!-- PASSWORD PROTECTION (Independent) -->
            <div class="mb-4 p-3 bg-slate-900/30 rounded-xl border border-white/5">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span>🔑</span>
                  <span class="text-xs font-medium text-white">Protection par mot de passe</span>
                </div>
                <label class="relative inline-block w-9 h-5 cursor-pointer">
                  <input type="checkbox" v-model="localShowroomForm.password_enabled" class="peer sr-only" />
                  <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-indigo-500"></span>
                  <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-all peer-checked:translate-x-4"></span>
                </label>
              </div>
              <div v-if="localShowroomForm.password_enabled" class="mt-2">
                <input type="password" v-model="newShowroomPassword" placeholder="Définir un mot de passe..." class="w-full px-3 py-2 bg-slate-900/50 border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-indigo-500" />
                <p class="text-[10px] text-slate-500 mt-1">Laissez vide pour conserver le mot de passe actuel</p>
              </div>
            </div>

            <!-- Appearance Grid -->
            <div class="grid grid-cols-3 gap-3 mb-4">
              <!-- Theme Color -->
              <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Couleur</label>
                <div class="flex items-center gap-2 p-2 bg-slate-900/50 border border-white/10 rounded-lg">
                  <input type="color" v-model="localShowroomForm.theme_color" class="w-6 h-6 rounded border-none cursor-pointer bg-transparent" />
                  <span class="font-mono text-xs text-slate-400">{{ localShowroomForm.theme_color }}</span>
                </div>
              </div>
              <!-- Intro Toggle -->
              <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Intro
                  <span v-if="user?.plan === 'free'" class="px-1 py-0.5 bg-indigo-500 text-[7px] text-white rounded ml-1">PRO</span>
                </label>
                <div class="flex items-center gap-2 p-2 bg-slate-900/50 border border-white/10 rounded-lg h-[38px]">
                  <span class="text-sm">🎬</span>
                  <label class="relative inline-block w-8 h-4 ml-auto" :class="user?.plan === 'free' ? 'opacity-50' : 'cursor-pointer'">
                    <input type="checkbox" v-model="localShowroomForm.showroom_intro_enabled" class="peer sr-only" :disabled="user?.plan === 'free'" />
                    <span class="absolute inset-0 bg-white/10 rounded-full transition-all peer-checked:bg-indigo-500"></span>
                    <span class="absolute top-0.5 left-0.5 bg-white w-3 h-3 rounded-full transition-all peer-checked:translate-x-4"></span>
                  </label>
                </div>
              </div>
              <!-- Banner -->
              <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Bannière</label>
                <div class="border border-dashed border-white/10 rounded-lg overflow-hidden hover:border-indigo-500 transition-colors bg-white/[0.02] h-[38px]">
                  <div v-if="localShowroomForm.showroom_banner" class="relative group h-full">
                    <img :src="`/storage/${localShowroomForm.showroom_banner}`" alt="Banner" class="w-full h-full object-cover" />
                    <button type="button" @click="removeBanner" class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-black/60 text-white hover:bg-red-500 flex items-center justify-center text-[10px]">✕</button>
                  </div>
                  <label v-else class="flex items-center justify-center gap-1 h-full cursor-pointer hover:bg-white/5 transition-colors">
                    <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                    <span class="text-sm">🖼️</span>
                    <span class="text-[10px] text-slate-400">Ajouter</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Theme Selector - Compact Grid -->
            <div class="mb-4">
              <label class="block text-xs font-medium text-slate-300 mb-2">{{ $t('dashboard.settings.showroom.themeLabel') }}</label>
              <div class="grid grid-cols-5 sm:grid-cols-9 gap-1.5">
                <div
                  v-for="theme in themes"
                  :key="theme.id"
                  class="relative flex flex-col items-center gap-0.5 p-1.5 bg-slate-900/40 border rounded-lg cursor-pointer transition-all hover:bg-white/5"
                  :class="[
                    localShowroomForm.showroom_theme === theme.id ? 'border-indigo-500 bg-indigo-500/10' : 'border-white/10',
                    isThemeLocked(theme.id) ? 'opacity-60' : ''
                  ]"
                  @click="selectTheme(theme.id)"
                >
                  <div v-if="isThemeLocked(theme.id)" class="absolute -top-1 -right-1 bg-indigo-500 text-white text-[6px] font-bold px-0.5 rounded">PRO</div>
                  <span class="text-base">{{ theme.icon }}</span>
                  <span class="text-[8px] text-slate-400 text-center leading-tight">{{ $t(`dashboard.settings.themes.${theme.id}.name`) }}</span>
                </div>
              </div>
            </div>

            <!-- Embed Code (Pro) -->
            <div v-if="['pro', 'enterprise'].includes(user?.plan)" class="p-2 bg-black/20 border border-white/10 rounded-lg">
              <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-medium text-white">🔌 Embed</span>
                <button type="button" @click="copyEmbedCode" class="text-xs text-indigo-400 hover:text-indigo-300">📋 Copy</button>
              </div>
              <code class="block font-mono text-[9px] text-indigo-300 break-all">&lt;iframe src="{{ currentShowroomUrl }}?embed=true" ...&gt;</code>
            </div>
          </div>

          <!-- Save Button -->
          <div class="flex justify-end pt-3 border-t border-white/10">
            <button @click="updateShowroom" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition-all disabled:opacity-50" :disabled="showroomLoading">
              {{ showroomLoading ? '⏳' : '💾' }} {{ $t('dashboard.settings.showroom.saveShowroom') }}
            </button>
          </div>
        </div>

        <!-- Domain Tab -->
        <div v-show="activeTab === 'domain'">
          <div v-if="user?.plan !== 'enterprise'" class="text-center py-8">
            <div class="text-4xl mb-3">🌐</div>
            <p class="text-slate-400 text-sm mb-4">{{ $t('dashboard.customDomain.upgradePrompt') }}</p>
            <NuxtLink to="/pricing" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium no-underline hover:bg-amber-400">
              Passer Enterprise
            </NuxtLink>
          </div>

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

// Tabs
const activeTab = ref('profile')
const tabs = computed(() => [
  { id: 'profile', icon: '🏢', label: t('dashboard.settings.profile.title') },
  { id: 'showroom', icon: '🎨', label: t('dashboard.settings.showroom.title') },
  { id: 'domain', icon: '🌐', label: t('dashboard.customDomain.title') }
])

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
    url_type: props.user.showroom_private_token ? 'generated' : 'custom',
    password_enabled: Boolean(props.user.showroom_password)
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
