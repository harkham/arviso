<template>
  <header class="h-[80px] w-full fixed top-0 left-0 z-50 bg-slate-900/70 backdrop-blur-md border-b border-white/10">
    <div class="max-w-[1200px] mx-auto px-5 h-full flex items-center justify-between">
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

          <div class="relative">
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
  </header>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuth } from '~/composables/useAuth'

const { user, token, logout, fetchUser } = useAuth()
const showMenu = ref(false)

// Initials computed for reactivity
const userInitials = computed(() => {
  return user.value?.name?.charAt(0) || '?'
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


