<script setup lang="ts">
import { ref } from 'vue'

const isVisible = ref(true)
</script>

<template>
  <transition
    enter-active-class="transition ease-out duration-300 transform"
    enter-from-class="-translate-y-full"
    enter-to-class="translate-y-0"
    leave-active-class="transition ease-in duration-200 transform"
    leave-from-class="translate-y-0"
    leave-to-class="-translate-y-full"
  >
    <div v-if="isVisible" class="bg-gradient-to-r from-indigo-900 via-purple-900 to-indigo-900 text-white relative z-50 border-b border-white/10 shadow-lg">
      <div class="max-w-[1200px] mx-auto px-4 py-3 flex items-center justify-center gap-4 text-sm sm:text-base">
        <span class="text-2xl animate-pulse">🎁</span>
        <p class="font-medium text-center">
          <span class="text-indigo-200 mr-1">{{ $t('home.promo.prefix') }}</span>
          {{ $t('home.promo.text') }}
          <span class="inline-block mt-2 sm:mt-0 sm:ml-3 px-3 py-1 bg-white/10 border border-white/20 rounded-lg font-mono font-bold text-emerald-300 tracking-wider select-all cursor-pointer hover:bg-white/20 transition-colors" title="Click to copy" @click="$emit('copy')">EARLYBIRD50</span>
        </p>
        <button 
          @click="isVisible = false" 
          class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-indigo-300 hover:text-white transition-colors"
          aria-label="Close"
        >
          ✕
        </button>
      </div>
    </div>
  </transition>
</template>
