<template>
  <div
    class="min-h-screen bg-gradient-to-b from-black via-zinc-950 to-black text-white overflow-hidden relative selection:bg-[var(--theme-color)] selection:text-white"
    :style="{ '--theme-color': themeColor, '--theme-rgb': themeColorRgb }"
  >
    <!-- Centered Logo Header -->
    <header class="absolute top-0 left-0 w-full p-4 md:p-8 z-30 flex justify-center pointer-events-none">
      <div v-if="showroom.company.logo" class="backdrop-blur-sm bg-black/20 rounded-2xl px-6 py-3 shadow-2xl">
        <img
          :src="`/storage/${showroom.company.logo}`"
          alt="Logo"
          class="h-10 md:h-16 w-auto object-contain drop-shadow-[0_0_20px_rgba(255,255,255,0.3)]"
        />
      </div>
      <h1
        v-else
        class="text-xl md:text-2xl uppercase tracking-[0.3em] font-light text-white drop-shadow-2xl backdrop-blur-sm bg-black/20 px-8 py-4 rounded-2xl"
      >
        {{ showroom.company.name }}
      </h1>
    </header>

    <!-- Main Immersive Scene Container -->
    <div class="min-h-screen flex flex-col relative">
      <!-- 3D Model Viewer Section - Main Focus -->
      <div class="flex-1 relative flex items-center justify-center px-4 md:px-8 pt-24 md:pt-28 pb-32 md:pb-40">
        <!-- Luxury Lighting Effects -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
          <!-- Top spotlight -->
          <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[80vw] md:w-[60vw] h-[40vh] bg-[radial-gradient(ellipse_at_top,rgba(255,255,255,0.08)_0%,transparent_70%)]"></div>
          <!-- Theme color glow from bottom -->
          <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full h-[30vh] bg-[radial-gradient(ellipse_at_bottom,rgba(var(--theme-rgb),0.15)_0%,transparent_70%)] blur-3xl"></div>
          <!-- Subtle side lights -->
          <div class="absolute top-1/2 left-0 w-[30vw] h-[30vw] bg-[radial-gradient(circle,rgba(255,255,255,0.03)_0%,transparent_70%)] -translate-x-1/2"></div>
          <div class="absolute top-1/2 right-0 w-[30vw] h-[30vw] bg-[radial-gradient(circle,rgba(255,255,255,0.03)_0%,transparent_70%)] translate-x-1/2"></div>
        </div>

        <!-- Content Grid: Model + Info Panel -->
        <div class="w-full max-w-7xl mx-auto relative z-10">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <!-- 3D Model Viewer - Takes center stage -->
            <div class="lg:col-span-8 relative">
              <Transition
                enter-active-class="transition-all duration-700 ease-out"
                leave-active-class="transition-all duration-500 ease-in"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
                mode="out-in"
              >
                <div
                  v-if="activeModel"
                  :key="activeModel.id"
                  class="w-full h-[50vh] md:h-[60vh] lg:h-[70vh] relative"
                >
                  <!-- Subtle platform effect -->
                  <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[70%] h-[20%] bg-[radial-gradient(ellipse_at_center,rgba(var(--theme-rgb),0.2)_0%,transparent_70%)] blur-2xl"></div>

                  <ClientOnly>
                    <model-viewer
                      :src="`/storage/${activeModel.file_path}`"
                      camera-controls
                      auto-rotate
                      auto-rotate-delay="1000"
                      rotation-per-second="20deg"
                      shadow-intensity="1.5"
                      shadow-softness="1"
                      exposure="1.2"
                      camera-orbit="0deg 75deg 105%"
                      min-camera-orbit="auto auto 50%"
                      max-camera-orbit="auto auto 200%"
                      interaction-prompt="auto"
                      class="w-full h-full"
                      :ar="activeModel.file_path ? true : false"
                      ar-modes="webxr scene-viewer quick-look"
                      :ios-src="activeModel.usdz_file_path ? `/storage/${activeModel.usdz_file_path}` : undefined"
                    >
                      <!-- AR Button Slot -->
                      <button
                        slot="ar-button"
                        class="absolute bottom-4 right-4 px-6 py-3 bg-white text-black font-semibold rounded-full shadow-2xl hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] transition-all duration-300 flex items-center gap-2 text-sm md:text-base"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        View in AR
                      </button>
                    </model-viewer>
                  </ClientOnly>
                </div>
              </Transition>
            </div>

            <!-- Product Info Panel - Responsive positioning -->
            <div class="lg:col-span-4 relative">
              <Transition
                enter-active-class="transition-all duration-700 ease-out delay-100"
                leave-active-class="transition-all duration-500 ease-in"
                enter-from-class="opacity-0 translate-y-8"
                enter-to-class="opacity-100 translate-y-0"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-8"
                mode="out-in"
              >
                <div
                  v-if="activeModel"
                  :key="activeModel.id"
                  class="text-center lg:text-left space-y-6 px-4 py-6 lg:py-0"
                >
                  <!-- Product Name -->
                  <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif tracking-tight leading-tight">
                    <span class="bg-gradient-to-r from-white via-gray-100 to-gray-300 bg-clip-text text-transparent drop-shadow-2xl">
                      {{ activeModel.name }}
                    </span>
                  </h2>

                  <!-- Description -->
                  <p class="text-gray-400 text-sm md:text-base leading-relaxed font-light max-w-md mx-auto lg:mx-0">
                    {{ activeModel.description || 'Discover this exceptional piece in stunning detail.' }}
                  </p>

                  <!-- Price -->
                  <div
                    v-if="activeModel.price"
                    class="inline-flex items-center justify-center lg:justify-start"
                  >
                    <div class="text-2xl md:text-3xl font-light tracking-wide text-[var(--theme-color)] border-b-2 border-[var(--theme-color)]/50 pb-2 px-4">
                      {{ formatPrice(activeModel.price, activeModel.currency) }}
                    </div>
                  </div>

                  <!-- Action Buttons -->
                  <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start pt-4">
                    <!-- AR Button (fallback for non-model-viewer AR) -->
                    <button
                      @click="openAR(activeModel)"
                      class="group relative px-8 py-4 bg-white text-black font-semibold rounded-full shadow-xl hover:shadow-[0_0_40px_rgba(255,255,255,0.4)] transition-all duration-300 overflow-hidden text-sm md:text-base"
                    >
                      <span class="relative z-10 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        View in AR
                      </span>
                      <div class="absolute inset-0 bg-gradient-to-r from-[var(--theme-color)] to-white opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                    </button>

                    <!-- More Info Button (optional, can be customized) -->
                    <button
                      class="px-8 py-4 bg-white/5 border border-white/20 text-white font-semibold rounded-full backdrop-blur-sm hover:bg-white/10 hover:border-white/40 transition-all duration-300 text-sm md:text-base"
                    >
                      More Details
                    </button>
                  </div>

                  <!-- Model Count Indicator -->
                  <div class="text-xs text-gray-600 font-light tracking-wider uppercase pt-2">
                    Model {{ currentModelIndex + 1 }} of {{ filteredModels.length }}
                  </div>
                </div>
              </Transition>
            </div>

          </div>
        </div>
      </div>

      <!-- Circular Thumbnail Carousel - Fixed at bottom -->
      <div class="absolute bottom-0 left-0 w-full z-40 pb-6 md:pb-8">
        <div class="flex justify-center px-4">
          <div class="bg-black/50 backdrop-blur-xl rounded-full border border-white/10 shadow-2xl">
            <!-- Scrollable Container -->
            <div class="flex gap-3 md:gap-4 overflow-x-auto no-scrollbar p-4 md:p-5 max-w-[90vw] md:max-w-4xl">
              <button
                v-for="(model, index) in filteredModels"
                :key="model.id"
                @click="selectModel(model)"
                :aria-label="`View ${model.name}`"
                :class="[
                  'relative flex-shrink-0 w-16 h-16 md:w-20 md:h-20 rounded-full overflow-hidden transition-all duration-500 ease-out',
                  'border-2 group focus:outline-none focus:ring-2 focus:ring-[var(--theme-color)] focus:ring-offset-2 focus:ring-offset-black',
                  activeModel?.id === model.id
                    ? 'border-[var(--theme-color)] shadow-[0_0_20px_var(--theme-color)] scale-110 ring-2 ring-[var(--theme-color)]/50'
                    : 'border-white/20 hover:border-white/60 hover:scale-105'
                ]"
              >
                <!-- Thumbnail Image or Model Preview -->
                <div class="absolute inset-0 bg-gradient-to-br from-zinc-800 to-zinc-900">
                  <img
                    v-if="model.images && model.images.find((i:any) => i.is_thumbnail)"
                    :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    :alt="model.name"
                  />
                  <img
                    v-else-if="model.images && model.images.length > 0"
                    :src="`/storage/${model.images[0].file_path}`"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    :alt="model.name"
                  />
                  <ClientOnly v-else>
                    <model-viewer
                      :src="`/storage/${model.file_path}`"
                      disable-zoom
                      auto-rotate
                      auto-rotate-delay="0"
                      rotation-per-second="30deg"
                      interaction-prompt="none"
                      camera-orbit="0deg 75deg 105%"
                      class="w-full h-full pointer-events-none"
                    ></model-viewer>
                  </ClientOnly>
                </div>

                <!-- Active Indicator -->
                <div
                  v-if="activeModel?.id === model.id"
                  class="absolute inset-0 border-2 border-[var(--theme-color)] rounded-full animate-pulse"
                ></div>

                <!-- Hover Tooltip -->
                <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none whitespace-nowrap z-50">
                  <div class="bg-black/90 backdrop-blur-sm px-3 py-1.5 rounded-lg text-xs text-white border border-white/20 shadow-xl">
                    {{ model.name }}
                  </div>
                </div>

                <!-- Model Number Badge -->
                <div class="absolute -top-1 -right-1 w-5 h-5 md:w-6 md:h-6 bg-[var(--theme-color)] rounded-full flex items-center justify-center text-[10px] md:text-xs font-bold text-white shadow-lg">
                  {{ index + 1 }}
                </div>
              </button>
            </div>
          </div>
        </div>

        <!-- Navigation Hint for Mobile -->
        <div class="flex justify-center mt-3 md:hidden">
          <div class="text-xs text-gray-600 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
            </svg>
            Swipe to browse
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

// Theme color handling
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

// Convert hex to RGB for gradient effects
const themeColorRgb = computed(() => {
  const hex = themeColor.value.replace('#', '')
  const r = parseInt(hex.substring(0, 2), 16)
  const g = parseInt(hex.substring(2, 4), 16)
  const b = parseInt(hex.substring(4, 6), 16)
  return `${r},${g},${b}`
})

// Models
const filteredModels = computed(() => props.showroom?.models || [])
const activeModel = ref<any>(null)
const currentModelIndex = computed(() =>
  filteredModels.value.findIndex((m: any) => m.id === activeModel.value?.id)
)

// Initialize with first model
onMounted(() => {
  if (filteredModels.value.length > 0) {
    activeModel.value = filteredModels.value[0]
  }
})

// Model selection with smooth transition
const selectModel = (model: any) => {
  if (activeModel.value?.id !== model.id) {
    activeModel.value = model
  }
}

// Price formatting
const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(price)
}

// AR functionality
const openAR = (model: any) => {
  // Fallback AR logic - can be enhanced with custom AR modal
  console.log('Opening AR for:', model.name)

  // If model-viewer AR button exists, trigger it
  const modelViewer = document.querySelector('model-viewer')
  if (modelViewer && (modelViewer as any).canActivateAR) {
    (modelViewer as any).activateAR()
  } else {
    // Fallback: show instruction or open AR in new way
    alert('AR viewing is available on supported devices. Please use the AR button on the 3D model.')
  }
}
</script>

<style scoped>
/* Hide scrollbar for carousel while keeping functionality */
.no-scrollbar::-webkit-scrollbar {
  display: none;
}

.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Smooth font rendering */
* {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* Custom focus styles for accessibility */
button:focus-visible {
  outline: 2px solid var(--theme-color);
  outline-offset: 2px;
}

/* Ensure model-viewer takes full space */
model-viewer {
  width: 100%;
  height: 100%;
  --progress-bar-color: var(--theme-color);
}
</style>
