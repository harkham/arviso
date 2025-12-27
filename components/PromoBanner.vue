<script setup lang="ts">
// Simple static component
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
    <div class="bg-gradient-to-r from-orange-600 via-amber-600 to-orange-600 text-white relative z-50 border-b border-white/10 shadow-lg">
      <div class="max-w-[1200px] mx-auto px-4 py-3 flex items-center justify-center gap-4 text-sm sm:text-base">
        <span class="text-2xl animate-pulse">🎁</span>
        <p class="font-medium text-center">
          <span class="text-orange-100 mr-1">{{ $t('home.promo.prefix') }}</span>
          {{ $t('home.promo.text') }}
          <span class="inline-block mt-2 sm:mt-0 sm:ml-3 px-3 py-1 bg-white/20 border border-white/30 rounded-lg font-mono font-bold text-white tracking-wider select-all cursor-pointer hover:bg-white/30 transition-colors shadow-sm" title="Click to copy" @click="$emit('copy')">EARLYBIRD50</span>
        </p>
      </div>
    </div>
  </transition>
</template>
