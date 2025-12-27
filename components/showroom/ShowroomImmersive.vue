<template>
  <div
    class="min-h-screen bg-gradient-to-b from-black via-zinc-950 to-black text-white overflow-hidden relative selection:bg-[var(--theme-color)] selection:text-white"
    :style="{ '--theme-color': themeColor, '--theme-rgb': themeColorRgb }"
  >
    <!-- Centered Logo Header - Compact on mobile -->
    <header class="absolute top-0 left-0 w-full p-3 md:p-6 lg:p-8 z-30 flex justify-center pointer-events-none">
      <div v-if="showroom.company.logo" class="backdrop-blur-sm bg-black/30 rounded-xl md:rounded-2xl px-4 py-2 md:px-6 md:py-3 shadow-2xl">
        <img
          :src="`/storage/${showroom.company.logo}`"
          alt="Logo"
          class="h-8 md:h-12 lg:h-16 w-auto object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.2)]"
        />
      </div>
      <h1
        v-else
        class="text-base md:text-xl lg:text-2xl uppercase tracking-[0.2em] md:tracking-[0.3em] font-light text-white drop-shadow-2xl backdrop-blur-sm bg-black/30 px-4 py-2 md:px-8 md:py-4 rounded-xl md:rounded-2xl"
      >
        {{ showroom.company.name }}
      </h1>
    </header>

    <!-- Main Immersive Scene Container -->
    <div class="min-h-screen flex flex-col relative">
      <!-- 3D Model Viewer Section - Main Focus -->
      <div class="flex-1 relative flex items-center justify-center px-3 md:px-6 lg:px-8 pt-16 md:pt-24 lg:pt-28 pb-28 md:pb-36 lg:pb-40">
        <!-- Luxury Lighting Effects -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
          <!-- Top spotlight -->
          <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[90vw] md:w-[70vw] lg:w-[60vw] h-[30vh] md:h-[40vh] bg-[radial-gradient(ellipse_at_top,rgba(255,255,255,0.06)_0%,transparent_70%)]"></div>
          <!-- Theme color glow from bottom -->
          <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full h-[25vh] md:h-[30vh] bg-[radial-gradient(ellipse_at_bottom,rgba(var(--theme-rgb),0.12)_0%,transparent_70%)] blur-2xl md:blur-3xl"></div>
        </div>

        <!-- Content: Model + Info -->
        <div class="w-full max-w-7xl mx-auto relative z-10">
          <div class="flex flex-col lg:grid lg:grid-cols-12 gap-4 md:gap-6 lg:gap-8 items-center">

            <!-- 3D Model Viewer - Takes center stage -->
            <div class="w-full lg:col-span-8 relative">
              <Transition
                enter-active-class="transition-all duration-500 ease-out"
                leave-active-class="transition-all duration-400 ease-in"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
                mode="out-in"
              >
                <div
                  v-if="activeModel"
                  :key="activeModel.id"
                  class="w-full h-[50vh] md:h-[55vh] lg:h-[65vh] relative"
                >
                  <!-- Subtle platform effect -->
                  <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[60%] h-[15%] bg-[radial-gradient(ellipse_at_center,rgba(var(--theme-rgb),0.15)_0%,transparent_70%)] blur-xl md:blur-2xl"></div>

                  <ClientOnly>
                    <model-viewer
                      :src="`/storage/${activeModel.file_path}`"
                      camera-controls
                      auto-rotate
                      autoplay
                      auto-rotate-delay="1000"
                      rotation-per-second="15deg"
                      shadow-intensity="1.2"
                      shadow-softness="1"
                      exposure="1.1"
                      camera-orbit="0deg 75deg 105%"
                      min-camera-orbit="auto auto 50%"
                      max-camera-orbit="auto auto 200%"
                      interaction-prompt="auto"
                      class="w-full h-full"
                      :ar="activeModel.file_path ? true : false"
                      ar-modes="scene-viewer quick-look webxr"
                      :ios-src="activeModel.usdz_file_path ? `/storage/${activeModel.usdz_file_path}` : undefined"
                      :data-model-id="activeModel.id"
                      @load="onModelLoad"
                    >
                      <!-- AR Button Slot -->
                      <button
                        slot="ar-button"
                        @click="trackAR(activeModel.id)"
                        class="absolute bottom-3 right-3 md:bottom-4 md:right-4 min-h-[44px] px-4 py-2.5 md:px-6 md:py-3 bg-white text-black font-semibold rounded-full shadow-2xl hover:shadow-[0_0_25px_rgba(255,255,255,0.4)] transition-all duration-300 flex items-center gap-2 text-xs md:text-sm active:scale-95"
                      >
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        <span class="hidden sm:inline">{{ $t('showroom.public.viewAR') }}</span>
                        <span class="sm:hidden">AR</span>
                      </button>
                    </model-viewer>
                  </ClientOnly>
                </div>
              </Transition>
            </div>

            <!-- Product Info Panel - Below on mobile, side on desktop -->
            <div class="w-full lg:col-span-4 relative">
              <Transition
                enter-active-class="transition-all duration-500 ease-out delay-75"
                leave-active-class="transition-all duration-400 ease-in"
                enter-from-class="opacity-0 translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-4"
                mode="out-in"
              >
                <div
                  v-if="activeModel"
                  :key="activeModel.id"
                  class="text-center lg:text-left space-y-3 md:space-y-4 lg:space-y-6 px-2 py-4 lg:py-0"
                >
                  <!-- Product Name -->
                  <h2 class="text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-serif tracking-tight leading-tight">
                    <span class="bg-gradient-to-r from-white via-gray-100 to-gray-300 bg-clip-text text-transparent drop-shadow-xl">
                      {{ activeModel.name }}
                    </span>
                  </h2>

                  <!-- Description -->
                  <p class="text-gray-400 text-xs md:text-sm lg:text-base leading-relaxed font-light max-w-md mx-auto lg:mx-0 line-clamp-2 lg:line-clamp-none">
                    {{ activeModel.description || $t('showroom.public.defaultDescription') }}
                  </p>

                  <!-- Price -->
                  <div
                    v-if="activeModel.price"
                    class="inline-flex items-center justify-center lg:justify-start"
                  >
                    <div class="text-xl md:text-2xl lg:text-3xl font-light tracking-wide text-[var(--theme-color)] border-b-2 border-[var(--theme-color)]/50 pb-1 md:pb-2 px-2 md:px-4">
                      {{ formatPrice(activeModel.price, activeModel.currency) }}
                    </div>
                  </div>

                  <!-- Variant Picker -->
                  <div v-if="visibleVariants.length > 0" class="pt-2 lg:pt-4 flex justify-center lg:justify-start">
                    <div class="flex flex-wrap gap-3 bg-white/5 backdrop-blur-md px-4 py-2 rounded-full border border-white/10">
                      <button
                        v-for="variant in visibleVariants"
                        :key="variant"
                        @click="selectVariant(variant)"
                        class="group relative"
                      >
                        <div
                          v-if="getVariantColor(variant)"
                          class="w-6 h-6 md:w-8 md:h-8 rounded-full border-2 shadow-sm transition-transform active:scale-95"
                          :class="currentVariant === variant ? 'border-[var(--theme-color)] scale-110' : 'border-white/30 hover:border-white/50'"
                          :style="{ backgroundColor: getVariantColor(variant) ?? undefined }"
                          :title="variant"
                        ></div>
                        <div
                          v-else
                          class="px-3 py-1 md:px-4 md:py-1.5 rounded-full border text-xs font-medium transition-all active:scale-95"
                          :class="currentVariant === variant
                            ? 'bg-[var(--theme-color)] text-white border-[var(--theme-color)]'
                            : 'bg-white/10 text-white/70 border-white/20 hover:bg-white/20'"
                        >
                          {{ variant }}
                        </div>
                      </button>
                    </div>
                  </div>

                  <!-- Action Buttons -->
                  <div class="flex flex-col sm:flex-row gap-2.5 md:gap-3 justify-center lg:justify-start pt-2 lg:pt-4">
                    <!-- AR Button (fallback) -->
                    <button
                      @click="openAR(activeModel)"
                      class="group relative min-h-[48px] px-6 py-3 md:px-8 md:py-4 bg-white text-black font-semibold rounded-full shadow-xl hover:shadow-[0_0_35px_rgba(255,255,255,0.3)] transition-all duration-300 overflow-hidden text-sm active:scale-95"
                    >
                      <span class="relative z-10 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        {{ $t('showroom.public.viewAR') }}
                      </span>
                      <div class="absolute inset-0 bg-gradient-to-r from-[var(--theme-color)] to-white opacity-0 group-hover:opacity-15 transition-opacity duration-300"></div>
                    </button>

                    <!-- More Details Button -->
                    <button
                      class="min-h-[48px] px-6 py-3 md:px-8 md:py-4 bg-white/5 border border-white/20 text-white font-semibold rounded-full backdrop-blur-sm hover:bg-white/10 hover:border-white/40 transition-all duration-300 text-sm active:scale-95"
                    >
                      {{ $t('showroom.public.moreDetails') }}
                    </button>
                  </div>

                  <!-- Model Count Indicator -->
                  <div class="text-[10px] md:text-xs text-gray-600 font-light tracking-wider uppercase pt-1 lg:pt-2">
                    Model {{ currentModelIndex + 1 }} of {{ filteredModels.length }}
                  </div>
                </div>
              </Transition>
            </div>

          </div>
        </div>
      </div>

      <!-- Circular Thumbnail Carousel - Fixed at bottom -->
      <div class="absolute bottom-0 left-0 w-full z-40 pb-4 md:pb-6 lg:pb-8 safe-area-bottom">
        <div class="flex justify-center px-3 md:px-4">
          <div class="bg-black/50 backdrop-blur-xl rounded-full border border-white/10 shadow-2xl">
            <!-- Scrollable Container -->
            <div class="flex gap-2 md:gap-3 lg:gap-4 overflow-x-auto no-scrollbar p-3 md:p-4 lg:p-5 max-w-[85vw] md:max-w-3xl lg:max-w-4xl">
              <button
                v-for="(model, index) in filteredModels"
                :key="model.id"
                @click="selectModel(model)"
                :aria-label="`View ${model.name}`"
                :class="[
                  'relative flex-shrink-0 w-12 h-12 md:w-16 md:h-16 lg:w-20 lg:h-20 rounded-full overflow-hidden transition-all duration-400 ease-out',
                  'border-2 group focus:outline-none focus:ring-2 focus:ring-[var(--theme-color)] focus:ring-offset-2 focus:ring-offset-black active:scale-95',
                  activeModel?.id === model.id
                    ? 'border-[var(--theme-color)] shadow-[0_0_15px_var(--theme-color)] scale-105 md:scale-110 ring-2 ring-[var(--theme-color)]/50'
                    : 'border-white/20 hover:border-white/50 hover:scale-105'
                ]"
              >
                <!-- Thumbnail Image or Model Preview -->
                <div class="absolute inset-0 bg-gradient-to-br from-zinc-800 to-zinc-900">
                  <img
                    v-if="model.images && model.images.find((i:any) => i.is_thumbnail)"
                    :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`"
                    class="w-full h-full object-cover transition-transform duration-400 group-hover:scale-110"
                    :alt="model.name"
                  />
                  <img
                    v-else-if="model.images && model.images.length > 0"
                    :src="`/storage/${model.images[0].file_path}`"
                    class="w-full h-full object-cover transition-transform duration-400 group-hover:scale-110"
                    :alt="model.name"
                  />
                  <ClientOnly v-else>
                    <model-viewer
                      :src="`/storage/${model.file_path}`"
                      disable-zoom
                      auto-rotate
                      auto-rotate-delay="0"
                      rotation-per-second="25deg"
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

                <!-- Hover Tooltip - Hidden on mobile -->
                <div class="hidden md:block absolute -bottom-9 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none whitespace-nowrap z-50">
                  <div class="bg-black/90 backdrop-blur-sm px-2.5 py-1 md:px-3 md:py-1.5 rounded-lg text-[10px] md:text-xs text-white border border-white/20 shadow-xl">
                    {{ model.name }}
                  </div>
                </div>

                <!-- Model Number Badge -->
                <div class="absolute -top-0.5 -right-0.5 md:-top-1 md:-right-1 w-4 h-4 md:w-5 md:h-5 lg:w-6 lg:h-6 bg-[var(--theme-color)] rounded-full flex items-center justify-center text-[8px] md:text-[10px] lg:text-xs font-bold text-white shadow-lg">
                  {{ Number(index) + 1 }}
                </div>
              </button>
            </div>
          </div>
        </div>

        <!-- Navigation Hint for Mobile -->
        <div class="flex justify-center mt-2 md:hidden">
          <div class="text-[10px] text-gray-600 flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
            </svg>
            {{ $t('showroom.public.swipeToBrowse') }}
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Studio Mode -->
    <Teleport to="body">
      <Transition name="fade">
        <ShowroomStudio
          v-if="showStudio"
          :showroom="showroom"
          @close="showStudio = false"
        />
      </Transition>
    </Teleport>

    <!-- Floating Studio Toggle -->
    <button
         @click="showStudio = true"
         class="fixed bottom-6 left-6 z-40 px-5 py-3 bg-[var(--theme-color)] text-black font-bold shadow-lg flex items-center gap-2 hover:scale-105 transition-transform"
         v-if="!showStudio && !introActive && showroom.company.showroom_studio_enabled !== false"
    >
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 0 01-2-2v-6a2 0 012-2m14 0V9a2 0 00-2-2M5 11V9a2 0 012-2m0 0V5a2 0 012-2h6a2 0 012 2v2M7 7h10" />
      </svg>
      <span>Studio AR</span>
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import ShowroomStudio from './ShowroomStudio.vue'
import { useTracking } from '~/composables/useTracking'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const activeModel = ref<any>(props.showroom.models?.[0] || null)
const introActive = ref(true) // Start with intro
const showContact = ref(false)
const showInfo = ref(false) // Mobile info panel
const showStudio = ref(false)

const contactForm = ref({
  email: '',
  message: ''
})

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
const currentModelIndex = computed(() =>
  filteredModels.value.findIndex((m: any) => m.id === activeModel.value?.id)
)

// Initialize with first model
onMounted(() => {
  if (filteredModels.value.length > 0) {
    activeModel.value = filteredModels.value[0]
    try {
      const { trackView } = useTracking()
      trackView(activeModel.value.id)
    } catch (e) {}
  }
})

const visibleVariants = ref<string[]>([])
const currentVariant = ref<string | null>(null)

const onModelLoad = (event: any) => {
  const viewer = event.target
  if (viewer && viewer.availableVariants && viewer.availableVariants.length > 0) {
    visibleVariants.value = viewer.availableVariants
  } else {
    visibleVariants.value = []
  }
}

const selectVariant = (variantName: string) => {
  currentVariant.value = variantName
  // Force update the model-viewer variants
  const viewer = document.querySelector('model-viewer') as any
  if (viewer) {
    viewer.variantName = variantName
  }
}

const getVariantColor = (name: string) => {
  const lower = name.toLowerCase()
  if (lower.includes('red') || lower.includes('rouge')) return '#ef4444'
  if (lower.includes('blue') || lower.includes('bleu')) return '#3b82f6'
  if (lower.includes('green') || lower.includes('vert')) return '#22c55e'
  if (lower.includes('black') || lower.includes('noir')) return '#171717'
  if (lower.includes('white') || lower.includes('blanc')) return '#f8fafc'
  if (lower.includes('yellow') || lower.includes('jaune')) return '#eab308'
  if (lower.includes('wood') || lower.includes('bois')) return '#a97142'
  if (lower.includes('metal') || lower.includes('acier')) return '#9ca3af'
  if (lower.includes('leather') || lower.includes('cuir')) return '#78350f'
  return null
}

// Model selection with smooth transition
const selectModel = (model: any) => {
  if (activeModel.value?.id !== model.id) {
    activeModel.value = model
    visibleVariants.value = []
    currentVariant.value = null

    try {
      const { trackView } = useTracking()
      trackView(model.id)
    } catch (e) {}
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
  console.log('Opening AR for:', model.name)
  
  try {
    const { trackEvent } = useTracking()
    trackEvent('ar_activation', model.id)
  } catch (e) {}

  // If model-viewer AR button exists, trigger it
  const modelViewer = document.querySelector('model-viewer')
  if (modelViewer && (modelViewer as any).canActivateAR) {
    (modelViewer as any).activateAR()
  } else {
    // Fallback: show instruction or open AR in new way
    alert('AR viewing is available on supported devices. Please use the AR button on the 3D model.')
  }
}
const trackAR = (modelId: number) => {
  try {
    const { trackEvent } = useTracking()
    trackEvent('ar_activation', modelId)
  } catch (e) {}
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
