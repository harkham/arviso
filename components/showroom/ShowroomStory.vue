<template>
  <div
    ref="containerRef"
    class="h-screen overflow-y-scroll snap-y snap-mandatory scroll-smooth"
    :style="{ '--theme-color': themeColor }"
    @wheel="handleWheel"
  >
    <!-- Section 0: Hero Intro -->
    <section 
      class="snap-start h-screen w-full flex items-center justify-center relative bg-[#fdfbf7] text-slate-900"
      :class="{ 'is-active': currentSection === 0 }"
    >
      <div class="absolute inset-0 bg-gradient-to-b from-white/50 via-transparent to-[#fdfbf7]" />

      <div class="relative z-10 max-w-4xl mx-auto text-center px-6">
        <!-- Logo -->
        <div class="mb-10 animate-fade-in-up">
          <img
            v-if="showroom.company.logo"
            :src="`/storage/${showroom.company.logo}`"
            alt="Logo"
            class="h-24 lg:h-32 mx-auto drop-shadow-lg object-contain"
          />
          <div
            v-else
            class="w-24 h-24 mx-auto rounded-full bg-[var(--theme-color)] text-white flex items-center justify-center text-4xl font-bold shadow-xl"
          >
            {{ showroom.company.name?.charAt(0) || '?' }}
          </div>
        </div>

        <!-- Title -->
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-serif font-normal mb-6 tracking-tight text-slate-900 leading-[1.1] animate-fade-in-up animation-delay-100">
          {{ showroom.company.name }}
        </h1>

        <!-- Description -->
        <p class="text-lg md:text-xl text-slate-600 leading-relaxed max-w-2xl mx-auto mb-12 animate-fade-in-up animation-delay-200">
          {{ showroom.company.description }}
        </p>

        <!-- Counter -->
        <div class="text-sm uppercase tracking-[0.3em] text-slate-400 mb-8 animate-fade-in-up animation-delay-300">
          {{ filteredModels.length }} {{ $t('showroom.story.pieces') }}
        </div>
      </div>

      <!-- Scroll Down Arrow -->
      <button 
        @click="scrollToSection(1)"
        class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-3 text-slate-400 hover:text-slate-900 transition-colors cursor-pointer bg-transparent border-none"
      >
        <span class="text-xs uppercase tracking-[0.2em]">{{ $t('showroom.story.scrollToDiscover') }}</span>
        <div class="w-12 h-12 rounded-full border-2 border-current flex items-center justify-center animate-bounce-slow">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
        </div>
      </button>

      <!-- Collection Selector (Floating) -->
      <div v-if="showroom.collections?.length > 0" class="absolute top-6 left-1/2 -translate-x-1/2 z-50 flex gap-2 p-1.5 bg-white/80 backdrop-blur-md rounded-full shadow-lg border border-slate-200/50 overflow-x-auto max-w-[90vw] no-scrollbar">
        <button
          class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all whitespace-nowrap"
          :class="selectedCollection === null
            ? 'bg-slate-900 text-white shadow-md'
            : 'text-slate-500 hover:bg-slate-100 hover:text-slate-900'"
          @click="selectCollection(null)"
        >
          {{ $t('common.all') }}
        </button>
        <button
          v-for="col in showroom.collections"
          :key="col.id"
          class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all whitespace-nowrap"
          :class="selectedCollection === col.id
            ? 'bg-[var(--theme-color)] text-white shadow-md'
            : 'text-slate-500 hover:bg-slate-100 hover:text-slate-900'"
          @click="selectCollection(col.id)"
        >
          {{ col.name }}
        </button>
      </div>
    </section>

    <!-- Product Sections -->
    <section 
      v-for="(model, index) in filteredModels"
      :key="model.id"
      :ref="el => sectionRefs[Number(index) + 1] = el as HTMLElement"
      class="snap-start h-screen w-full relative overflow-hidden"
      :class="[
        Number(index) % 2 === 0 ? 'bg-[#fdfbf7]' : 'bg-slate-900 text-white',
        { 'is-active': currentSection === Number(index) + 1 }
      ]"
    >
      <div class="h-full w-full flex flex-col lg:grid lg:grid-cols-2">
        <!-- Image Side -->
        <div
          class="relative flex-1 lg:flex-none lg:h-full overflow-hidden"
          :class="Number(index) % 2 !== 0 ? 'lg:order-2' : ''"
        >
          <!-- 3D Model with Lazy Loading - only render when near current section -->
          <ClientOnly v-if="shouldLoadModel(Number(index) + 1)">
            <model-viewer
              :src="`/storage/${model.file_path}`"
              auto-rotate
              rotation-per-second="10deg"
              camera-controls
              disable-zoom
              disable-pan
              interaction-prompt="none"
              shadow-intensity="1"
              camera-orbit="30deg 75deg 105%"
              min-camera-orbit="auto auto 100%"
              max-camera-orbit="auto auto 200%"
              field-of-view="30deg"
              class="w-full h-full absolute inset-0 top-12 lg:top-0"
              :style="{ backgroundColor: Number(index) % 2 === 0 ? '#fdfbf7' : '#0f172a' }"
              loading="lazy"
            />
          </ClientOnly>
          <!-- Placeholder when model not yet loaded (lazy loading) -->
          <div 
            v-else 
            class="w-full h-full flex items-center justify-center"
            :style="{ backgroundColor: Number(index) % 2 === 0 ? '#fdfbf7' : '#0f172a' }"
          >
            <div class="text-center opacity-50">
              <div class="w-16 h-16 border-4 border-slate-300 border-t-transparent rounded-full animate-spin mb-4 mx-auto"></div>
              <p class="text-sm" :class="Number(index) % 2 === 0 ? 'text-slate-400' : 'text-slate-500'">Chargement...</p>
            </div>
          </div>

          <!-- Chapter Number Overlay -->
          <div class="absolute top-6 left-6 lg:top-10 lg:left-10 z-10">
            <span 
              class="text-6xl lg:text-[100px] font-serif font-bold leading-none"
              :class="Number(index) % 2 === 0 ? 'text-slate-900/10' : 'text-white/10'"
            >
              {{ String(Number(index) + 1).padStart(2, '0') }}
            </span>
          </div>

          <!-- Featured Badge -->
          <div
            v-if="model.visibility === 'featured'"
            class="absolute top-6 right-6 px-4 py-2 bg-amber-500 text-amber-950 text-xs font-bold uppercase tracking-wide rounded-full shadow-lg z-10"
          >
            {{ $t('showroom.public.models.featured') }}
          </div>
        </div>

        <!-- Content Side -->
        <div
          class="shrink-0 flex items-start lg:items-center justify-center p-6 pt-4 lg:p-16 xl:p-24 pb-44 lg:pb-16"
          :class="Number(index) % 2 !== 0 ? 'lg:order-1' : ''"
        >
          <div class="max-w-lg w-full">
            <!-- Chapter Label -->
            <span 
              class="text-[10px] lg:text-xs tracking-[0.3em] uppercase font-bold block mb-2 lg:mb-4"
              :class="Number(index) % 2 === 0 ? 'text-[var(--theme-color)]' : 'text-[var(--theme-color)]'"
            >
              {{ $t('showroom.story.chapter') }} {{ String(Number(index) + 1).padStart(2, '0') }}
            </span>

            <!-- Model Name -->
            <h2 
              class="text-2xl lg:text-4xl font-serif font-normal mb-3 lg:mb-6 leading-[1.1]"
              :class="Number(index) % 2 === 0 ? 'text-slate-900' : 'text-white'"
            >
              {{ model.name }}
            </h2>

            <!-- Description -->
            <p 
              class="text-sm lg:text-lg leading-relaxed mb-4 lg:mb-8 line-clamp-3 lg:line-clamp-none"
              :class="Number(index) % 2 === 0 ? 'text-slate-600' : 'text-slate-300'"
            >
              {{ model.description }}
            </p>

            <!-- Price & CTA -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-8">
              <span
                v-if="model.price"
                class="text-xl lg:text-2xl font-bold"
                :class="Number(index) % 2 === 0 ? 'text-slate-900' : 'text-white'"
              >
                {{ formatPrice(model.price, model.currency) }}
              </span>
              <button
                class="px-6 py-3 lg:px-8 lg:py-4 border-2 font-bold text-[10px] lg:text-xs uppercase tracking-widest transition-all duration-300 hover:scale-105"
                :class="Number(index) % 2 === 0 
                  ? 'border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white' 
                  : 'border-white text-white hover:bg-white hover:text-slate-900'"
                @click="openDetail(model)"
              >
                {{ $t('showroom.story.viewDetails') }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation Arrows -->
      <div class="absolute bottom-24 lg:bottom-8 left-1/2 -translate-x-1/2 flex items-center gap-6 z-20">
        <!-- Previous -->
        <button 
          v-if="Number(index) > 0 || currentSection > 0"
          @click="scrollToSection(Number(index))"
          class="w-12 h-12 rounded-full border-2 flex items-center justify-center transition-all hover:scale-110"
          :class="Number(index) % 2 === 0 ? 'border-slate-300 text-slate-400 hover:border-slate-900 hover:text-slate-900' : 'border-white/30 text-white/50 hover:border-white hover:text-white'"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
          </svg>
        </button>

        <!-- Progress Indicator -->
        <div class="flex items-center gap-2">
          <span 
            class="text-sm font-bold"
            :class="Number(index) % 2 === 0 ? 'text-slate-900' : 'text-white'"
          >
            {{ String(Number(index) + 1).padStart(2, '0') }}
          </span>
          <div 
            class="w-16 h-0.5 rounded-full overflow-hidden"
            :class="Number(index) % 2 === 0 ? 'bg-slate-200' : 'bg-white/20'"
          >
            <div 
              class="h-full bg-[var(--theme-color)] transition-all duration-500"
              :style="{ width: `${((Number(index) + 1) / filteredModels.length) * 100}%` }"
            />
          </div>
          <span 
            class="text-sm"
            :class="Number(index) % 2 === 0 ? 'text-slate-400' : 'text-white/50'"
          >
            {{ String(filteredModels.length).padStart(2, '0') }}
          </span>
        </div>

        <!-- Next -->
        <button 
          v-if="Number(index) < filteredModels.length - 1"
          @click="scrollToSection(Number(index) + 2)"
          class="w-12 h-12 rounded-full border-2 flex items-center justify-center transition-all hover:scale-110"
          :class="Number(index) % 2 === 0 ? 'border-slate-300 text-slate-400 hover:border-slate-900 hover:text-slate-900' : 'border-white/30 text-white/50 hover:border-white hover:text-white'"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
        </button>
      </div>

      <!-- Side Navigation Dots -->
      <div class="hidden lg:flex fixed right-8 top-1/2 -translate-y-1/2 flex-col gap-3 z-50">
        <button
          v-for="(_, dotIndex) in [...Array(filteredModels.length + 2)]"
          :key="dotIndex"
          @click="scrollToSection(dotIndex)"
          class="w-3 h-3 rounded-full transition-all duration-300"
          :class="[
            currentSection === dotIndex 
              ? 'bg-[var(--theme-color)] scale-125' 
              : 'bg-slate-400/30 hover:bg-slate-400/60'
          ]"
          :title="dotIndex === 0 ? 'Intro' : dotIndex <= filteredModels.length ? `${$t('showroom.story.chapter')} ${dotIndex}` : 'Contact'"
        />
      </div>
    </section>

    <!-- Final CTA Section -->
    <section 
      :ref="el => sectionRefs[filteredModels.length + 1] = el as HTMLElement"
      class="snap-start h-screen w-full flex items-center justify-center bg-slate-900 text-white relative"
      :class="{ 'is-active': currentSection === filteredModels.length + 1 }"
    >
      <div class="text-center px-6 max-w-2xl mx-auto">
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-normal mb-8 leading-tight">
          {{ $t('showroom.story.interestedInCollection') }}
        </h2>
        <p class="text-lg text-slate-300 mb-12">
          {{ $t('showroom.story.contactSubtitle') }}
        </p>
        <button
          v-if="showroom.company.showroom_contact_enabled !== false"
          @click="showContactModal = true"
          class="px-12 py-5 bg-white text-slate-900 font-bold text-sm uppercase tracking-widest hover:bg-[var(--theme-color)] hover:text-white transition-all duration-300 shadow-xl hover:scale-105"
        >
          {{ $t('showroom.story.getInTouch') }}
        </button>
      </div>

      <!-- Back to Top -->
      <button 
        @click="scrollToSection(0)"
        class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-3 text-white/50 hover:text-white transition-colors"
      >
        <div class="w-12 h-12 rounded-full border-2 border-current flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
          </svg>
        </div>
        <span class="text-xs uppercase tracking-[0.2em]">{{ $t('showroom.story.backToTop') }}</span>
      </button>

      <!-- Floating Studio Button -->
      <button
        v-if="showroom.company.showroom_studio_enabled !== false && !showStudio"
        @click="showStudio = true"
        class="fixed bottom-6 left-6 lg:left-auto lg:right-6 w-14 h-14 bg-[var(--theme-color)] text-white rounded-full shadow-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 z-50"
        :title="$t('showroom.public.studioMode')"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
      </button>

      <!-- Footer -->
      <div class="absolute bottom-6 left-0 right-0 text-center text-slate-500 text-sm">
        {{ $t('showroom.public.footer.poweredBy') }} <strong class="text-slate-400">ARVISO</strong>
      </div>
    </section>

    <!-- Studio Mode Overlay -->
    <Teleport to="body">
      <Transition name="fade">
        <ShowroomStudio
          v-if="showStudio"
          :showroom="showroom"
          @close="showStudio = false"
        />
      </Transition>
    </Teleport>

    <!-- Detail Modal -->
    <Teleport to="body">
      <Transition name="fade">
        <div
          v-if="selectedModel"
          class="fixed inset-0 bg-[#fdfbf7] z-[100] overflow-hidden flex flex-col"
        >
          <!-- Header with close button -->
          <div class="shrink-0 flex items-center justify-between p-4 lg:p-6">
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[var(--theme-color)]">
              {{ selectedModel.category || 'Collection' }}
            </span>
            <button
              class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-900/10 text-slate-900 hover:bg-slate-900 hover:text-white transition-all text-xl"
              @click="closeDetail"
            >
              ✕
            </button>
          </div>

          <!-- Scrollable content -->
          <div class="flex-1 overflow-y-auto">
            <!-- Media Carousel -->
            <div class="relative w-full aspect-square bg-[#fdfbf7]">
              <!-- Current slide -->
              <div class="w-full h-full">
                <!-- 3D Model -->
                <div v-if="currentMediaIndex === 0" class="w-full h-full">
                  <ClientOnly>
                    <model-viewer
                      :src="`/storage/${selectedModel.file_path}`"
                      ar
                      camera-controls
                      auto-rotate
                      rotation-per-second="10deg"
                      shadow-intensity="1"
                      camera-orbit="30deg 75deg 105%"
                      min-camera-orbit="auto auto 100%"
                      max-camera-orbit="auto auto 200%"
                      field-of-view="30deg"
                      class="w-full h-full"
                      style="background-color: #fdfbf7;"
                    >
                      <button slot="ar-button" @click="trackAR(selectedModel.id)" class="absolute bottom-20 left-1/2 -translate-x-1/2 px-5 py-2.5 bg-slate-900 text-white rounded-full font-bold text-[10px] uppercase tracking-wider flex items-center gap-2 shadow-xl hover:scale-105 transition-transform">
                        <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                        {{ $t('showroom.public.viewAR') }}
                      </button>
                    </model-viewer>
                  </ClientOnly>
                </div>
                <!-- Images -->
                <div v-else class="w-full h-full flex items-center justify-center p-4">
                  <img
                    :src="`/storage/${selectedModel.images[currentMediaIndex - 1]?.file_path}`"
                    class="max-w-full max-h-full object-contain"
                  />
                </div>
              </div>

              <!-- Navigation arrows -->
              <button
                v-if="totalMediaCount > 1"
                @click="prevMedia"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-lg flex items-center justify-center text-slate-700 hover:bg-white transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button
                v-if="totalMediaCount > 1"
                @click="nextMedia"
                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-lg flex items-center justify-center text-slate-700 hover:bg-white transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>

              <!-- Dots indicator -->
              <div v-if="totalMediaCount > 1" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2">
                <button
                  v-for="i in totalMediaCount"
                  :key="i"
                  @click="currentMediaIndex = i - 1"
                  class="w-2 h-2 rounded-full transition-all"
                  :class="currentMediaIndex === i - 1 ? 'bg-slate-900 w-4' : 'bg-slate-400'"
                />
              </div>

              <!-- 3D indicator -->
              <div
                v-if="currentMediaIndex === 0"
                class="absolute top-4 left-4 px-3 py-1.5 bg-slate-900/80 text-white text-[10px] font-bold uppercase tracking-wider rounded-full flex items-center gap-1.5"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                3D
              </div>
            </div>

            <!-- Product info -->
            <div class="p-6 lg:p-8 bg-white">
              <!-- Name & Price -->
              <h2 class="text-2xl lg:text-3xl font-serif font-normal mb-2 leading-tight text-slate-900">
                {{ selectedModel.name }}
              </h2>
              <div v-if="selectedModel.price" class="text-xl font-bold mb-4 text-[var(--theme-color)]">
                {{ formatPrice(selectedModel.price, selectedModel.currency) }}
              </div>

              <!-- Description -->
              <div class="text-slate-600 text-sm leading-relaxed mb-6">
                <p>{{ selectedModel.description }}</p>
                <p v-if="selectedModel.long_description" class="mt-3 whitespace-pre-wrap text-slate-500">{{ selectedModel.long_description }}</p>
              </div>

              <!-- Specifications -->
              <div
                v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0"
                class="mb-6 p-4 rounded-xl bg-slate-50"
              >
                <h3 class="text-[10px] uppercase tracking-widest text-slate-400 mb-3 font-bold">{{ $t('showroom.public.specifications') }}</h3>
                <div class="grid grid-cols-2 gap-3">
                  <div v-for="([key, val], idx) in Object.entries(selectedModel.specifications)" :key="idx">
                    <div class="text-[10px] uppercase tracking-wider text-slate-400 mb-0.5">{{ key }}</div>
                    <div class="text-sm font-medium text-slate-900">{{ val }}</div>
                  </div>
                </div>
              </div>

              <!-- CTA -->
              <button
                v-if="showroom.company.showroom_contact_enabled !== false"
                @click="openContactFromDetail"
                class="w-full py-4 bg-slate-900 text-white font-bold text-xs uppercase tracking-[0.2em] hover:bg-[var(--theme-color)] transition-colors"
              >
                {{ $t('showroom.story.requestInfo') }}
              </button>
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
          class="fixed inset-0 bg-slate-900/90 backdrop-blur-sm z-[110] flex items-center justify-center p-4"
          @click.self="closeContactModal"
        >
          <div class="bg-white p-8 lg:p-12 max-w-lg w-full text-center relative shadow-2xl rounded-lg">
            <button
              class="absolute top-4 right-4 text-2xl text-slate-400 hover:text-slate-900"
              @click="closeContactModal"
            >
              ✕
            </button>

            <h3 class="text-3xl font-serif font-normal mb-2 text-slate-900">
              {{ $t('showroom.public.contact.title') }}
            </h3>
            <p class="text-slate-500 text-base mb-8">
              {{ $t('showroom.story.contactSubtitle') }}
            </p>

            <div class="flex flex-col gap-4 text-left">
              <input
                v-model="contactForm.name"
                :placeholder="$t('showroom.public.contact.name')"
                class="w-full p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] transition-colors"
              />
              <input
                v-model="contactForm.email"
                type="email"
                :placeholder="$t('showroom.public.contact.email')"
                class="w-full p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] transition-colors"
              />
              <textarea
                v-model="contactForm.message"
                rows="4"
                :placeholder="$t('showroom.public.contact.message')"
                class="w-full p-4 border-b-2 border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] resize-none transition-colors"
              />
              <button
                @click="submitContact"
                :disabled="submitting"
                class="mt-4 w-full py-4 bg-slate-900 text-white font-bold text-xs uppercase tracking-widest hover:bg-[var(--theme-color)] transition-colors disabled:opacity-50"
              >
                {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from '~/composables/useToast'
import { useTracking } from '~/composables/useTracking'
import IconAR from '~/components/icons/IconAR.vue'
import { register } from 'swiper/element/bundle'

register()

const props = defineProps<{
  showroom: any
  slug: string
}>()

const { t } = useI18n()
const toast = useToast()

// Refs
const containerRef = ref<HTMLElement | null>(null)
const sectionRefs = ref<Record<number, HTMLElement | null>>({})
const currentSection = ref(0)
const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactModal = ref(false)
const showStudio = ref(false)
const submitting = ref(false)
const isScrolling = ref(false)
const currentMediaIndex = ref(0)

const contactForm = ref({
  name: '',
  email: '',
  message: ''
})

// Computed
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => {
  if (!props.showroom?.models) return []
  let models = props.showroom.models
  if (selectedCollection.value !== null) {
    models = models.filter((m: any) => m.collection_id === selectedCollection.value)
  }
  return models
})

const totalMediaCount = computed(() => {
  if (!selectedModel.value) return 1
  return 1 + (selectedModel.value.images?.length || 0)
})

// Methods

// Lazy loading: only load 3D models when within 1 section of current view
const shouldLoadModel = (sectionIndex: number): boolean => {
  return Math.abs(currentSection.value - sectionIndex) <= 1
}

const selectCollection = (colId: number | null) => {
  selectedCollection.value = colId
  currentSection.value = 1 // Scroll to first product
  scrollToSection(1)
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const scrollToSection = (index: number) => {
  if (isScrolling.value) return
  isScrolling.value = true
  
  const container = containerRef.value
  if (!container) return
  
  const sectionHeight = window.innerHeight
  container.scrollTo({
    top: index * sectionHeight,
    behavior: 'smooth'
  })
  
  currentSection.value = index
  
  setTimeout(() => {
    isScrolling.value = false
  }, 800)
}

const handleWheel = (e: WheelEvent) => {
  // Prevent default only when modal is not open
  if (selectedModel.value || showContactModal.value) return
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  try {
    const { trackView } = useTracking()
    trackView(model.id)
  } catch (e) {
    // Silent fail
  }
}

const trackAR = (modelId: number) => {
  try {
    const { trackEvent } = useTracking()
    trackEvent('ar_activation', modelId)
  } catch (e) {}
}

const closeDetail = () => {
  selectedModel.value = null
  currentMediaIndex.value = 0
}

const prevMedia = () => {
  if (currentMediaIndex.value > 0) {
    currentMediaIndex.value--
  } else {
    currentMediaIndex.value = totalMediaCount.value - 1
  }
}

const nextMedia = () => {
  if (currentMediaIndex.value < totalMediaCount.value - 1) {
    currentMediaIndex.value++
  } else {
    currentMediaIndex.value = 0
  }
}

const openContactFromDetail = () => {
  showContactModal.value = true
  selectedModel.value = null
}

const closeContactModal = () => {
  showContactModal.value = false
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

// Track current section on scroll
const handleScroll = () => {
  if (!containerRef.value) return
  const scrollTop = containerRef.value.scrollTop
  const sectionHeight = window.innerHeight
  const newSection = Math.round(scrollTop / sectionHeight)
  if (newSection !== currentSection.value) {
    currentSection.value = newSection
  }
}

onMounted(() => {
  if (containerRef.value) {
    containerRef.value.addEventListener('scroll', handleScroll)
  }
})

onUnmounted(() => {
  if (containerRef.value) {
    containerRef.value.removeEventListener('scroll', handleScroll)
  }
})
</script>

<style scoped>
/* Hide scrollbar but keep functionality */
.overflow-y-scroll {
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.overflow-y-scroll::-webkit-scrollbar {
  display: none;
}

/* Animations */
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.8s ease-out forwards;
}

.animation-delay-100 {
  animation-delay: 100ms;
}

.animation-delay-200 {
  animation-delay: 200ms;
}

.animation-delay-300 {
  animation-delay: 300ms;
}

@keyframes bounce-slow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(8px);
  }
}

.animate-bounce-slow {
  animation: bounce-slow 2s ease-in-out infinite;
}

/* Modal transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-active > div,
.modal-leave-active > div {
  transition: transform 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from > div {
  transform: scale(0.95);
}

.modal-leave-to > div {
  transform: scale(0.95);
}

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
