<template>
  <div class="min-h-screen bg-[#050505] text-white font-serif overflow-hidden relative selection:bg-[var(--theme-color)] selection:text-white" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="absolute top-0 left-0 w-full p-8 z-20 flex justify-center pointer-events-none">
      <div v-if="showroom.company.logo" class="drop-shadow-[0_0_10px_rgba(255,255,255,0.5)]">
        <img :src="`/storage/${showroom.company.logo}`" alt="Logo" class="h-16 w-auto object-contain" />
      </div>
      <h1 v-else class="text-2xl uppercase tracking-[0.2em] font-medium text-white drop-shadow-md">{{ showroom.company.name }}</h1>
    </header>

    <!-- Immersive Scene -->
    <div class="h-screen w-screen bg-[radial-gradient(circle_at_center,#1a1a1a_0%,#000_100%)] flex items-center justify-center perspective-[1000px] relative overflow-hidden">
      <div class="relative w-full h-[70vh] flex justify-center items-center">
        <!-- Main Stage -->
        <div class="absolute -top-1/4 left-1/2 -translate-x-1/2 w-[60vw] h-[60vw] bg-[radial-gradient(circle,rgba(255,255,255,0.1)_0%,transparent_70%)] pointer-events-none"></div>
        <div class="absolute bottom-0 w-[80vw] h-[20vh] bg-[radial-gradient(ellipse_at_center,rgba(var(--theme-rgb),0.2)_0%,transparent_70%)] blur-2xl transform rotate-x-60 pointer-events-none"></div>
        
        <div class="w-full h-full md:w-[60vw] relative z-10 transition-opacity duration-500" v-if="activeModel">
          <ClientOnly>
            <model-viewer
              :src="`/storage/${activeModel.file_path}`"
              camera-controls
              auto-rotate
              shadow-intensity="1.5"
              shadow-softness="1"
              exposure="1.2"
              camera-orbit="45deg 75deg 3m"
              class="w-full h-full"
            ></model-viewer>
          </ClientOnly>
        </div>
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 md:translate-x-0 md:left-auto md:right-[10%] md:text-right z-20 max-w-[300px] md:max-w-md text-center md:text-right pointer-events-none mt-[250px] md:mt-0 px-5 w-full" v-if="activeModel">
          <div class="pointer-events-auto">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif mb-4 text-white drop-shadow-[0_0_20px_rgba(0,0,0,0.8)] leading-tight">{{ activeModel.name }}</h1>
            <p class="text-slate-300 font-sans text-sm md:text-base mb-6 leading-relaxed">{{ activeModel.description }}</p>
            <div class="inline-block text-2xl md:text-3xl font-light font-sans text-[var(--theme-color)] border-b border-[var(--theme-color)] pb-1 mb-8" v-if="activeModel.price">
              {{ formatPrice(activeModel.price, activeModel.currency) }}
            </div>
            <div class="flex justify-center md:justify-end">
              <button class="px-8 py-3 bg-white/10 border border-white/30 text-white uppercase tracking-[2px] text-sm hover:bg-white hover:text-black transition-all duration-300 backdrop-blur-sm" @click="openAR(activeModel)">
                🧊 View in AR
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Carousel/Selector at bottom -->
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 w-full max-w-[95vw] md:max-w-4xl px-5">
        <div class="bg-black/40 backdrop-blur-2xl rounded-full p-4 flex gap-4 overflow-x-auto no-scrollbar border border-white/10 justify-start md:justify-center">
          <div 
            v-for="model in filteredModels" 
            :key="model.id" 
            class="w-20 h-20 flex-shrink-0 rounded-full border-2 cursor-pointer relative transition-all duration-300 group bg-white/5 overflow-hidden"
            :class="activeModel?.id === model.id ? 'border-[var(--theme-color)] shadow-[0_0_15px_var(--theme-color)] scale-110' : 'border-white/10 hover:border-white/50'"
            @click="activeModel = model"
          >
             <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               class="w-full h-full object-cover"
               alt="" 
             />
             <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               class="w-full h-full object-cover"
               alt="" 
             />
             <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                disable-zoom
                auto-rotate
                auto-rotate-delay="0"
                rotation-per-second="30deg"
                interaction-prompt="none"
                class="w-full h-full pointer-events-none"
              ></model-viewer>
            </ClientOnly>
            
            <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[10px] whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity font-sans tracking-wide bg-black/80 px-2 py-1 rounded text-white pointer-events-none z-50">
              {{ model.name }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => props.showroom?.models || [])
const activeModel = ref<any>(null)

onMounted(() => {
  if (filteredModels.value.length > 0) {
    activeModel.value = filteredModels.value[0]
  }
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openAR = (model: any) => {
  // Simple alert or log for now as per original logic, could be expanded to modal
  console.log('Open AR for', model.name)
}
</script>
