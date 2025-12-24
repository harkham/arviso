<template>
  <div class="min-h-screen bg-slate-900 text-white font-sans" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="absolute top-0 left-0 right-0 z-50 px-10 py-5 flex justify-between items-center bg-slate-900/80 backdrop-blur-md border-b border-white/5">
      <div class="flex items-center gap-4">
        <div class="text-white">
           <img 
            v-if="showroom.company.logo" 
            :src="`/storage/${showroom.company.logo}`" 
            class="h-10 w-auto rounded-lg" 
            alt="Logo"
          />
          <span v-else class="font-bold text-xl tracking-tight">{{ showroom.company.name }}</span>
        </div>
      </div>
      <div class="header-actions">
         <!-- Links or contact could go here -->
      </div>
    </header>

    <!-- Hero Section -->
    <section v-if="featuredModel" class="h-[85vh] min-h-[600px] flex flex-col md:flex-row items-center justify-center relative overflow-hidden bg-[radial-gradient(circle_at_70%_50%,rgba(var(--theme-rgb),0.15),#0f172a_70%)] pt-20">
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
      <div class="relative z-[2] max-w-2xl px-5 md:pl-[10%] w-full pointer-events-none mt-auto mb-10 md:mt-0 md:mb-0 md:absolute md:left-0 md:top-1/2 md:-translate-y-1/2">
        <div class="pointer-events-auto">
          <span class="inline-block px-4 py-1.5 bg-[var(--theme-color)] text-white text-sm font-bold uppercase rounded-full shadow-[0_4px_20px_rgba(var(--theme-rgb),0.4)] mb-6">Featured</span>
          <h1 class="text-5xl md:text-7xl font-black mb-5 leading-[0.95] tracking-tighter text-transparent bg-clip-text bg-gradient-to-br from-white to-slate-400 drop-shadow-sm">{{ featuredModel.name }}</h1>
          <p class="text-xl text-slate-300 mb-8 leading-relaxed max-w-[90%] drop-shadow-md">{{ featuredModel.description }}</p>
          <div class="text-3xl font-bold text-white mb-8" v-if="featuredModel.price">{{ formatPrice(featuredModel.price, featuredModel.currency) }}</div>
          <button class="px-10 py-4 bg-white text-black rounded-full font-bold text-base shadow-[0_10px_40px_-10px_rgba(255,255,255,0.5)] transition-all hover:-translate-y-0.5 hover:scale-105 hover:shadow-[0_20px_50px_-10px_rgba(255,255,255,0.6)]" @click="openDetail(featuredModel)">
            🔍 {{ $t('showroom.public.details') || 'Voir les détails' }}
          </button>
        </div>
      </div>
    </section>

    <!-- Models Main -->
    <main class="max-w-[1600px] mx-auto px-5 md:px-10 py-20">
      <h2 class="text-center mb-16 text-3xl font-extralight uppercase tracking-[8px] text-slate-500 relative after:content-[''] after:block after:w-[60px] after:h-[2px] after:bg-[var(--theme-color)] after:mx-auto after:mt-5">{{ $t('dashboard.tabs.products') }}</h2>
      
      <!-- Collection Filter Tabs -->
      <div v-if="showroom.collections && showroom.collections.length > 0" class="flex flex-wrap gap-3 justify-center mb-16 px-5">
        <button 
          class="px-7 py-3 rounded-full border border-white/10 bg-transparent text-slate-400 text-sm font-medium transition-all hover:border-white/30 hover:text-white" 
          :class="{ '!bg-[var(--theme-color)] !border-[var(--theme-color)] !text-white': selectedCollection === null }" 
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button 
          v-for="col in showroom.collections" 
          :key="col.id"
          class="px-7 py-3 rounded-full border border-white/10 bg-transparent text-slate-400 text-sm font-medium transition-all hover:border-white/30 hover:text-white"
          :class="{ '!bg-[var(--theme-color)] !border-[var(--theme-color)] !text-white': selectedCollection === col.id }"
          :style="{ '--tab-color': col.color }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </div>

      <div v-if="filteredModels.length === 0" class="text-center text-slate-400">
        <p>{{ $t('showroom.public.models.empty') }}</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="group bg-transparent rounded-3xl overflow-hidden cursor-pointer transition-all duration-400 hover:-translate-y-2.5"
          @click="openDetail(model)"
        >
          <div class="h-[320px] bg-slate-800 rounded-3xl mb-5 overflow-hidden border border-white/5 transition-all duration-400 group-hover:bg-slate-700 group-hover:border-white/10 group-hover:shadow-2xl relative">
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
                camera-orbit="45deg 55deg 2.5m"
                disable-zoom
                loading="lazy"
                class="w-full h-full"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="px-2">
            <h3 class="text-lg font-semibold mb-2 group-hover:text-[var(--theme-color)] transition-colors">{{ model.name }}</h3>
             <div class="flex items-center gap-2">
              <span v-if="model.price" class="text-slate-400 font-medium">{{ formatPrice(model.price, model.currency) }}</span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal (Same as Grid) -->
    <div v-if="selectedModel" class="fixed inset-0 bg-slate-900/95 backdrop-blur-xl z-[100] flex items-center justify-center p-5 md:p-10 animate-fade-in" @click.self="closeDetail">
      <div class="bg-slate-800 rounded-[32px] w-full max-w-[1200px] h-[85vh] grid grid-cols-1 md:grid-cols-[1.2fr_0.8fr] overflow-hidden shadow-2xl border border-white/10 relative">
        <button class="absolute top-7 right-7 w-12 h-12 rounded-full border border-white/10 bg-black/30 text-white text-2xl cursor-pointer z-20 transition-all flex items-center justify-center backdrop-blur-md hover:bg-white hover:text-black hover:rotate-90" @click="closeDetail">✕</button>
        
        <div class="bg-[radial-gradient(circle_at_center,#334155_0%,#0f172a_100%)] relative h-[40vh] md:h-full">
          <div v-if="hasMedia" class="relative w-full h-full">
            <button v-if="mediaList.length > 1" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center cursor-pointer hover:bg-white/20 z-10" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center cursor-pointer hover:bg-white/20 z-10" @click="nextSlide">›</button>
            
            <div class="flex w-full h-full transition-transform duration-300 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="min-w-full h-full flex items-center justify-center">
                <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain" />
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
                    <button slot="ar-button" class="absolute bottom-10 left-1/2 -translate-x-1/2 px-8 py-4 bg-white text-slate-800 border-none rounded-full text-base font-bold cursor-pointer shadow-xl transition-all flex items-center gap-2.5 hover:-translate-x-1/2 hover:scale-110" @click="trackAR">
                      <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                      {{ $t('showroom.public.viewAR') }}
                    </button>
                  </model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-10" v-if="mediaList.length > 1">
              <span v-for="(item, idx) in mediaList" :key="idx" class="w-2 h-2 rounded-full cursor-pointer transition-all" :class="currentSlide === idx ? 'bg-white w-4' : 'bg-white/40 hover:bg-white/60'" @click="currentSlide = idx"></span>
            </div>
          </div>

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
              <button slot="ar-button" class="absolute bottom-10 left-1/2 -translate-x-1/2 px-8 py-4 bg-white text-slate-800 border-none rounded-full text-base font-bold cursor-pointer shadow-xl transition-all flex items-center gap-2.5 hover:-translate-x-1/2 hover:scale-110" @click="trackAR">
                <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                {{ $t('showroom.public.viewAR') }}
              </button>
            </model-viewer>
          </ClientOnly>
        </div>
        
        <div class="p-[30px] md:p-[60px] overflow-y-auto flex flex-col bg-slate-800/50">
          <div class="mb-8">
            <h2 class="text-4xl font-extrabold mb-2.5 tracking-tight text-white">{{ selectedModel.name }}</h2>
            <div v-if="selectedModel.price" class="text-3xl font-light text-emerald-400">{{ formatPrice(selectedModel.price, selectedModel.currency) }}</div>
          </div>
          <p v-if="selectedModel.description" class="text-lg leading-relaxed text-slate-300 mb-10">{{ selectedModel.description }}</p>
          <button v-if="!showContactForm" @click="showContactForm = true" class="w-full py-4 bg-[var(--theme-color)] text-white border-none rounded-2xl font-bold text-base cursor-pointer mt-auto hover:opacity-90">
            {{ $t('showroom.public.askQuestion') }}
          </button>
          <div v-else class="bg-white/5 p-8 rounded-3xl mt-auto border border-white/5">
             <div class="flex flex-col gap-4">
                <div class="flex gap-4">
                  <input v-model="contactForm.name" :placeholder="$t('showroom.public.contact.name')" required class="w-full bg-black/20 border border-white/10 p-3.5 rounded-xl text-white outline-none focus:border-[var(--theme-color)] focus:bg-black/40" />
                   <input v-model="contactForm.email" type="email" :placeholder="$t('showroom.public.contact.email')" required class="w-full bg-black/20 border border-white/10 p-3.5 rounded-xl text-white outline-none focus:border-[var(--theme-color)] focus:bg-black/40" />
                </div>
                <button type="button" @click="showContactForm = false" class="text-slate-400 py-3 hover:text-white">Annuler</button>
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
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{
  showroom: any
  slug: string
}>()

const { t } = useI18n()

// State
const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactForm = ref(false)
const currentSlide = ref(0)
const contactForm = ref({ name: '', email: '' }) // Added for form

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

const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

// Featured Model Logic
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

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = (model: any) => { 
  selectedModel.value = model 
  currentSlide.value = 0
}
const closeDetail = () => { selectedModel.value = null }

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
</script>
