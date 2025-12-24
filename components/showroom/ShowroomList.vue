<template>
  <div class="flex flex-col lg:flex-row min-h-screen bg-slate-50 text-slate-800 font-sans" :style="{ '--theme-color': themeColor }">
    <!-- Sidebar Header (Desktop) or Top Header (Mobile) -->
    <header class="lg:w-[300px] lg:fixed lg:top-0 lg:left-0 lg:bottom-0 bg-white border-b lg:border-b-0 lg:border-r border-slate-200 p-6 lg:p-10 flex flex-col lg:z-10 relative z-20 shadow-sm lg:shadow-none">
      <div class="mb-8 lg:mb-12 text-center lg:text-left">
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="w-16 h-16 rounded-2xl mx-auto lg:mx-0 mb-5 object-contain border border-slate-100 p-1 shadow-sm" 
          alt="Logo"
        />
        <h1 class="text-2xl font-bold text-slate-900 mb-2">{{ showroom.company.name }}</h1>
        <p class="text-sm text-slate-500 leading-relaxed">{{ showroom.company.description }}</p>
      </div>
      
      <nav class="flex-1 overflow-y-auto no-scrollbar">
        <h3 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-4">{{ $t('dashboard.stats.collections') }}</h3>
        <div class="flex flex-row lg:flex-col gap-1 lg:gap-2 overflow-x-auto lg:overflow-visible pb-2 lg:pb-0">
          <button 
            class="whitespace-nowrap px-4 py-2.5 rounded-lg text-left text-sm font-medium transition-all hover:bg-slate-100 hover:text-slate-900" 
            :class="selectedCollection === null ? '!bg-[var(--theme-color)] text-white shadow-md shadow-[var(--theme-color)]/30' : 'text-slate-500'" 
            @click="selectedCollection = null"
          >
            {{ $t('common.all') }}
          </button>
          <button 
            v-for="col in showroom.collections" 
            :key="col.id"
            class="whitespace-nowrap px-4 py-2.5 rounded-lg text-left text-sm font-medium transition-all hover:bg-slate-100 hover:text-slate-900"
            :class="selectedCollection === col.id ? '!bg-[var(--theme-color)] text-white shadow-md shadow-[var(--theme-color)]/30' : 'text-slate-500'"
            @click="selectedCollection = col.id"
          >
            {{ col.name }}
          </button>
        </div>
      </nav>
      
      <div class="mt-auto pt-6 text-xs text-slate-400 border-t border-slate-100 hidden lg:block">
        Powered by <strong class="text-slate-600">ARVISO</strong>
      </div>
    </header>

    <!-- Main List Content -->
    <main class="flex-1 lg:ml-[300px] p-5 md:p-10 lg:p-16">
      <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Catalogue</h2>
        <div class="text-sm font-medium text-slate-500 bg-white border border-slate-200 px-4 py-2 rounded-full shadow-sm">
          {{ filteredModels.length }} <span class="hidden sm:inline">produits</span>
        </div>
      </div>

      <div class="flex flex-col gap-4">
        <div v-if="filteredModels.length === 0" class="text-center py-20 text-slate-400">
          <p>{{ $t('showroom.public.models.empty') }}</p>
        </div>

        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="group bg-white p-4 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-center gap-6 transition-all hover:border-[var(--theme-color)] hover:shadow-lg hover:-translate-y-1 cursor-pointer"
          @click="openDetail(model)"
        >
          <div class="w-full sm:w-24 h-48 sm:h-24 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0 relative">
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
            <img 
               v-else
               :src="`/storage/${model.file_path.replace('.glb', '.png')}`" 
               onerror="this.style.display='none'" 
               class="w-full h-full object-contain p-2"
               alt="" 
            />
            
            <ClientOnly v-if="!model.images || model.images.length === 0">
               <model-viewer 
                :src="`/storage/${model.file_path}`"
                disable-zoom
                interaction-prompt="none"
                auto-rotate
                class="w-full h-full pointer-events-none"
              ></model-viewer>
            </ClientOnly>
          </div>
          
          <div class="flex-1 text-center sm:text-left min-w-0">
            <h3 class="text-lg font-bold text-slate-900 mb-1 truncate">{{ model.name }}</h3>
            <p v-if="model.description" class="text-sm text-slate-500 line-clamp-2">{{ model.description }}</p>
          </div>
          
          <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-xs font-medium whitespace-nowrap" v-if="model.category">{{ model.category }}</span>
            <div class="w-2.5 h-2.5 rounded-full" 
              :class="{
                'bg-emerald-500': model.status === 'available',
                'bg-red-500': model.status === 'out_of_stock', 
                'bg-amber-500': model.status === 'coming_soon',
                'bg-slate-300': !model.status
              }"
            ></div>
          </div>
          
          <div class="text-lg font-bold text-slate-900 w-full sm:w-auto text-center sm:text-right whitespace-nowrap">
            {{ formatPrice(model.price, model.currency) }}
          </div>
          
          <div class="sm:border-l border-slate-100 sm:pl-6 w-full sm:w-auto">
            <button class="w-full sm:w-auto px-5 py-2.5 border border-slate-200 bg-white rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
              Voir
            </button>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal -->
    <div v-if="selectedModel" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-end md:items-center justify-center p-0 md:p-5 animate-fade-in" @click.self="closeDetail">
      <div class="bg-white rounded-t-[32px] md:rounded-3xl w-full md:max-w-5xl h-[90vh] md:h-[85vh] flex flex-col md:grid md:grid-cols-[1.2fr_1fr] overflow-hidden shadow-2xl relative animate-slide-up">
        <button class="absolute top-4 right-4 md:top-5 md:right-5 w-10 h-10 rounded-full bg-white/50 backdrop-blur md:bg-white border md:border-slate-100 text-slate-800 flex items-center justify-center cursor-pointer z-20 hover:bg-white hover:scale-110 transition-all shadow-sm" @click="closeDetail">✕</button>
        
        <div class="w-full h-[40vh] md:h-full bg-slate-50 relative flex-shrink-0">
          <div v-if="hasMedia" class="relative w-full h-full overflow-hidden">
            <!-- Navigation -->
            <button v-if="mediaList.length > 1" class="absolute top-1/2 -translate-y-1/2 left-5 w-10 h-10 rounded-full bg-white/80 border-none text-2xl flex items-center justify-center cursor-pointer z-10 text-slate-800 shadow-sm hover:bg-white hover:scale-110 transition-transform" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="absolute top-1/2 -translate-y-1/2 right-5 w-10 h-10 rounded-full bg-white/80 border-none text-2xl flex items-center justify-center cursor-pointer z-10 text-slate-800 shadow-sm hover:bg-white hover:scale-110 transition-transform" @click="nextSlide">›</button>
            
            <!-- Slides -->
            <div class="flex w-full h-full transition-transform duration-300 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="w-full h-full flex-shrink-0 flex items-center justify-center relative bg-slate-100">
                <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain p-5" />
                <ClientOnly v-else-if="item.type === '3d'">
                   <model-viewer 
                    :src="`/storage/${selectedModel.file_path}`"
                    camera-controls
                    auto-rotate
                    ar
                    ar-modes="scene-viewer quick-look webxr"
                    :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                    interaction-prompt="auto"
                    camera-orbit="30deg 75deg 150%"
                    shadow-intensity="0.8"
                    exposure="1"
                    class="w-full h-full"
                  >
                    <button slot="ar-button" class="absolute bottom-8 left-1/2 -translate-x-1/2 py-3 px-6 bg-white text-slate-900 border-none rounded-2xl font-bold text-sm shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl hover:scale-105 active:scale-100">
                      <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                      {{ $t('showroom.public.viewAR') }}
                    </button>
                  </model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <!-- Dots -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10" v-if="mediaList.length > 1">
              <span 
                v-for="(item, idx) in mediaList" 
                :key="idx" 
                class="w-2 h-2 rounded-full cursor-pointer transition-all shadow-sm border border-black/5" 
                :class="currentSlide === idx ? 'bg-[var(--theme-color)] scale-125' : 'bg-white hover:bg-slate-200'"
                @click="currentSlide = idx"
              ></span>
            </div>
          </div>

          <ClientOnly v-else>
            <model-viewer 
              :src="`/storage/${selectedModel.file_path}`"
              camera-controls
              auto-rotate
              ar
              ar-modes="scene-viewer quick-look webxr"
              :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
              interaction-prompt="auto"
              camera-orbit="30deg 75deg 150%"
              shadow-intensity="0.8"
              exposure="1"
              class="w-full h-full"
            >
              <button slot="ar-button" class="absolute bottom-8 left-1/2 -translate-x-1/2 py-3 px-6 bg-white text-slate-900 border-none rounded-2xl font-bold text-sm shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl hover:scale-105 active:scale-100">
                <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                {{ $t('showroom.public.viewAR') }}
              </button>
            </model-viewer>
          </ClientOnly>
        </div>
        
        <div class="flex-1 overflow-y-auto p-6 pb-10 md:p-10 bg-white flex flex-col gap-6">
          <div class="flex justify-between items-start">
            <div>
              <span v-if="selectedModel.visibility === 'featured'" class="text-[10px] uppercase font-bold text-amber-500 bg-amber-50 border border-amber-100 px-2 py-1 rounded-md mb-2 inline-block tracking-wider">⭐ {{ $t('showroom.public.models.featured') }}</span>
              <h2 class="text-2xl md:text-3xl font-bold text-slate-900 m-0 leading-tight">{{ selectedModel.name }}</h2>
            </div>
            <div v-if="selectedModel.price" class="text-2xl md:text-3xl font-bold text-slate-900 whitespace-nowrap">
              {{ formatPrice(selectedModel.price, selectedModel.currency) }}
            </div>
          </div>
          
          <div class="flex gap-2 flex-wrap">
            <span v-if="selectedModel.category" class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wide">{{ selectedModel.category }}</span>
            <span v-if="selectedModel.status" class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wide">{{ statusLabels[selectedModel.status] || selectedModel.status }}</span>
          </div>
          
          <div class="prose prose-sm prose-slate max-w-none">
            <p v-if="selectedModel.description" class="text-base text-slate-600 leading-relaxed">{{ selectedModel.description }}</p>
            <div v-if="selectedModel.long_description" class="text-sm text-slate-500 leading-relaxed mt-4 whitespace-pre-wrap">
              {{ selectedModel.long_description }}
            </div>
          </div>
          
          <!-- Specifications Table -->
          <div v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0" class="mt-4 bg-slate-50 rounded-2xl p-5 border border-slate-100">
            <h3 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-4 border-b border-slate-200 pb-2">{{ $t('dashboard.models.edit.specifications') }}</h3>
            <table class="w-full">
              <tr v-for="(value, key) in selectedModel.specifications" :key="key" class="border-b border-slate-100 last:border-0">
                <td class="py-2.5 text-slate-500 text-sm font-medium">{{ key }}</td>
                <td class="py-2.5 text-slate-900 font-semibold text-sm text-right">{{ value }}</td>
              </tr>
            </table>
          </div>
          
          <!-- Question Form Toggle -->
          <button v-if="!showContactForm" @click="showContactForm = true" class="w-full mt-auto py-4 bg-[var(--theme-color)] text-white border-none rounded-2xl font-bold text-base cursor-pointer shadow-lg shadow-[var(--theme-color)]/20 hover:opacity-90 hover:shadow-[var(--theme-color)]/30 hover:-translate-y-0.5 transition-all">
            {{ $t('showroom.public.askQuestion') }}
          </button>
          
          <!-- Question Form -->
          <div v-else class="bg-slate-50 p-6 rounded-2xl border border-slate-100 shadow-inner mt-4">
            <h3 class="text-lg font-bold text-slate-900 mb-4">{{ $t('showroom.public.contact.title') }}</h3>
            <div class="flex gap-4 mb-4 flex-col sm:flex-row">
              <input v-model="contactForm.name" :placeholder="$t('showroom.public.contact.name')" required class="flex-1 p-3.5 border border-slate-200 rounded-xl bg-white text-slate-800 outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all" />
              <input v-model="contactForm.email" type="email" :placeholder="$t('showroom.public.contact.email')" required class="flex-1 p-3.5 border border-slate-200 rounded-xl bg-white text-slate-800 outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all" />
            </div>
            <textarea v-model="contactForm.message" rows="4" :placeholder="$t('showroom.public.contact.message')" required class="w-full p-3.5 border border-slate-200 rounded-xl bg-white text-slate-800 outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] transition-all resize-y font-sans"></textarea>
            <div class="flex justify-end gap-3 mt-4">
              <button type="button" @click="showContactForm = false" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900 transition-colors">{{ $t('showroom.public.contact.cancel') }}</button>
              <button @click="submitContact" :disabled="submitting" class="px-8 py-2.5 bg-[var(--theme-color)] text-white border-none rounded-xl font-bold shadow-lg shadow-[var(--theme-color)]/20 hover:opacity-90 transition-all disabled:opacity-60 disabled:shadow-none">
                {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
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

const { t } = useI18n()
const toast = useToast()

const selectedCollection = ref<number | null>(null)
const selectedModel = ref<any>(null)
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
  let models = props.showroom.models
  if (selectedCollection.value !== null) {
    models = models.filter((m: any) => m.collection_id === selectedCollection.value)
  }
  return models
})

// Modal Logic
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

const nextSlide = () => {
  if (currentSlide.value < mediaList.value.length - 1) currentSlide.value++
  else currentSlide.value = 0
}

const prevSlide = () => {
  if (currentSlide.value > 0) currentSlide.value--
  else currentSlide.value = mediaList.value.length - 1
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const statusLabels: Record<string, string> = {
  available: '✅ ' + t('dashboard.models.status.available'),
  out_of_stock: '❌ ' + t('dashboard.models.status.outOfStock'),
  coming_soon: '🔜 ' + t('dashboard.models.status.comingSoon'),
  discontinued: '⛔ ' + t('dashboard.models.status.discontinued')
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  showContactForm.value = false
  currentSlide.value = 0
  
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {
    // Silent
  }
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
      body: {
        ...contactForm.value,
        model_id: selectedModel.value?.id
      }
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
