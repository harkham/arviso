<template>
  <Transition name="slide-up">
    <div v-if="isOpen" class="fixed bottom-0 left-0 right-0 z-50 p-4 md:p-6 pointer-events-none flex justify-center">
      <div class="pointer-events-auto bg-white/90 backdrop-blur-md border border-gray-200 shadow-2xl rounded-2xl p-4 md:p-6 max-w-2xl w-full flex flex-col md:flex-row gap-4 md:gap-8 items-center justify-between">
        <div class="flex-1 text-center md:text-left">
          <p class="text-sm text-gray-600 leading-relaxed font-sans">
            {{ $t('cookies.message') }}
          </p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
          <button
            @click="acceptCookies"
            class="px-6 py-2.5 bg-slate-900 text-white text-xs font-bold uppercase tracking-wider rounded-lg hover:bg-slate-800 transition-colors shadow-lg"
          >
            {{ $t('cookies.accept') }}
          </button>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

const isOpen = ref(false)

onMounted(() => {
  // Check if cookie consent exists
  const consent = localStorage.getItem('cookie_consent')
  if (!consent) {
    // Show banner after a short delay
    setTimeout(() => {
      isOpen.value = true
    }, 1000)
  }
})

const acceptCookies = () => {
  localStorage.setItem('cookie_consent', 'true')
  isOpen.value = false
}
</script>

<style scoped>
.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-up-enter-from,
.slide-up-leave-to {
  transform: translateY(100%);
  opacity: 0;
}
</style>
