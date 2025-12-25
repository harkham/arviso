<template>
  <div
    class="bg-[#fdfbf7] text-slate-900 font-serif selection:bg-[var(--theme-color)] selection:text-white min-h-screen"
    :style="{ '--theme-color': themeColor }"
  >
    <!-- Hero Header -->
    <header class="min-h-screen flex items-center justify-center relative text-center px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
      <div class="absolute inset-0 bg-gradient-to-b from-white/50 via-transparent to-[#fdfbf7]" />

      <div class="relative z-10 max-w-4xl mx-auto w-full">
        <!-- Logo -->
        <div class="mb-8 sm:mb-12 reveal-up">
          <img
            v-if="showroom.company.logo"
            :src="`/storage/${showroom.company.logo}`"
            alt="Logo"
            class="h-20 sm:h-24 lg:h-32 mx-auto drop-shadow-lg object-contain"
          />
          <div
            v-else
            class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full bg-[var(--theme-color)] text-white flex items-center justify-center text-3xl sm:text-4xl font-bold shadow-xl"
          >
            {{ showroom.company.name?.charAt(0) || '?' }}
          </div>
        </div>

        <!-- Title -->
        <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-normal mb-6 sm:mb-8 tracking-tight text-slate-900 leading-[1.1] reveal-up animation-delay-100">
          {{ showroom.company.name }}
        </h1>

        <!-- Description -->
        <p class="font-sans text-base sm:text-lg md:text-xl text-slate-600 leading-relaxed max-w-2xl mx-auto reveal-up animation-delay-200">
          {{ showroom.company.description }}
        </p>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 sm:bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-3 opacity-60 reveal-up animation-delay-300">
          <span class="font-sans text-[10px] uppercase tracking-[0.2em] text-slate-500">
            {{ $t('showroom.public.scrollToDiscover') }}
          </span>
          <div class="text-2xl animate-scroll-bounce text-slate-400">↓</div>
        </div>
      </div>
    </header>

    <!-- Story Sections -->
    <main class="max-w-[1400px] mx-auto py-12 sm:py-16 lg:py-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
      <section
        v-for="(model, index) in filteredModels"
        :key="model.id"
        class="flex flex-col items-center gap-8 sm:gap-12 lg:gap-20 xl:gap-24 mb-20 sm:mb-32 lg:mb-48 xl:mb-56"
        :class="[
          'lg:flex-row',
          Number(index) % 2 !== 0 ? 'lg:flex-row-reverse' : ''
        ]"
      >
        <!-- Content Side -->
        <div class="flex-1 text-center lg:text-left w-full reveal-fade">
          <!-- Chapter Label -->
          <span class="font-sans text-xs tracking-[0.3em] uppercase text-[var(--theme-color)] font-bold block mb-4 sm:mb-6">
            Chapter {{ String(Number(index) + 1).padStart(2, '0') }}
          </span>

          <!-- Model Name -->
          <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-normal mb-4 sm:mb-6 text-slate-900 leading-[1.1]">
            {{ model.name }}
          </h2>

          <!-- Description -->
          <p class="font-sans text-sm sm:text-base md:text-lg leading-relaxed text-slate-600 mb-8 sm:mb-10 max-w-xl mx-auto lg:mx-0">
            {{ model.long_description || model.description }}
          </p>

          <!-- Specifications -->
          <div
            v-if="model.specifications && Object.keys(model.specifications).length > 0"
            class="flex flex-wrap gap-6 sm:gap-8 lg:gap-12 mb-8 sm:mb-10 border-t border-slate-200 pt-6 sm:pt-8 justify-center lg:justify-start"
          >
            <div
              class="flex flex-col text-left"
              v-for="([key, val], idx) in Object.entries(model.specifications).slice(0, 3)"
              :key="idx"
            >
              <span class="font-sans text-[10px] uppercase text-slate-400 mb-1.5 tracking-wider">
                {{ key }}
              </span>
              <span class="font-sans font-semibold text-xs sm:text-sm text-slate-800">
                {{ val }}
              </span>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 lg:gap-8 justify-center lg:justify-start">
            <span
              v-if="model.price"
              class="font-sans text-xl sm:text-2xl font-bold text-slate-900"
            >
              {{ formatPrice(model.price, model.currency) }}
            </span>
            <button
              class="px-6 sm:px-8 py-3 sm:py-4 bg-slate-900 text-white border border-slate-900 rounded-sm font-sans uppercase tracking-widest text-xs font-bold hover:bg-[var(--theme-color)] hover:border-[var(--theme-color)] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
              @click="openDetail(model)"
            >
              {{ $t('showroom.public.viewDetails') }}
            </button>
          </div>
        </div>

        <!-- Image Side -->
        <div class="flex-1 w-full relative group reveal-scale">
          <div
            class="w-full h-[400px] sm:h-[500px] lg:h-[600px] xl:h-[700px] bg-white overflow-hidden shadow-2xl relative transition-all duration-700 hover:shadow-3xl"
            :class="Number(index) % 2 !== 0 ? 'rounded-b-[100px] sm:rounded-b-[150px] lg:rounded-b-[200px]' : 'rounded-t-[100px] sm:rounded-t-[150px] lg:rounded-t-[200px]'"
          >
            <!-- Thumbnail Image -->
            <img
              v-if="model.images && model.images.find((i: any) => i.is_thumbnail)"
              :src="`/storage/${model.images.find((i: any) => i.is_thumbnail).file_path}`"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
              alt=""
            />
            <!-- First Image -->
            <img
              v-else-if="model.images && model.images.length > 0"
              :src="`/storage/${model.images[0].file_path}`"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
              alt=""
            />
            <!-- 3D Model Fallback -->
            <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                auto-rotate
                disable-zoom
                interaction-prompt="none"
                shadow-intensity="1"
                camera-orbit="45deg 55deg 2.5m"
                class="w-full h-full"
              />
            </ClientOnly>

            <!-- Featured Badge -->
            <div
              v-if="model.visibility === 'featured'"
              class="absolute top-4 sm:top-6 left-4 sm:left-6 px-3 py-1.5 bg-amber-500 text-amber-950 text-[10px] font-bold uppercase tracking-wide rounded-full shadow-lg"
            >
              {{ $t('showroom.public.models.featured') }}
            </div>
          </div>
        </div>
      </section>

      <!-- Footer CTA -->
      <section class="text-center py-16 sm:py-20 lg:py-24 xl:py-32 bg-slate-900 text-white rounded-2xl sm:rounded-3xl lg:rounded-[32px] mt-12 sm:mt-16 lg:mt-24 px-4 sm:px-6 lg:px-8 reveal-up">
        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-normal mb-6 sm:mb-8 lg:mb-10 leading-tight">
          {{ $t('showroom.public.interestedInCollection') }}
        </h2>
        <button
          class="px-8 sm:px-10 lg:px-12 py-4 sm:py-5 bg-white text-slate-900 rounded-full font-sans font-bold text-xs sm:text-sm uppercase tracking-widest hover:scale-105 transition-transform shadow-xl hover:shadow-2xl"
          @click="showContactModal = true"
        >
          {{ $t('showroom.public.getInTouch') }}
        </button>
      </section>
    </main>

    <!-- Detail Modal -->
    <Teleport to="body">
      <Transition name="modal">
        <div
          v-if="selectedModel"
          class="fixed inset-0 bg-white/95 backdrop-blur-sm z-50 flex items-center justify-center p-4 sm:p-6 lg:p-10"
          @click.self="closeDetail"
        >
          <div class="w-full max-w-6xl max-h-[90vh] bg-white shadow-2xl relative flex flex-col lg:flex-row overflow-hidden border border-slate-200 rounded-lg">
            <!-- Close Button -->
            <button
              class="absolute top-4 sm:top-6 right-4 sm:right-6 z-20 w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center text-2xl sm:text-3xl font-light text-slate-400 hover:text-slate-900 transition-colors bg-white/80 backdrop-blur-sm rounded-full shadow-lg"
              @click="closeDetail"
            >
              ✕
            </button>

            <!-- Media Section -->
            <div class="flex-1 bg-[#fdfbf7] relative h-[40vh] lg:h-auto">
              <div v-if="mediaList.length > 0" class="relative w-full h-full">
                <!-- Navigation Arrows -->
                <template v-if="mediaList.length > 1">
                  <button
                    class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white text-slate-900 flex items-center justify-center cursor-pointer z-10 shadow-lg hover:scale-110 transition-transform"
                    @click="prevSlide"
                  >
                    ‹
                  </button>
                  <button
                    class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white text-slate-900 flex items-center justify-center cursor-pointer z-10 shadow-lg hover:scale-110 transition-transform"
                    @click="nextSlide"
                  >
                    ›
                  </button>
                </template>

                <!-- Slides Container -->
                <div class="flex w-full h-full transition-transform duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
                  <div
                    v-for="(item, idx) in mediaList"
                    :key="idx"
                    class="w-full h-full flex-shrink-0 flex items-center justify-center"
                  >
                    <img
                      v-if="item.type === 'image'"
                      :src="item.url"
                      class="w-full h-full object-cover"
                    />
                    <ClientOnly v-else-if="item.type === '3d'">
                      <model-viewer
                        :src="`/storage/${selectedModel.file_path}`"
                        ar
                        ar-modes="webxr scene-viewer quick-look"
                        camera-controls
                        auto-rotate
                        :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                        class="w-full h-full"
                      >
                        <button
                          slot="ar-button"
                          class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 px-6 sm:px-8 py-3 sm:py-3.5 bg-white text-slate-900 border-none rounded-full font-sans font-bold text-xs uppercase tracking-wider shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl"
                        >
                          <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                          {{ $t('showroom.public.viewAR') }}
                        </button>
                      </model-viewer>
                    </ClientOnly>
                  </div>
                </div>

                <!-- Dots Indicator -->
                <div
                  v-if="mediaList.length > 1"
                  class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 flex gap-2 sm:gap-3 z-10"
                >
                  <span
                    v-for="(item, idx) in mediaList"
                    :key="idx"
                    class="w-2 h-2 rounded-full cursor-pointer transition-all border border-slate-400"
                    :class="currentSlide === idx ? 'bg-slate-900 border-slate-900 scale-125' : 'bg-transparent hover:bg-slate-300'"
                    @click="currentSlide = idx"
                  />
                </div>
              </div>

              <!-- Fallback 3D Model -->
              <ClientOnly v-else>
                <model-viewer
                  :src="`/storage/${selectedModel.file_path}`"
                  ar
                  ar-modes="webxr scene-viewer quick-look"
                  camera-controls
                  auto-rotate
                  :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                  class="w-full h-full"
                >
                  <button
                    slot="ar-button"
                    class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 px-6 sm:px-8 py-3 sm:py-3.5 bg-white text-slate-900 border-none rounded-full font-sans font-bold text-xs uppercase tracking-wider shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl"
                  >
                    <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                    {{ $t('showroom.public.viewAR') }}
                  </button>
                </model-viewer>
              </ClientOnly>
            </div>

            <!-- Info Section -->
            <div class="w-full lg:w-[450px] p-6 sm:p-8 lg:p-12 xl:p-16 flex flex-col justify-center bg-white overflow-y-auto">
              <!-- Header -->
              <div class="mb-6 sm:mb-8">
                <div
                  v-if="selectedModel.visibility === 'featured'"
                  class="inline-block px-2.5 py-1 bg-amber-500/20 text-amber-600 text-[10px] font-bold uppercase tracking-wide rounded-full mb-3"
                >
                  {{ $t('showroom.public.models.featured') }}
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-normal mb-4 sm:mb-6 text-slate-900 leading-tight">
                  {{ selectedModel.name }}
                </h2>
                <p class="font-sans text-sm sm:text-base leading-relaxed text-slate-600 mb-6">
                  {{ selectedModel.description }}
                </p>
                <div
                  v-if="selectedModel.long_description"
                  class="font-sans text-sm leading-relaxed text-slate-500 whitespace-pre-wrap mb-6"
                >
                  {{ selectedModel.long_description }}
                </div>
              </div>

              <!-- Tags -->
              <div
                v-if="selectedModel.category || selectedModel.status"
                class="flex flex-wrap gap-2 mb-6"
              >
                <span
                  v-if="selectedModel.category"
                  class="px-3 py-1 bg-slate-100 text-slate-700 text-xs rounded-lg font-sans"
                >
                  {{ selectedModel.category }}
                </span>
                <span
                  v-if="selectedModel.status"
                  class="px-3 py-1 bg-slate-100 text-slate-700 text-xs rounded-lg font-sans"
                >
                  {{ statusLabels[selectedModel.status] || selectedModel.status }}
                </span>
              </div>

              <!-- Specifications -->
              <div
                v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0"
                class="mb-6 sm:mb-8"
              >
                <h3 class="font-sans text-xs uppercase tracking-wider text-slate-400 mb-3">
                  {{ $t('dashboard.models.edit.specifications') }}
                </h3>
                <div class="bg-[#fdfbf7] rounded-lg overflow-hidden">
                  <div
                    v-for="([key, value], idx) in Object.entries(selectedModel.specifications)"
                    :key="idx"
                    class="flex justify-between py-3 px-4 border-b border-slate-200/50 last:border-0"
                  >
                    <span class="text-slate-500 text-sm font-sans">{{ key }}</span>
                    <span class="text-slate-900 text-sm font-sans font-semibold">{{ value }}</span>
                  </div>
                </div>
              </div>

              <!-- Price -->
              <div
                v-if="selectedModel.price"
                class="text-2xl font-bold text-slate-900 font-sans mb-8 sm:mb-10"
              >
                {{ formatPrice(selectedModel.price, selectedModel.currency) }}
              </div>

              <!-- CTA -->
              <div class="mt-auto border-t border-slate-200 pt-6 sm:pt-8">
                <button
                  @click="openContactFromDetail"
                  class="w-full py-3 sm:py-4 border border-slate-900 text-slate-900 font-sans font-bold text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-colors rounded-sm shadow-lg hover:shadow-xl"
                >
                  {{ $t('showroom.public.requestInformation') }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- Contact Modal -->
    <Teleport to="body">
      <Transition name="fade">
        <div
          v-if="showContactModal"
          class="fixed inset-0 bg-slate-900/90 backdrop-blur-sm z-[100] flex items-center justify-center p-4 sm:p-6"
          @click.self="closeContactModal"
        >
          <div class="bg-white p-6 sm:p-10 lg:p-16 max-w-lg w-full text-center relative shadow-2xl rounded-lg">
            <!-- Close Button -->
            <button
              class="absolute top-4 sm:top-5 right-4 sm:right-5 text-xl sm:text-2xl text-slate-400 hover:text-slate-900 transition-colors w-8 h-8 flex items-center justify-center"
              @click="closeContactModal"
            >
              ✕
            </button>

            <!-- Header -->
            <h3 class="text-2xl sm:text-3xl font-normal mb-2 text-slate-900">
              {{ $t('showroom.public.contact.title') }}
            </h3>
            <p class="text-slate-500 font-sans text-sm sm:text-base mb-6 sm:mb-8">
              {{ $t('showroom.public.contact.subtitle') }}
            </p>

            <!-- Contact Form -->
            <div class="flex flex-col gap-4 text-left">
              <div>
                <input
                  v-model="contactForm.name"
                  :placeholder="$t('showroom.public.contact.name')"
                  class="w-full p-3 sm:p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] font-sans placeholder:text-slate-300 transition-colors text-sm sm:text-base"
                />
              </div>
              <div>
                <input
                  v-model="contactForm.email"
                  type="email"
                  :placeholder="$t('showroom.public.contact.email')"
                  class="w-full p-3 sm:p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] font-sans placeholder:text-slate-300 transition-colors text-sm sm:text-base"
                />
              </div>
              <div>
                <textarea
                  v-model="contactForm.message"
                  rows="4"
                  :placeholder="$t('showroom.public.contact.message')"
                  class="w-full p-3 sm:p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] font-sans placeholder:text-slate-300 resize-none transition-colors text-sm sm:text-base"
                />
              </div>
              <button
                @click="submitContact"
                :disabled="submitting"
                class="mt-4 sm:mt-6 w-full py-3 sm:py-4 bg-slate-900 text-white font-sans font-bold text-xs uppercase tracking-widest hover:bg-[var(--theme-color)] transition-colors disabled:opacity-50 disabled:cursor-not-allowed rounded-sm shadow-lg hover:shadow-xl"
              >
                {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- Footer -->
    <footer class="text-center py-8 text-slate-500 text-sm font-sans border-t border-slate-200 bg-white">
      <p>{{ $t('showroom.public.footer.poweredBy') }} <strong class="text-slate-700">ARVISO</strong></p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from '~/composables/useToast'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const { t } = useI18n()
const toast = useToast()

// Refs
const selectedModel = ref<any>(null)
const showContactModal = ref(false)
const submitting = ref(false)
const currentSlide = ref(0)

const contactForm = ref({
  name: '',
  email: '',
  message: ''
})

// Computed
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => {
  if (!props.showroom?.models) return []
  return props.showroom.models
})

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

const statusLabels: Record<string, string> = {
  available: t('dashboard.models.status.available'),
  out_of_stock: t('dashboard.models.status.outOfStock'),
  coming_soon: t('dashboard.models.status.comingSoon'),
  discontinued: t('dashboard.models.status.discontinued')
}

// Methods
const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  currentSlide.value = 0

  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {
    // Silent fail - tracking is not critical
  }
}

const closeDetail = () => {
  selectedModel.value = null
}

const openContactFromDetail = () => {
  showContactModal.value = true
  selectedModel.value = null
}

const closeContactModal = () => {
  showContactModal.value = false
}

const nextSlide = () => {
  currentSlide.value = currentSlide.value < mediaList.value.length - 1 ? currentSlide.value + 1 : 0
}

const prevSlide = () => {
  currentSlide.value = currentSlide.value > 0 ? currentSlide.value - 1 : mediaList.value.length - 1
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
    showContactModal.value = false
    contactForm.value = { name: '', email: '', message: '' }
  } catch (e) {
    toast.error(t('showroom.public.contact.error'))
  } finally {
    submitting.value = false
  }
}

// Lifecycle
onMounted(() => {
  // Initialize CSS animations observer
  if (import.meta.client) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed')
          }
        })
      },
      { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
    )

    // Observe all reveal elements
    document.querySelectorAll('.reveal-up, .reveal-fade, .reveal-scale').forEach((el) => {
      observer.observe(el)
    })
  }
})
</script>

<style scoped>
/* CSS Animations (replacing AOS) */
.reveal-up,
.reveal-fade,
.reveal-scale {
  opacity: 0;
  transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.reveal-up {
  transform: translateY(30px);
}

.reveal-fade {
  transform: translateX(0);
}

.reveal-scale {
  transform: scale(0.95);
}

.reveal-up.revealed,
.reveal-fade.revealed,
.reveal-scale.revealed {
  opacity: 1;
  transform: translateY(0) translateX(0) scale(1);
}

.animation-delay-100 {
  transition-delay: 100ms;
}

.animation-delay-200 {
  transition-delay: 200ms;
}

.animation-delay-300 {
  transition-delay: 300ms;
}

/* Scroll bounce animation */
@keyframes scroll-bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(10px);
  }
}

.animate-scroll-bounce {
  animation: scroll-bounce 2s ease-in-out infinite;
}

/* Modal transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-active > div,
.modal-leave-active > div {
  transition: transform 0.3s ease, opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from > div {
  transform: scale(0.95);
  opacity: 0;
}

.modal-leave-to > div {
  transform: scale(0.95);
  opacity: 0;
}

/* Fade transition for contact modal */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-active > div,
.fade-leave-active > div {
  transition: transform 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-from > div {
  transform: scale(0.9);
}

.fade-leave-to > div {
  transform: scale(0.9);
}

/* Enhanced shadow for hover effects */
.shadow-3xl {
  box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
}

/* Smooth font rendering */
* {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
</style>
