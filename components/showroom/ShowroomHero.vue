<template>
  <div class="min-h-screen bg-slate-900 text-white font-sans" :style="{ '--theme-color': themeColor, '--theme-rgb': themeRgb }">
    <!-- Sticky Header -->
    <header class="sticky top-0 left-0 right-0 z-50 px-4 sm:px-6 lg:px-10 py-4 lg:py-5 flex justify-between items-center bg-slate-900/90 backdrop-blur-lg border-b border-white/5 shadow-lg">
      <div class="flex items-center gap-3">
        <img
          v-if="showroom.company.logo"
          :src="`/storage/${showroom.company.logo}`"
          class="h-8 sm:h-10 lg:h-12 w-auto object-contain rounded-lg"
          :alt="showroom.company.name"
        />
        <span v-else class="font-bold text-lg sm:text-xl lg:text-2xl tracking-tight">{{ showroom.company.name }}</span>
      </div>
      <div class="text-xs sm:text-sm text-slate-400 font-medium uppercase tracking-wider hidden sm:block">
        {{ showroom.name }}
      </div>
    </header>

    <!-- Hero Section -->
    <section
      v-if="featuredModel"
      class="relative min-h-[calc(100vh-72px)] sm:min-h-[calc(100vh-80px)] lg:h-[calc(100vh-88px)] flex items-end lg:items-center overflow-hidden bg-gradient-radial from-slate-800/50 via-slate-900 to-slate-900"
    >
      <!-- Background Gradient Overlay -->
      <div
        class="absolute inset-0 z-0 bg-gradient-to-br from-transparent via-transparent to-slate-900/80 pointer-events-none"
        :style="{
          background: `radial-gradient(circle at 70% 50%, rgba(var(--theme-rgb), 0.15), #0f172a 70%)`
        }"
      ></div>

      <!-- 3D Model Viewer -->
      <div class="absolute inset-0 z-[1] w-full h-full">
        <ClientOnly>
          <model-viewer
            :src="`/storage/${featuredModel.file_path}`"
            camera-orbit="45deg 55deg 2.5m"
            auto-rotate
            interaction-prompt="auto"
            camera-controls
            disable-zoom
            shadow-intensity="1"
            class="w-full h-full"
          ></model-viewer>
        </ClientOnly>
      </div>

      <!-- Product Info Overlay -->
      <div class="relative z-[2] w-full px-4 sm:px-6 lg:px-10 py-8 sm:py-10 lg:py-0 lg:absolute lg:left-0 lg:top-1/2 lg:-translate-y-1/2 lg:max-w-2xl">
        <div class="bg-gradient-to-br from-slate-900/90 via-slate-900/80 to-transparent backdrop-blur-md rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-10 border border-white/10 shadow-2xl lg:bg-transparent lg:backdrop-blur-none lg:border-none">
          <!-- Featured Badge -->
          <span
            class="inline-block px-3 sm:px-4 py-1.5 sm:py-2 bg-[var(--theme-color)] text-white text-xs sm:text-sm font-bold uppercase rounded-full shadow-lg mb-4 sm:mb-6"
            :style="{ boxShadow: '0 4px 20px rgba(var(--theme-rgb), 0.4)' }"
          >
            Featured
          </span>

          <!-- Title -->
          <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-black mb-3 sm:mb-5 leading-tight tracking-tighter text-transparent bg-clip-text bg-gradient-to-br from-white to-slate-400 drop-shadow-lg">
            {{ featuredModel.name }}
          </h1>

          <!-- Description -->
          <p class="text-base sm:text-lg lg:text-xl text-slate-300 mb-6 sm:mb-8 leading-relaxed drop-shadow-md">
            {{ featuredModel.description }}
          </p>

          <!-- Price -->
          <div v-if="featuredModel.price" class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-6 sm:mb-8">
            {{ formatPrice(featuredModel.price, featuredModel.currency) }}
          </div>

          <!-- CTA Button -->
          <button
            class="w-full sm:w-auto px-8 sm:px-10 py-3 sm:py-4 bg-white text-slate-900 rounded-full font-bold text-sm sm:text-base shadow-2xl transition-all duration-300 hover:-translate-y-1 hover:scale-105 active:scale-95"
            :style="{ boxShadow: '0 10px 40px -10px rgba(255, 255, 255, 0.5)' }"
            @click="openDetail(featuredModel)"
          >
            {{ $t('showroom.public.details') || 'View Details' }}
          </button>
        </div>
      </div>
    </section>

    <!-- Products Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-12 sm:py-16 lg:py-20">
      <!-- Section Title -->
      <div class="text-center mb-10 sm:mb-12 lg:mb-16">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-light uppercase tracking-[0.3em] sm:tracking-[0.4em] text-slate-500 mb-4 sm:mb-6">
          {{ $t('dashboard.tabs.products') }}
        </h2>
        <div class="w-16 sm:w-20 h-0.5 bg-[var(--theme-color)] mx-auto"></div>
      </div>

      <!-- Collection Filter Tabs -->
      <div
        v-if="showroom.collections && showroom.collections.length > 0"
        class="flex flex-wrap gap-2 sm:gap-3 justify-center mb-10 sm:mb-12 lg:mb-16"
      >
        <button
          class="px-4 sm:px-6 lg:px-7 py-2 sm:py-2.5 lg:py-3 rounded-full border border-white/10 bg-transparent text-slate-400 text-xs sm:text-sm font-medium transition-all duration-300 hover:border-white/30 hover:text-white active:scale-95"
          :class="{
            '!bg-[var(--theme-color)] !border-[var(--theme-color)] !text-white shadow-lg': selectedCollection === null
          }"
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button
          v-for="col in showroom.collections"
          :key="col.id"
          class="px-4 sm:px-6 lg:px-7 py-2 sm:py-2.5 lg:py-3 rounded-full border border-white/10 bg-transparent text-slate-400 text-xs sm:text-sm font-medium transition-all duration-300 hover:border-white/30 hover:text-white active:scale-95"
          :class="{
            '!bg-[var(--theme-color)] !border-[var(--theme-color)] !text-white shadow-lg': selectedCollection === col.id
          }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </div>

      <!-- Empty State -->
      <div v-if="filteredModels.length === 0" class="text-center py-16 sm:py-20 lg:py-24">
        <p class="text-slate-400 text-base sm:text-lg">{{ $t('showroom.public.models.empty') }}</p>
      </div>

      <!-- Products Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8 lg:gap-10">
        <div
          v-for="model in filteredModels"
          :key="model.id"
          class="group cursor-pointer transition-all duration-300 hover:-translate-y-2 active:scale-95"
          @click="openDetail(model)"
        >
          <!-- Product Image/Model -->
          <div class="aspect-square bg-slate-800 rounded-2xl sm:rounded-3xl mb-4 sm:mb-5 overflow-hidden border border-white/5 transition-all duration-300 group-hover:bg-slate-700 group-hover:border-white/10 group-hover:shadow-2xl relative">
            <img
              v-if="model.images && model.images.find((i:any) => i.is_thumbnail)"
              :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              :alt="model.name"
            />
            <img
              v-else-if="model.images && model.images.length > 0"
              :src="`/storage/${model.images[0].file_path}`"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              :alt="model.name"
            />
            <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                camera-orbit="45deg 55deg 2.5m"
                disable-zoom
                loading="lazy"
                class="w-full h-full"
              ></model-viewer>
            </ClientOnly>

            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center p-4">
              <span class="text-white text-sm font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100">
                View Details
              </span>
            </div>
          </div>

          <!-- Product Info -->
          <div class="px-2">
            <h3 class="text-base sm:text-lg font-semibold mb-2 group-hover:text-[var(--theme-color)] transition-colors duration-300 line-clamp-2">
              {{ model.name }}
            </h3>
            <div class="flex items-center gap-2">
              <span v-if="model.price" class="text-slate-400 font-medium text-sm sm:text-base">
                {{ formatPrice(model.price, model.currency) }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal -->
    <Transition
      enter-active-class="transition-opacity duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="selectedModel"
        class="fixed inset-0 bg-slate-900/95 backdrop-blur-xl z-[100] flex items-center justify-center p-4 sm:p-6 lg:p-10 overflow-y-auto"
        @click.self="closeDetail"
      >
        <Transition
          enter-active-class="transition-all duration-300 ease-out"
          enter-from-class="opacity-0 scale-95"
          enter-to-class="opacity-100 scale-100"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 scale-100"
          leave-to-class="opacity-0 scale-95"
        >
          <div
            class="bg-slate-800 rounded-2xl sm:rounded-3xl lg:rounded-[32px] w-full max-w-6xl max-h-[90vh] sm:max-h-[85vh] grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] overflow-hidden shadow-2xl border border-white/10 relative my-auto"
            @click.stop
          >
            <!-- Close Button -->
            <button
              class="absolute top-4 right-4 sm:top-6 sm:right-6 lg:top-7 lg:right-7 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-slate-900/80 text-white text-xl sm:text-2xl z-20 transition-all duration-300 flex items-center justify-center backdrop-blur-md hover:bg-white hover:text-slate-900 hover:rotate-90 active:scale-90"
              @click="closeDetail"
              aria-label="Close"
            >
              &times;
            </button>

            <!-- Media Carousel Section -->
            <div class="bg-gradient-radial from-slate-700 via-slate-800 to-slate-900 relative h-[50vh] sm:h-[60vh] lg:h-full">
              <!-- With Media (Images + 3D) -->
              <div v-if="hasMedia" class="relative w-full h-full">
                <!-- Navigation Buttons -->
                <button
                  v-if="mediaList.length > 1"
                  class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/10 border border-white/20 text-white text-lg sm:text-xl flex items-center justify-center cursor-pointer hover:bg-white/20 active:scale-90 z-10 transition-all duration-200"
                  @click="prevSlide"
                  aria-label="Previous"
                >
                  &#8249;
                </button>
                <button
                  v-if="mediaList.length > 1"
                  class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/10 border border-white/20 text-white text-lg sm:text-xl flex items-center justify-center cursor-pointer hover:bg-white/20 active:scale-90 z-10 transition-all duration-200"
                  @click="nextSlide"
                  aria-label="Next"
                >
                  &#8250;
                </button>

                <!-- Carousel -->
                <div class="flex w-full h-full transition-transform duration-500 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
                  <div v-for="(item, idx) in mediaList" :key="idx" class="min-w-full h-full flex items-center justify-center p-4 sm:p-6">
                    <img
                      v-if="item.type === 'image'"
                      :src="item.url"
                      class="w-full h-full object-contain rounded-lg"
                      :alt="`${selectedModel.name} - Image ${idx + 1}`"
                    />
                    <ClientOnly v-else-if="item.type === '3d'">
                      <model-viewer
                        :src="`/storage/${selectedModel.file_path}`"
                        camera-controls
                        auto-rotate
                        ar
                        :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                        interaction-prompt="auto"
                        camera-orbit="30deg 75deg 150%"
                        class="w-full h-full"
                      >
                        <button
                          slot="ar-button"
                          class="absolute bottom-6 sm:bottom-10 left-1/2 -translate-x-1/2 px-6 sm:px-8 py-3 sm:py-4 bg-white text-slate-800 rounded-full text-sm sm:text-base font-bold cursor-pointer shadow-xl transition-all duration-300 flex items-center gap-2 hover:scale-105 active:scale-95"
                          @click="trackAR"
                        >
                          <IconAR class="w-4 h-4 sm:w-5 sm:h-5 text-[var(--theme-color)]" />
                          {{ $t('showroom.public.viewAR') }}
                        </button>
                      </model-viewer>
                    </ClientOnly>
                  </div>
                </div>

                <!-- Carousel Indicators -->
                <div
                  v-if="mediaList.length > 1"
                  class="absolute bottom-4 sm:bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-10"
                >
                  <button
                    v-for="(item, idx) in mediaList"
                    :key="idx"
                    class="w-2 h-2 rounded-full cursor-pointer transition-all duration-300"
                    :class="currentSlide === idx ? 'bg-white w-4 sm:w-6' : 'bg-white/40 hover:bg-white/60'"
                    @click="currentSlide = idx"
                    :aria-label="`Go to slide ${idx + 1}`"
                  ></button>
                </div>
              </div>

              <!-- Only 3D Model (No Images) -->
              <ClientOnly v-else>
                <model-viewer
                  :src="`/storage/${selectedModel.file_path}`"
                  camera-controls
                  auto-rotate
                  ar
                  :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                  interaction-prompt="auto"
                  camera-orbit="30deg 75deg 150%"
                  class="w-full h-full"
                >
                  <button
                    slot="ar-button"
                    class="absolute bottom-6 sm:bottom-10 left-1/2 -translate-x-1/2 px-6 sm:px-8 py-3 sm:py-4 bg-white text-slate-800 rounded-full text-sm sm:text-base font-bold cursor-pointer shadow-xl transition-all duration-300 flex items-center gap-2 hover:scale-105 active:scale-95"
                    @click="trackAR"
                  >
                    <IconAR class="w-4 h-4 sm:w-5 sm:h-5 text-[var(--theme-color)]" />
                    {{ $t('showroom.public.viewAR') }}
                  </button>
                </model-viewer>
              </ClientOnly>
            </div>

            <!-- Product Details Section -->
            <div class="p-6 sm:p-8 lg:p-10 xl:p-12 overflow-y-auto flex flex-col bg-slate-800/50 max-h-[40vh] sm:max-h-[30vh] lg:max-h-full">
              <!-- Title & Price -->
              <div class="mb-6 sm:mb-8">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold mb-3 tracking-tight text-white leading-tight">
                  {{ selectedModel.name }}
                </h2>
                <div v-if="selectedModel.price" class="text-2xl sm:text-3xl lg:text-4xl font-light text-emerald-400">
                  {{ formatPrice(selectedModel.price, selectedModel.currency) }}
                </div>
              </div>

              <!-- Description -->
              <p v-if="selectedModel.description" class="text-base sm:text-lg leading-relaxed text-slate-300 mb-8 sm:mb-10">
                {{ selectedModel.description }}
              </p>

              <!-- Contact Button/Form -->
              <div class="mt-auto">
                <button
                  v-if="!showContactForm"
                  @click="showContactForm = true"
                  class="w-full py-3 sm:py-4 bg-[var(--theme-color)] text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base cursor-pointer transition-all duration-300 hover:opacity-90 active:scale-95 shadow-lg"
                >
                  {{ $t('showroom.public.askQuestion') }}
                </button>

                <!-- Contact Form -->
                <div v-else class="bg-white/5 p-4 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl border border-white/5">
                  <h3 class="text-lg sm:text-xl font-bold mb-4 sm:mb-6 text-white">
                    {{ $t('showroom.public.contact.title') || 'Contact Us' }}
                  </h3>
                  <form @submit.prevent="handleContactSubmit" class="flex flex-col gap-3 sm:gap-4">
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                      <input
                        v-model="contactForm.name"
                        type="text"
                        :placeholder="$t('showroom.public.contact.name') || 'Name'"
                        required
                        class="flex-1 bg-slate-900/40 border border-white/10 p-3 sm:p-3.5 rounded-xl text-white text-sm sm:text-base placeholder:text-slate-500 outline-none transition-all duration-300 focus:border-[var(--theme-color)] focus:bg-slate-900/60 focus:ring-2 focus:ring-[var(--theme-color)]/20"
                      />
                      <input
                        v-model="contactForm.email"
                        type="email"
                        :placeholder="$t('showroom.public.contact.email') || 'Email'"
                        required
                        class="flex-1 bg-slate-900/40 border border-white/10 p-3 sm:p-3.5 rounded-xl text-white text-sm sm:text-base placeholder:text-slate-500 outline-none transition-all duration-300 focus:border-[var(--theme-color)] focus:bg-slate-900/60 focus:ring-2 focus:ring-[var(--theme-color)]/20"
                      />
                    </div>
                    <textarea
                      v-model="contactForm.message"
                      :placeholder="$t('showroom.public.contact.message') || 'Your message...'"
                      required
                      rows="4"
                      class="w-full bg-slate-900/40 border border-white/10 p-3 sm:p-3.5 rounded-xl text-white text-sm sm:text-base placeholder:text-slate-500 outline-none resize-none transition-all duration-300 focus:border-[var(--theme-color)] focus:bg-slate-900/60 focus:ring-2 focus:ring-[var(--theme-color)]/20"
                    ></textarea>
                    <div class="flex flex-col-reverse sm:flex-row gap-3 sm:gap-4">
                      <button
                        type="button"
                        @click="cancelContactForm"
                        class="flex-1 text-slate-400 py-3 text-sm sm:text-base font-medium hover:text-white transition-colors duration-300"
                      >
                        {{ $t('common.cancel') || 'Cancel' }}
                      </button>
                      <button
                        type="submit"
                        class="flex-1 py-3 bg-[var(--theme-color)] text-white rounded-xl font-bold text-sm sm:text-base cursor-pointer transition-all duration-300 hover:opacity-90 active:scale-95 shadow-lg"
                      >
                        {{ $t('common.send') || 'Send' }}
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-white/5 py-8 sm:py-10 lg:py-12 px-4 sm:px-6 lg:px-10">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-6 sm:gap-4">
          <!-- Company Info -->
          <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4">
            <img
              v-if="showroom.company.logo"
              :src="`/storage/${showroom.company.logo}`"
              class="h-8 w-auto object-contain rounded-lg opacity-80"
              :alt="showroom.company.name"
            />
            <div class="text-center sm:text-left">
              <p class="text-slate-400 text-sm sm:text-base font-medium">
                {{ showroom.company.name }}
              </p>
              <p class="text-slate-500 text-xs sm:text-sm">
                {{ showroom.name }}
              </p>
            </div>
          </div>

          <!-- ARVISO Branding -->
          <div class="text-center sm:text-right">
            <p class="text-slate-500 text-xs sm:text-sm mb-1">
              Powered by
            </p>
            <a
              href="https://arviso.io"
              target="_blank"
              rel="noopener noreferrer"
              class="text-[var(--theme-color)] font-bold text-sm sm:text-base hover:underline transition-all duration-300 hover:text-white"
            >
              ARVISO
            </a>
          </div>
        </div>

        <!-- Copyright -->
        <div class="mt-6 sm:mt-8 pt-6 sm:pt-8 border-t border-white/5 text-center">
          <p class="text-slate-500 text-xs sm:text-sm">
            &copy; {{ new Date().getFullYear() }} {{ showroom.company.name }}. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const { t } = useI18n()
const toast = useToast()

// State
const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactForm = ref(false)
const currentSlide = ref(0)
const contactForm = ref({
  name: '',
  email: '',
  message: ''
})

// Computed Properties
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const themeRgb = computed(() => {
  const hex = themeColor.value.replace('#', '')
  const r = parseInt(hex.substring(0, 2), 16)
  const g = parseInt(hex.substring(2, 4), 16)
  const b = parseInt(hex.substring(4, 6), 16)
  return `${r}, ${g}, ${b}`
})

const featuredModel = computed(() => {
  if (!props.showroom?.models) return null
  return props.showroom.models.find((m: any) => m.visibility === 'featured') || props.showroom.models[0]
})

const filteredModels = computed(() => {
  if (!props.showroom?.models) return []
  let models = props.showroom.models
  if (selectedCollection.value !== null) {
    models = models.filter((m: any) => m.collection_id === selectedCollection.value)
  }
  return models
})

const hasMedia = computed(() => {
  return selectedModel.value && (selectedModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!selectedModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []

  if (selectedModel.value.images && selectedModel.value.images.length > 0) {
    selectedModel.value.images.forEach((img: any) => {
      const url = img.file_path.startsWith('http') ? img.url : `/storage/${img.file_path}`
      list.push({ type: 'image', url: url })
    })
  }

  list.push({ type: '3d' })
  return list
})

// Methods
const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(price)
}

const openDetail = (model: any) => {
  selectedModel.value = model
  currentSlide.value = 0
  showContactForm.value = false
  contactForm.value = { name: '', email: '', message: '' }
  // Prevent body scroll when modal is open
  document.body.style.overflow = 'hidden'
}

const closeDetail = () => {
  selectedModel.value = null
  showContactForm.value = false
  // Restore body scroll
  document.body.style.overflow = ''
}

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) {
    currentSlide.value++
  } else {
    currentSlide.value = 0
  }
}

const prevSlide = () => {
  if (currentSlide.value > 0) {
    currentSlide.value--
  } else {
    currentSlide.value = mediaList.value.length - 1
  }
}

const cancelContactForm = () => {
  showContactForm.value = false
  contactForm.value = { name: '', email: '', message: '' }
}

const handleContactSubmit = async () => {
  if (!contactForm.value.name || !contactForm.value.email || !contactForm.value.message) {
    toast.add({
      title: t('common.error') || 'Error',
      description: t('showroom.public.contact.fillAllFields') || 'Please fill in all fields',
      color: 'red'
    })
    return
  }

  try {
    await useApi('/api/showrooms/contact', {
      method: 'POST',
      body: {
        showroom_slug: props.slug,
        model_id: selectedModel.value?.id,
        name: contactForm.value.name,
        email: contactForm.value.email,
        message: contactForm.value.message
      }
    })

    toast.add({
      title: t('common.success') || 'Success',
      description: t('showroom.public.contact.success') || 'Your message has been sent successfully',
      color: 'green'
    })

    cancelContactForm()
  } catch (error) {
    console.error('Contact form error:', error)
    toast.add({
      title: t('common.error') || 'Error',
      description: t('showroom.public.contact.error') || 'An error occurred. Please try again.',
      color: 'red'
    })
  }
}

const trackAR = async () => {
  if (!selectedModel.value) return
  try {
    await useApi('/api/track/event', {
      method: 'POST',
      body: {
        event_type: 'ar_activation',
        model_id: selectedModel.value.id,
        metadata: { theme: 'hero' }
      }
    })
  } catch (e) {
    console.error('AR Tracking failed', e)
  }
}

// Cleanup on unmount
onUnmounted(() => {
  document.body.style.overflow = ''
})
</script>

<style scoped>
/* Custom gradient utilities */
.bg-gradient-radial {
  background: radial-gradient(circle at center, #334155 0%, #0f172a 100%);
}

/* Smooth animations */
@keyframes fade-in {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.animate-fade-in {
  animation: fade-in 0.3s ease-out;
}

/* Prevent text selection on buttons */
button {
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Custom scrollbar for modal */
.overflow-y-auto::-webkit-scrollbar {
  width: 8px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: rgba(15, 23, 42, 0.5);
  border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: rgba(148, 163, 184, 0.3);
  border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: rgba(148, 163, 184, 0.5);
}

/* Line clamp utility */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
