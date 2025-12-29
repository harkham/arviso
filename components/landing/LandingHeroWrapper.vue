<script setup lang="ts">
import { ref } from 'vue'
import HeroVisualV12 from './HeroVisualV12.vue'
import HeroVisualV23 from './HeroVisualV23.vue'
import HeroVisualV24 from './HeroVisualV24.vue'

type VisualVersion = 'V12' | 'V23' | 'V24'

const versions: { key: VisualVersion; label: string }[] = [
    { key: 'V12', label: 'Journey' },
    { key: 'V23', label: 'Compare' },
    { key: 'V24', label: 'Flow' },
]

const activeVersion = ref<VisualVersion>('V12')
</script>

<template>
  <div class="relative w-full h-full flex flex-col items-center justify-center">
    
    <!-- Visual Area -->
    <div class="relative w-full h-full flex-1">
        <Transition name="fade" mode="out-in">
            <HeroVisualV12 v-if="activeVersion === 'V12'" key="v12" />
            <HeroVisualV23 v-else-if="activeVersion === 'V23'" key="v23" />
            <HeroVisualV24 v-else key="v24" />
        </Transition>
    </div>

    <!-- Version Selector -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-50">
        <div class="flex items-center gap-1 bg-slate-900/80 backdrop-blur-md rounded-full px-2 py-1.5 border border-white/10 shadow-xl">
            <button 
                v-for="v in versions" 
                :key="v.key"
                @click="activeVersion = v.key"
                class="relative px-2.5 py-1.5 rounded-full text-[9px] font-bold tracking-wide transition-all duration-300"
                :class="activeVersion === v.key 
                    ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30' 
                    : 'text-white/60 hover:text-white hover:bg-white/10'"
            >
                {{ v.key }}
            </button>
        </div>
    </div>

  </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
