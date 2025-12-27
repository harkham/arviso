<script setup lang="ts">
// Wrapper component to switch between 3 visual variants
import HeroVisualV1 from './HeroVisualV1.vue'
import HeroVisualCombined from './HeroVisualCombined.vue'

const currentVisual = ref(6) // Default to Combined
const visuals = [
  { id: 6, name: 'Fusion', component: HeroVisualCombined },
  { id: 1, name: 'Flow', component: HeroVisualV1 }
]

const setVisual = (id: number) => {
    currentVisual.value = id
}
</script>

<template>
  <div class="relative w-full h-full flex flex-col items-center justify-center">
    
    <!-- Visual Area -->
    <div class="relative w-full h-full flex-1">
        <Transition name="fade" mode="out-in">
            <Component :is="visuals.find(v => v.id === currentVisual)?.component" />
        </Transition>
    </div>

    <!-- Switcher Controls -->
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 z-30 flex gap-2 p-2 bg-slate-900/50 backdrop-blur-md rounded-full border border-white/10">
        <button 
            v-for="v in visuals" 
            :key="v.id"
            @click="setVisual(v.id)"
            class="px-3 py-1 rounded-full text-xs font-bold transition-all"
            :class="currentVisual === v.id 
                ? 'bg-indigo-500 text-white shadow-lg' 
                : 'text-slate-400 hover:text-white hover:bg-white/5'"
        >
            {{ v.name }}
        </button>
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
