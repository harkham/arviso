<template>
  <div class="min-h-screen bg-slate-900" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="relative z-10 px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-8 sm:pb-12 text-center">
      <!-- Banner Background (Premium only) -->
      <div
        v-if="showroom.company.banner && showroom.company.plan !== 'free'"
        class="absolute inset-0 bg-cover bg-center opacity-10"
        :style="{ backgroundImage: `url(/storage/${showroom.company.banner})` }"
      />
      <div class="absolute inset-0 bg-gradient-to-b from-slate-900 via-slate-900/95 to-slate-900" />

      <div class="relative max-w-3xl mx-auto" v-if="showroom.company.plan !== 'free'">
        <div v-if="showroom.company.logo" class="mb-6">
          <img
            :src="`/storage/${showroom.company.logo}`"
            class="w-20 h-20 sm:w-24 sm:h-24 object-contain rounded-2xl bg-white p-2 shadow-xl mx-auto"
            alt="Logo"
          />
        </div>
        <div v-else class="w-20 h-20 sm:w-24 sm:h-24 flex items-center justify-center text-3xl sm:text-4xl font-bold bg-[var(--theme-color)] text-white rounded-2xl shadow-xl mx-auto mb-6">
          {{ showroom.company.name?.charAt(0) || '?' }}
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-3">{{ showroom.company.name }}</h1>
        <p v-if="showroom.company.description" class="text-slate-400 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">{{ showroom.company.description }}</p>
      </div>

      <!-- Free Plan Header -->
      <div class="relative max-w-3xl mx-auto" v-else>
        <div class="w-20 h-20 flex items-center justify-center text-3xl font-bold bg-[var(--theme-color)] text-white rounded-2xl shadow-xl mx-auto mb-6">A</div>
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-3">{{ $t('showroom.public.defaultTitle') }}</h1>
        <p class="text-slate-400 text-sm sm:text-base max-w-xl mx-auto">{{ $t('showroom.public.defaultSubtitle') }}</p>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-24">
      <!-- Collection Tabs -->
      <div v-if="showroom.collections?.length > 0" class="flex flex-wrap gap-2 justify-center mb-8 sm:mb-12 sticky top-4 z-40 py-3">
        <button
          class="px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-medium transition-all border"
          :class="selectedCollection === null
            ? 'bg-[var(--theme-color)] border-[var(--theme-color)] text-white shadow-lg'
            : 'bg-slate-800/90 backdrop-blur border-slate-700 text-slate-300 hover:bg-slate-700 hover:text-white'"
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button
          v-for="col in showroom.collections"
          :key="col.id"
          class="px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-medium transition-all border"
          :class="selectedCollection === col.id
            ? 'bg-[var(--theme-color)] border-[var(--theme-color)] text-white shadow-lg'
            : 'bg-slate-800/90 backdrop-blur border-slate-700 text-slate-300 hover:bg-slate-700 hover:text-white'"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </div>

      <!-- Empty State -->
      <div v-if="filteredModels.length === 0" class="text-center py-16 sm:py-24">
        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-800 flex items-center justify-center">
          <svg class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
        </div>
        <p class="text-slate-400">{{ $t('showroom.public.models.empty') }}</p>
      </div>

      <!-- Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
        <div
          v-for="model in filteredModels"
          :key="model.id"
          class="group bg-slate-800 rounded-2xl overflow-hidden cursor-pointer border border-slate-700/50 transition-all duration-300 hover:border-slate-600 hover:shadow-xl hover:shadow-black/20 hover:-translate-y-1"
          :class="{ 'ring-2 ring-[var(--theme-color)] ring-offset-2 ring-offset-slate-900': model.visibility === 'featured' }"
          @click="openDetail(model)"
        >
          <!-- Image -->
          <div class="aspect-square bg-slate-700/50 relative overflow-hidden">
            <img
              v-if="getModelImage(model)"
              :src="getModelImage(model)"
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              alt=""
            />
            <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                camera-orbit="45deg 55deg 2.5m"
                auto-rotate
                disable-zoom
                interaction-prompt="none"
                loading="lazy"
                class="w-full h-full"
              />
            </ClientOnly>

            <!-- Featured Badge -->
            <div v-if="model.visibility === 'featured'" class="absolute top-3 left-3 px-2.5 py-1 bg-amber-500 text-amber-950 text-[10px] font-bold uppercase tracking-wide rounded-full">
              {{ $t('showroom.public.models.featured') }}
            </div>
          </div>

          <!-- Info -->
          <div class="p-4 sm:p-5">
            <h3 class="text-base sm:text-lg font-semibold text-white mb-1.5 line-clamp-1">{{ model.name }}</h3>
            <p v-if="model.description" class="text-slate-400 text-sm line-clamp-2 mb-3">{{ model.description }}</p>
            <div class="flex flex-wrap gap-2 items-center">
              <span v-if="model.price" class="px-3 py-1 bg-emerald-500/15 text-emerald-400 text-sm font-semibold rounded-lg">
                {{ formatPrice(model.price, model.currency) }}
              </span>
              <span v-if="model.category" class="px-2.5 py-1 bg-slate-700 text-slate-300 text-xs rounded-lg">
                {{ model.category }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Detail Modal -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="selectedModel" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" @click.self="closeDetail">
          <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm" @click="closeDetail" />

          <div class="relative bg-slate-800 w-full sm:max-w-4xl sm:rounded-2xl overflow-hidden shadow-2xl max-h-[95vh] sm:max-h-[90vh] flex flex-col">
            <!-- Close Button -->
            <button
              class="absolute top-3 right-3 sm:top-4 sm:right-4 z-30 w-10 h-10 flex items-center justify-center rounded-full bg-black/50 backdrop-blur text-white/80 hover:text-white hover:bg-black/70 transition-all"
              @click="closeDetail"
            >
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>

            <div class="flex flex-col sm:grid sm:grid-cols-2 flex-1 overflow-hidden">
              <!-- Media Section -->
              <div class="h-64 sm:h-auto bg-slate-700/50 relative flex-shrink-0">
                <div v-if="mediaList.length > 0" class="w-full h-full relative">
                  <!-- Navigation Arrows -->
                  <template v-if="mediaList.length > 1">
                    <button class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-black/50 backdrop-blur text-white flex items-center justify-center z-10 hover:bg-black/70 transition-colors" @click="prevSlide">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-black/50 backdrop-blur text-white flex items-center justify-center z-10 hover:bg-black/70 transition-colors" @click="nextSlide">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </button>
                  </template>

                  <!-- Slides -->
                  <div class="flex w-full h-full overflow-hidden">
                    <div
                      class="flex transition-transform duration-300 ease-out h-full"
                      :style="{ transform: `translateX(-${currentSlide * 100}%)`, width: `${mediaList.length * 100}%` }"
                    >
                      <div v-for="(item, idx) in mediaList" :key="idx" class="h-full flex items-center justify-center" :style="{ width: `${100 / mediaList.length}%` }">
                        <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain" />
                        <ClientOnly v-else-if="item.type === '3d'">
                          <model-viewer
                            :src="`/storage/${selectedModel.file_path}`"
                            camera-controls
                            auto-rotate
                            ar
                            ar-modes="scene-viewer quick-look webxr"
                            :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                            class="w-full h-full"
                          >
                            <button slot="ar-button" class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 px-5 py-2.5 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg flex items-center gap-2 hover:shadow-xl transition-shadow">
                              <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                              {{ $t('showroom.public.viewAR') }}
                            </button>
                          </model-viewer>
                        </ClientOnly>
                      </div>
                    </div>
                  </div>

                  <!-- Dots -->
                  <div v-if="mediaList.length > 1" class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                    <button
                      v-for="(_, idx) in mediaList"
                      :key="idx"
                      class="w-2 h-2 rounded-full transition-all"
                      :class="currentSlide === idx ? 'bg-white w-4' : 'bg-white/40 hover:bg-white/60'"
                      @click="currentSlide = idx"
                    />
                  </div>
                </div>
              </div>

              <!-- Info Section -->
              <div class="flex-1 overflow-y-auto p-5 sm:p-8 flex flex-col">
                <!-- Header -->
                <div class="mb-4 sm:mb-6">
                  <div v-if="selectedModel.visibility === 'featured'" class="inline-block px-2.5 py-1 bg-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-wide rounded-full mb-2">
                    {{ $t('showroom.public.models.featured') }}
                  </div>
                  <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-xl sm:text-2xl font-bold text-white">{{ selectedModel.name }}</h2>
                    <div v-if="selectedModel.price" class="text-xl sm:text-2xl font-bold text-emerald-400">
                      {{ formatPrice(selectedModel.price, selectedModel.currency) }}
                    </div>
                  </div>
                </div>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mb-4" v-if="selectedModel.category || selectedModel.status">
                  <span v-if="selectedModel.category" class="px-3 py-1 bg-slate-700 text-slate-300 text-xs rounded-lg">{{ selectedModel.category }}</span>
                  <span v-if="selectedModel.status" class="px-3 py-1 bg-slate-700 text-slate-300 text-xs rounded-lg">{{ statusLabels[selectedModel.status] || selectedModel.status }}</span>
                </div>

                <!-- Description -->
                <p v-if="selectedModel.description" class="text-slate-300 text-sm sm:text-base leading-relaxed mb-4">{{ selectedModel.description }}</p>
                <div v-if="selectedModel.long_description" class="text-slate-400 text-sm leading-relaxed whitespace-pre-wrap mb-4">{{ selectedModel.long_description }}</div>

                <!-- Specs -->
                <div v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0" class="mb-6">
                  <h3 class="text-sm font-semibold text-white mb-3">{{ $t('dashboard.models.edit.specifications') }}</h3>
                  <div class="bg-slate-900/50 rounded-xl overflow-hidden">
                    <div v-for="(value, key) in selectedModel.specifications" :key="key" class="flex justify-between py-2.5 px-4 border-b border-slate-700/50 last:border-0">
                      <span class="text-slate-400 text-sm">{{ key }}</span>
                      <span class="text-white text-sm font-medium">{{ value }}</span>
                    </div>
                  </div>
                </div>

                <!-- CTA -->
                <div class="mt-auto pt-4">
                  <button
                    v-if="!showContactForm"
                    @click="showContactForm = true"
                    class="w-full py-3.5 bg-[var(--theme-color)] text-white rounded-xl font-semibold text-sm hover:opacity-90 transition-opacity"
                  >
                    {{ $t('showroom.public.askQuestion') }}
                  </button>

                  <!-- Contact Form -->
                  <div v-else class="bg-slate-900/50 p-4 sm:p-5 rounded-xl">
                    <h3 class="text-base font-semibold text-white mb-4">{{ $t('showroom.public.contact.title') }}</h3>
                    <div class="space-y-3">
                      <input
                        v-model="contactForm.name"
                        :placeholder="$t('showroom.public.contact.name')"
                        class="w-full bg-slate-800 border border-slate-700 text-white px-4 py-2.5 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] transition-colors"
                      />
                      <input
                        v-model="contactForm.email"
                        type="email"
                        :placeholder="$t('showroom.public.contact.email')"
                        class="w-full bg-slate-800 border border-slate-700 text-white px-4 py-2.5 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] transition-colors"
                      />
                      <textarea
                        v-model="contactForm.message"
                        rows="3"
                        :placeholder="$t('showroom.public.contact.message')"
                        class="w-full bg-slate-800 border border-slate-700 text-white px-4 py-2.5 rounded-lg text-sm outline-none focus:border-[var(--theme-color)] transition-colors resize-none"
                      />
                      <div class="flex gap-3 pt-1">
                        <button @click="showContactForm = false" class="flex-1 py-2.5 text-slate-400 text-sm font-medium hover:text-white transition-colors">
                          {{ $t('showroom.public.contact.cancel') }}
                        </button>
                        <button @click="submitContact" :disabled="submitting" class="flex-1 py-2.5 bg-[var(--theme-color)] text-white rounded-lg text-sm font-semibold hover:opacity-90 transition-opacity disabled:opacity-50">
                          {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- Footer -->
    <footer class="text-center py-8 text-slate-500 text-sm border-t border-slate-800">
      <p>{{ $t('showroom.public.footer.poweredBy') }} <strong class="text-slate-400">ARVISO</strong></p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from '~/composables/useToast'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const toast = useToast()
const { t } = useI18n()

const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactForm = ref(false)
const submitting = ref(false)
const currentSlide = ref(0)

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
  return null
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
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const statusLabels: Record<string, string> = {
  available: t('dashboard.models.status.available'),
  out_of_stock: t('dashboard.models.status.outOfStock'),
  coming_soon: t('dashboard.models.status.comingSoon'),
  discontinued: t('dashboard.models.status.discontinued')
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  showContactForm.value = false
  currentSlide.value = 0

  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {}
}

const closeDetail = () => {
  selectedModel.value = null
  showContactForm.value = false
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
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}
.modal-enter-active .relative,
.modal-leave-active .relative {
  transition: transform 0.3s ease, opacity 0.3s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}
.modal-enter-from .relative {
  transform: translateY(100%);
}
@media (min-width: 640px) {
  .modal-enter-from .relative {
    transform: scale(0.95);
  }
}
.modal-leave-to .relative {
  opacity: 0;
}
</style>
