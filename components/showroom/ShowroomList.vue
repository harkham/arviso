<template>
  <div class="min-h-screen bg-slate-50 text-slate-800" :style="{ '--theme-color': themeColor }">
    <div class="flex flex-col lg:flex-row">
      <!-- Sidebar - Horizontal on mobile -->
      <aside class="lg:w-72 lg:fixed lg:inset-y-0 lg:left-0 bg-white border-b lg:border-b-0 lg:border-r border-slate-200 z-20">
        <div class="p-4 lg:p-6 lg:h-full lg:flex lg:flex-col">
          <!-- Logo & Info -->
          <div class="flex lg:flex-col items-center lg:items-start gap-3 lg:gap-0 lg:mb-8">
            <img
              v-if="showroom.company.logo"
              :src="`/storage/${showroom.company.logo}`"
              class="w-12 h-12 lg:w-16 lg:h-16 rounded-lg lg:rounded-xl object-contain border border-slate-100 p-1 lg:p-1.5 lg:mb-4"
              alt="Logo"
            />
            <div class="flex-1 lg:flex-none min-w-0">
              <h1 class="text-base lg:text-xl font-bold text-slate-900 mb-0.5 lg:mb-1 truncate lg:whitespace-normal">{{ showroom.company.name }}</h1>
              <p class="text-xs lg:text-sm text-slate-500 leading-relaxed line-clamp-1 lg:line-clamp-none">{{ showroom.company.description }}</p>
            </div>
          </div>

          <!-- Collections Nav (Desktop) -->
          <nav class="hidden lg:block flex-1 overflow-y-auto">
            <h3 class="text-[10px] uppercase tracking-widest text-slate-400 font-bold mb-3">{{ $t('dashboard.stats.collections') }}</h3>
            <div class="space-y-1">
              <button
                class="w-full px-3 py-2.5 rounded-lg text-left text-sm font-medium transition-all"
                :class="selectedCollection === null
                  ? 'bg-[var(--theme-color)] text-white shadow-sm'
                  : 'text-slate-600 hover:bg-slate-100'"
                @click="selectedCollection = null"
              >
                {{ $t('common.all') }}
              </button>
              <button
                v-for="col in showroom.collections"
                :key="col.id"
                class="w-full px-3 py-2.5 rounded-lg text-left text-sm font-medium transition-all"
                :class="selectedCollection === col.id
                  ? 'bg-[var(--theme-color)] text-white shadow-sm'
                  : 'text-slate-600 hover:bg-slate-100'"
                @click="selectedCollection = col.id"
              >
                {{ col.name }}
              </button>
            </div>
          </nav>

          <!-- Footer (Desktop) -->
          <div class="hidden lg:block mt-auto pt-4 border-t border-slate-100 text-xs text-slate-400">
            Powered by <strong class="text-slate-600">ARVISO</strong>
          </div>
        </div>

        <!-- Mobile Collections (Horizontal Scroll) -->
        <div class="lg:hidden overflow-x-auto px-4 pb-3 -mt-1">
          <div class="flex gap-2 no-scrollbar">
            <button
              class="flex-shrink-0 min-h-[40px] px-4 py-2 rounded-full text-xs font-medium transition-all border active:scale-95"
              :class="selectedCollection === null
                ? 'bg-[var(--theme-color)] border-[var(--theme-color)] text-white'
                : 'bg-white border-slate-200 text-slate-600'"
              @click="selectedCollection = null"
            >
              {{ $t('common.all') }}
            </button>
            <button
              v-for="col in showroom.collections"
              :key="col.id"
              class="flex-shrink-0 min-h-[40px] px-4 py-2 rounded-full text-xs font-medium transition-all border active:scale-95"
              :class="selectedCollection === col.id
                ? 'bg-[var(--theme-color)] border-[var(--theme-color)] text-white'
                : 'bg-white border-slate-200 text-slate-600'"
              @click="selectedCollection = col.id"
            >
              {{ col.name }}
            </button>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 lg:ml-72 min-h-screen">
        <!-- Header Bar -->
        <div class="sticky top-0 z-10 bg-white/90 backdrop-blur-md border-b border-slate-200 px-4 lg:px-8 py-3 lg:py-4">
          <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg lg:text-2xl font-bold text-slate-900">Catalogue</h2>
            <span class="text-xs lg:text-sm text-slate-500 bg-slate-100 px-2.5 py-1 lg:px-3 lg:py-1.5 rounded-full">
              {{ filteredModels.length }} produits
            </span>
          </div>
        </div>

        <!-- List -->
        <div class="p-3 sm:p-4 lg:p-8">
          <div v-if="filteredModels.length === 0" class="text-center py-12 lg:py-16">
            <p class="text-slate-400 text-sm">{{ $t('showroom.public.models.empty') }}</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="model in filteredModels"
              :key="model.id"
              class="group bg-white rounded-xl lg:rounded-2xl border border-slate-200 overflow-hidden cursor-pointer transition-all hover:border-[var(--theme-color)] hover:shadow-lg active:scale-[0.99]"
              @click="openDetail(model)"
            >
              <!-- Mobile: Stacked layout -->
              <div class="flex flex-col sm:flex-row sm:items-center">
                <!-- Thumbnail -->
                <div class="w-full sm:w-24 lg:w-28 h-44 sm:h-24 lg:h-28 bg-slate-100 flex-shrink-0">
                  <img
                    v-if="getModelImage(model)"
                    :src="getModelImage(model)"
                    class="w-full h-full object-cover"
                    alt=""
                  />
                  <ClientOnly v-else>
                    <model-viewer
                      :src="`/storage/${model.file_path}`"
                      disable-zoom
                      auto-rotate
                      interaction-prompt="none"
                      class="w-full h-full"
                    />
                  </ClientOnly>
                </div>

                <!-- Info -->
                <div class="flex-1 p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm lg:text-base font-semibold text-slate-900 mb-0.5 group-hover:text-[var(--theme-color)] transition-colors line-clamp-1">{{ model.name }}</h3>
                    <p v-if="model.description" class="text-xs lg:text-sm text-slate-500 line-clamp-1">{{ model.description }}</p>
                  </div>

                  <!-- Mobile row: category + price -->
                  <div class="flex items-center justify-between sm:justify-end gap-3 sm:gap-4 mt-1 sm:mt-0">
                    <div class="flex items-center gap-2">
                      <span v-if="model.category" class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded text-[11px] lg:text-xs font-medium">{{ model.category }}</span>
                      <div
                        class="w-2 h-2 rounded-full flex-shrink-0"
                        :class="{
                          'bg-emerald-500': !model.status || model.status === 'available',
                          'bg-red-500': model.status === 'out_of_stock',
                          'bg-amber-500': model.status === 'coming_soon',
                          'bg-slate-300': model.status === 'discontinued'
                        }"
                      />
                    </div>
                    <div class="text-sm lg:text-base font-bold text-slate-900">
                      {{ formatPrice(model.price, model.currency) }}
                    </div>
                  </div>

                  <!-- Arrow (desktop) -->
                  <div class="hidden sm:flex items-center pl-3 lg:pl-4 border-l border-slate-100">
                    <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-lg lg:rounded-xl border border-slate-200 text-slate-400 flex items-center justify-center group-hover:border-[var(--theme-color)] group-hover:text-[var(--theme-color)] transition-colors">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- Detail Modal - Bottom sheet on mobile -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="selectedModel" class="fixed inset-0 z-50 flex items-end md:items-center justify-center" @click.self="closeDetail">
          <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeDetail" />

          <div class="relative bg-white w-full md:max-w-5xl md:rounded-2xl overflow-hidden shadow-2xl max-h-[93vh] md:max-h-[90vh] flex flex-col md:grid md:grid-cols-[1.2fr_1fr] rounded-t-2xl md:rounded-2xl">
            <!-- Swipe indicator (mobile) -->
            <div class="md:hidden flex justify-center py-2 bg-white border-b border-slate-100">
              <div class="w-10 h-1 bg-slate-300 rounded-full"></div>
            </div>

            <!-- Close -->
            <button
              class="absolute top-2 right-2 md:top-4 md:right-4 z-30 w-9 h-9 md:w-10 md:h-10 flex items-center justify-center rounded-full bg-white/90 md:bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors shadow-sm md:shadow-none"
              @click="closeDetail"
            >
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>

            <!-- Media -->
            <div class="h-56 md:h-auto bg-slate-100 relative flex-shrink-0">
              <div v-if="mediaList.length > 0" class="w-full h-full relative">
                <template v-if="mediaList.length > 1">
                  <button class="absolute left-2 top-1/2 -translate-y-1/2 w-9 h-9 md:w-10 md:h-10 rounded-full bg-white shadow-md text-slate-600 flex items-center justify-center z-10 hover:bg-slate-50 active:scale-95" @click.stop="prevSlide">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                  </button>
                  <button class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 md:w-10 md:h-10 rounded-full bg-white shadow-md text-slate-600 flex items-center justify-center z-10 hover:bg-slate-50 active:scale-95" @click.stop="nextSlide">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                  </button>
                </template>

                <div class="flex w-full h-full overflow-hidden">
                  <div
                    class="flex transition-transform duration-300 ease-out h-full"
                    :style="{ transform: `translateX(-${currentSlide * 100}%)`, width: `${mediaList.length * 100}%` }"
                  >
                    <div v-for="(item, idx) in mediaList" :key="idx" class="h-full flex items-center justify-center bg-slate-100" :style="{ width: `${100 / mediaList.length}%` }">
                      <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain p-2 md:p-4" />
                      <ClientOnly v-else-if="item.type === '3d'">
                        <model-viewer
                          :src="`/storage/${selectedModel.file_path}`"
                          camera-controls
                          auto-rotate
                          ar
                          ar-modes="scene-viewer quick-look webxr"
                          :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                          :ios-src="selectedModel.usdz_file_path ? `/storage/${selectedModel.usdz_file_path}` : undefined"
                          class="w-full h-full"
                          @load="onModelLoad"
                        >
                          <button slot="ar-button" class="absolute bottom-3 md:bottom-6 left-1/2 -translate-x-1/2 min-h-[44px] px-5 py-3 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg flex items-center gap-2 border border-slate-200 hover:shadow-xl transition-shadow active:scale-95">
                            <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                            {{ $t('showroom.public.viewAR') }}
                          </button>
                        </model-viewer>
                      </ClientOnly>
                    </div>
                  </div>
                </div>

                <div v-if="mediaList.length > 1" class="absolute bottom-2 md:bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                  <button
                    v-for="(_, idx) in mediaList"
                    :key="idx"
                    class="w-2 h-2 rounded-full transition-all"
                    :class="currentSlide === idx ? 'bg-[var(--theme-color)] w-5' : 'bg-slate-300 hover:bg-slate-400'"
                    @click="currentSlide = idx"
                  />
                </div>
              </div>
            </div>

            <!-- Info -->
            <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 flex flex-col">
              <div class="mb-3 md:mb-4">
                <div v-if="selectedModel.visibility === 'featured'" class="inline-block px-2 py-0.5 md:px-2.5 md:py-1 bg-amber-100 text-amber-700 text-[10px] font-bold uppercase tracking-wide rounded-full mb-2">
                  {{ $t('showroom.public.models.featured') }}
                </div>
                <div class="flex flex-wrap items-start justify-between gap-2 md:gap-3">
                  <h2 class="text-lg md:text-xl lg:text-2xl font-bold text-slate-900">{{ selectedModel.name }}</h2>
                  <div v-if="selectedModel.price" class="text-lg md:text-xl lg:text-2xl font-bold text-slate-900">
                    {{ formatPrice(selectedModel.price, selectedModel.currency) }}
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap gap-1.5 md:gap-2 mb-3 md:mb-4" v-if="selectedModel.category || selectedModel.status">
                <span v-if="selectedModel.category" class="px-2 md:px-3 py-0.5 md:py-1 bg-slate-100 text-slate-600 text-[11px] md:text-xs font-medium rounded-lg uppercase tracking-wide">{{ selectedModel.category }}</span>
                <span v-if="selectedModel.status" class="px-2 md:px-3 py-0.5 md:py-1 bg-slate-100 text-slate-600 text-[11px] md:text-xs font-medium rounded-lg uppercase tracking-wide">{{ statusLabels[selectedModel.status] || selectedModel.status }}</span>
              </div>

              <!-- Variant Picker -->
              <div v-if="visibleVariants.length > 0" class="mb-4 md:mb-6">
                <h3 class="text-[11px] md:text-xs uppercase tracking-wider text-slate-400 font-bold mb-2 md:mb-3">Options</h3>
                <div class="flex flex-wrap gap-2">
                  <button
                    v-for="variant in visibleVariants"
                    :key="variant"
                    @click="selectVariant(variant)"
                    class="group relative"
                  >
                    <!-- Color Dot Style if heuristic matches -->
                    <div
                      v-if="getVariantColor(variant)"
                      class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 shadow-sm transition-transform active:scale-95"
                      :class="currentVariant === variant ? 'border-[var(--theme-color)] scale-110' : 'border-slate-200 hover:border-slate-300'"
                      :style="{ backgroundColor: getVariantColor(variant) ?? undefined }"
                      :title="variant"
                    ></div>
                    <!-- Pill Style fallback -->
                    <div
                      v-else
                      class="px-3 py-1.5 md:px-4 md:py-2 rounded-lg border text-xs md:text-sm font-medium transition-all active:scale-95"
                      :class="currentVariant === variant
                        ? 'bg-[var(--theme-color)] text-white border-[var(--theme-color)]'
                        : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                    >
                      {{ variant }}
                    </div>
                  </button>
                </div>
              </div>

              <p v-if="selectedModel.description" class="text-slate-600 text-sm leading-relaxed mb-3 md:mb-4">{{ selectedModel.description }}</p>
              <div v-if="selectedModel.long_description" class="text-slate-500 text-xs md:text-sm leading-relaxed whitespace-pre-wrap mb-3 md:mb-4">{{ selectedModel.long_description }}</div>

              <!-- Specs -->
              <div v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0" class="mb-4 md:mb-6 bg-slate-50 rounded-lg md:rounded-xl p-3 md:p-4 border border-slate-100">
                <h3 class="text-[11px] md:text-xs uppercase tracking-wider text-slate-400 font-bold mb-2 md:mb-3">{{ $t('dashboard.models.edit.specifications') }}</h3>
                <div class="space-y-1.5 md:space-y-2">
                  <div v-for="(value, key) in selectedModel.specifications" :key="key" class="flex justify-between text-xs md:text-sm">
                    <span class="text-slate-500">{{ key }}</span>
                    <span class="text-slate-900 font-medium">{{ value }}</span>
                  </div>
                </div>
              </div>

              <!-- CTA -->
              <div class="mt-auto pt-3 md:pt-4">
                <button
                  v-if="!showContactForm"
                  @click="showContactForm = true"
                  class="w-full min-h-[48px] py-3 md:py-3.5 bg-[var(--theme-color)] text-white rounded-xl font-semibold text-sm hover:opacity-90 transition-opacity shadow-sm active:scale-[0.98]"
                >
                  {{ $t('showroom.public.askQuestion') }}
                </button>

                <div v-else class="bg-slate-50 p-3 md:p-4 rounded-xl border border-slate-100">
                  <h3 class="text-sm md:text-base font-semibold text-slate-900 mb-3 md:mb-4">{{ $t('showroom.public.contact.title') }}</h3>
                  <div class="space-y-2 md:space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 md:gap-3">
                      <input
                        v-model="contactForm.name"
                        :placeholder="$t('showroom.public.contact.name')"
                        class="w-full bg-white border border-slate-200 text-slate-800 px-3 md:px-4 py-2.5 md:py-3 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all"
                      />
                      <input
                        v-model="contactForm.email"
                        type="email"
                        :placeholder="$t('showroom.public.contact.email')"
                        class="w-full bg-white border border-slate-200 text-slate-800 px-3 md:px-4 py-2.5 md:py-3 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all"
                      />
                    </div>
                    <textarea
                      v-model="contactForm.message"
                      rows="3"
                      :placeholder="$t('showroom.public.contact.message')"
                      class="w-full bg-white border border-slate-200 text-slate-800 px-3 md:px-4 py-2.5 md:py-3 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all resize-none"
                    />
                    <div class="flex gap-2 md:gap-3 pt-1">
                      <button @click="showContactForm = false" class="flex-1 min-h-[44px] py-2.5 text-slate-500 text-sm font-medium hover:text-slate-700 transition-colors active:scale-95">
                        {{ $t('showroom.public.contact.cancel') }}
                      </button>
                      <button @click="submitContact" :disabled="submitting" class="flex-1 min-h-[44px] py-2.5 bg-[var(--theme-color)] text-white rounded-lg text-sm font-semibold hover:opacity-90 transition-opacity disabled:opacity-50 shadow-sm active:scale-95">
                        {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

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
         class="fixed bottom-6 left-6 z-40 px-5 py-3 bg-[var(--theme-color)] text-white rounded-full font-bold shadow-lg flex items-center gap-2 hover:scale-105 transition-transform"
         v-if="!showStudio"
    >
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
      </svg>
      <span>Studio AR</span>
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from '~/composables/useToast'
import IconAR from '~/components/icons/IconAR.vue'
import ShowroomStudio from '~/components/showroom/ShowroomStudio.vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const { t } = useI18n()
const toast = useToast()

// State
const selectedCollection = ref<number | null>(null)
const searchQuery = ref('')
const selectedModel = ref<any>(null)
const currentSlide = ref(0)
const showList = ref(true) // Helper specifically for this layout
const showStudio = ref(false)
const showContactForm = ref(false)
const submitting = ref(false)
const contactForm = ref({
  name: '',
  email: '',
  phone: '',
  company: '',
  message: ''
})

const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => {
  if (!props.showroom?.models) return []
  if (selectedCollection.value === null) return props.showroom.models
  return props.showroom.models.filter((m: any) => m.collection_id === selectedCollection.value)
})

const getModelImage = (model: any) => {
  if (model.images?.length > 0) {
    const thumb = model.images.find((i: any) => i.is_thumbnail) || model.images[0]
    return `/storage/${thumb.file_path}`
  }
  return undefined
}

const mediaList = computed(() => {
  if (!selectedModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []
  if (selectedModel.value.images?.length > 0) {
    selectedModel.value.images.forEach((img: any) => {
      list.push({ type: 'image', url: `/storage/${img.file_path}` })
    })
  }
  list.push({ type: '3d' })
  return list
})

const nextSlide = () => {
  currentSlide.value = currentSlide.value < mediaList.value.length - 1 ? currentSlide.value + 1 : 0
}

const prevSlide = () => {
  currentSlide.value = currentSlide.value > 0 ? currentSlide.value - 1 : mediaList.value.length - 1
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const statusLabels: Record<string, string> = {
  available: t('dashboard.models.status.available'),
  out_of_stock: t('dashboard.models.status.outOfStock'),
  coming_soon: t('dashboard.models.status.comingSoon'),
  discontinued: t('dashboard.models.status.discontinued')
}

const visibleVariants = ref<string[]>([])
const currentVariant = ref<string | null>(null)
const modelViewerRef = ref<any>(null)

const onModelLoad = (event: any) => {
  const viewer = event.target
  if (viewer && viewer.availableVariants && viewer.availableVariants.length > 0) {
    visibleVariants.value = viewer.availableVariants
    // Use the first variant or null if none selected yet, but usually model-viewer handles defaults
  } else {
    visibleVariants.value = []
  }
}

const selectVariant = (variantName: string) => {
  currentVariant.value = variantName
  // Force update the model-viewer variant
  // Note: we can't easily bind variant-name prop if we want to support both default and changed states easily,
  // direct DOM manipulation or simpler prop binding works. Let's try reactive approach first if binding exists,
  // but model-viewer usage often requires setting the property directly on the element.
  const viewer = document.querySelector('model-viewer') as any
  if (viewer) {
    viewer.variantName = variantName
  }
}

// Helper to determine button color for variants (heuristic)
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

const openDetail = async (model: any) => {
  selectedModel.value = model
  showContactForm.value = false
  currentSlide.value = 0
  visibleVariants.value = [] // Reset variants
  currentVariant.value = null
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {}
}

const closeDetail = () => {
  selectedModel.value = null
  showContactForm.value = false
  visibleVariants.value = []
}

const submitContact = async () => {
  if (!contactForm.value.name || !contactForm.value.email) {
    toast.warning(t('showroom.public.contact.warning'))
    return
  }

  submitting.value = true
  try {
    await $fetch(`/api/showroom/${props.slug}/contact`, {
      method: 'POST',
      body: { ...contactForm.value, model_id: selectedModel.value?.id }
    })
    toast.success(t('showroom.public.contact.success'))
    showContactForm.value = false
    contactForm.value = { name: '', email: '', phone: '', company: '', message: '' }
  } catch (e) {
    toast.error(t('showroom.public.contact.error'))
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
/* Hide scrollbar for horizontal scroll */
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}
.modal-enter-active > div:last-child,
.modal-leave-active > div:last-child {
  transition: transform 0.3s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}
.modal-enter-from > div:last-child {
  transform: translateY(100%);
}
@media (min-width: 768px) {
  .modal-enter-from > div:last-child {
    transform: scale(0.95) translateY(20px);
  }
}
</style>
