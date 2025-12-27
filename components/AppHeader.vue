<template>
  <header class="w-full fixed top-0 left-0 z-50 bg-slate-900/70 backdrop-blur-md border-b border-white/10 flex flex-col">
    <PromoBanner v-if="route.path === '/'" />
    <div class="max-w-[1200px] mx-auto px-5 h-[80px] w-full flex items-center justify-between">
      <NuxtLink to="/" class="no-underline text-2xl font-bold tracking-tighter text-slate-50 flex items-center">
        <span class="bg-gradient-to-br from-white to-slate-400 bg-clip-text text-transparent">ARVISO</span>
        <span class="text-indigo-500 text-2xl leading-none">.</span>
      </NuxtLink>

      <nav class="hidden md:flex gap-6">
        <NuxtLink to="/pricing" class="text-slate-400 no-underline font-medium hover:text-white transition-colors">{{ $t('common.pricing') }}</NuxtLink>
      </nav>

      <div class="flex items-center gap-4 md:gap-5">
        <div class="flex items-center gap-2 md:gap-4" v-if="user || token">
          <NuxtLink to="/dashboard" class="hidden md:inline-block px-5 py-2.5 rounded-xl font-semibold text-sm text-slate-400 hover:text-white transition-colors">{{ $t('common.dashboard') }}</NuxtLink>
          
          <!-- Desktop Showroom Link -->
          <a
            v-if="showroomUrl && user?.showroom_enabled"
            :href="showroomUrl"
            target="_blank"
            class="hidden md:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-semibold text-sm bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20 hover:text-indigo-300 transition-all border border-indigo-500/20"
          >
            🏪 {{ $t('header.myShowroom') }}
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
          </a>

          <!-- Mobile Burger Menu Button -->
          <button @click="showMobileMenu = !showMobileMenu" class="md:hidden p-2 -mr-2 rounded-lg hover:bg-white/10 transition-colors">
            <svg v-if="!showMobileMenu" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <!-- Desktop User Menu -->
          <div class="relative hidden md:block">
            <button class="bg-transparent border-none cursor-pointer p-0" @click="showMenu = !showMenu">
              <span class="w-9 h-9 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-full flex items-center justify-center font-bold text-sm text-white uppercase">{{ userInitials }}</span>
            </button>
            <div v-if="showMenu" class="absolute top-[calc(100%+8px)] right-0 bg-[#0f172a] border border-white/10 rounded-xl min-w-[180px] p-2 shadow-2xl z-50" @click="showMenu = false">
              <NuxtLink to="/dashboard/profile" class="block w-full px-3.5 py-2.5 bg-transparent text-white no-underline text-sm text-left rounded-lg cursor-pointer hover:bg-white/10 transition-colors">👤 {{ $t('header.profile') }}</NuxtLink>
              <NuxtLink to="/dashboard/subscription" class="block w-full px-3.5 py-2.5 bg-transparent text-white no-underline text-sm text-left rounded-lg cursor-pointer hover:bg-white/10 transition-colors">💳 {{ $t('header.subscription') }}</NuxtLink>
              <button @click="logout" class="block w-full px-3.5 py-2.5 bg-transparent text-red-500 text-sm text-left rounded-b-lg border-t border-white/10 mt-1 pt-3.5 hover:bg-red-500/10 transition-colors">🚪 {{ $t('common.logout') }}</button>
            </div>
          </div>
        </div>
        <div class="flex items-center gap-2" v-else>
          <NuxtLink to="/login" class="hidden md:inline-block px-5 py-2.5 rounded-xl font-semibold text-sm text-slate-400 hover:text-white transition-colors">{{ $t('common.login') }}</NuxtLink>
          <NuxtLink to="/signup" class="px-5 py-2.5 rounded-xl font-semibold text-sm bg-indigo-500 text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-700 hover:-translate-y-px transition-all">{{ $t('common.signup') }}</NuxtLink>
        </div>

        <!-- Language Switcher -->
        <button class="bg-transparent border border-white/10 text-xl cursor-pointer px-2.5 py-1.5 rounded-lg hover:bg-white/10 hover:scale-105 transition-all" @click="switchLocale">
          {{ locale === 'fr' ? '🇫🇷' : '🇬🇧' }}
        </button>
      </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div v-if="showMobileMenu && (user || token)" class="md:hidden absolute top-full left-0 right-0 bg-slate-900/95 backdrop-blur-xl border-b border-white/10 shadow-2xl">
        <nav class="p-4 space-y-1">
          <!-- Dashboard Link -->
          <NuxtLink
            to="/dashboard"
            @click="showMobileMenu = false"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-white no-underline hover:bg-white/10 transition-colors"
          >
            <span class="text-lg">📊</span>
            <span class="font-medium">{{ $t('common.dashboard') }}</span>
          </NuxtLink>

          <!-- Showroom Link -->
          <a
            v-if="showroomUrl && user?.showroom_enabled"
            :href="showroomUrl"
            target="_blank"
            @click="showMobileMenu = false"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-white no-underline hover:bg-white/10 transition-colors"
          >
            <span class="text-lg">🏪</span>
            <span class="font-medium">{{ $t('header.myShowroom') }}</span>
            <svg class="w-4 h-4 ml-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
          </a>

          <div class="border-t border-white/10 my-2"></div>

          <!-- Profile -->
          <NuxtLink
            to="/dashboard/profile"
            @click="showMobileMenu = false"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-white no-underline hover:bg-white/10 transition-colors"
          >
            <span class="text-lg">👤</span>
            <span class="font-medium">{{ $t('header.profile') }}</span>
          </NuxtLink>

          <!-- Subscription -->
          <NuxtLink
            to="/dashboard/subscription"
            @click="showMobileMenu = false"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-white no-underline hover:bg-white/10 transition-colors"
          >
            <span class="text-lg">💳</span>
            <span class="font-medium">{{ $t('header.subscription') }}</span>
          </NuxtLink>

          <div class="border-t border-white/10 my-2"></div>

          <!-- Logout -->
          <button
            @click="logout(); showMobileMenu = false"
            class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition-colors"
          >
            <span class="text-lg">🚪</span>
            <span class="font-medium">{{ $t('common.logout') }}</span>
          </button>
        </nav>
      </div>
    </transition>
  </header>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useAuth } from '~/composables/useAuth'

const route = useRoute()
const { user, token, logout, fetchUser } = useAuth()
const showMenu = ref(false)
const showMobileMenu = ref(false)

// Initials computed for reactivity
const userInitials = computed(() => {
  return user.value?.name?.charAt(0) || '?'
})

// Showroom URL based on user settings
const showroomUrl = computed(() => {
  if (!user.value) return null

  const baseUrl = window?.location?.origin || ''

  // If user has a custom slug (public URL)
  if (user.value.showroom_slug) {
    return `${baseUrl}/showroom/${user.value.showroom_slug}`
  }

  // If user has a private token (generated URL)
  if (user.value.showroom_private_token) {
    return `${baseUrl}/s/${user.value.showroom_private_token}`
  }

  return null
})

// Ensure user data is present on mount
onMounted(async () => {
  if (token.value && !user.value) {
    await fetchUser()
  }
})

// i18n
const { locale, setLocale } = useI18n()

const switchLocale = () => {
  setLocale(locale.value === 'fr' ? 'en' : 'fr')
}
</script>


