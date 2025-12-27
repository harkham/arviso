<template>
  <div class="flex flex-col min-h-screen bg-[#111] text-white font-sans overflow-hidden" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="p-8 flex justify-between items-center z-10 relative">
      <div v-if="showroom.company.logo">
        <img :src="`/storage/${showroom.company.logo}`" alt="Logo" class="h-12 w-auto object-contain" />
      </div>
      <h1 v-else class="text-2xl font-bold tracking-tight">{{ showroom.company.name }}</h1>
      
      <div class="header-nav">
        <button v-if="!showContactForm && showroom.company.showroom_contact_enabled !== false" @click="showContactForm = true" class="px-6 py-2.5 bg-white/10 border border-white/20 rounded-full text-white font-medium hover:bg-white hover:text-black transition-all duration-300 backdrop-blur-sm">
          👋 {{ $t('showroom.public.contact.title') || 'Contact' }}
        </button>
      </div>
    </header>

    <!-- Swiper Container -->
    <div class="flex-1 w-full flex items-center justify-center relative z-0" v-if="filteredModels.length > 0">
      <swiper-container
        ref="swiperRef"
        :slides-per-view="1"
        :space-between="30"
        :centered-slides="true"
        :pagination="{ clickable: true }"
        :navigation="true"
        :effect="'coverflow'"
        :coverflow-effect="{
          rotate: 50,
          stretch: 0,
          depth: 100,
          modifier: 1,
          slideShadows: true,
        }"
        class="w-full h-[80vh]"
      >
        <swiper-slide v-for="model in filteredModels" :key="model.id" class="flex justify-center items-center">
          <div class="bg-white/5 backdrop-blur-2xl rounded-[32px] border border-white/10 w-[90%] max-w-[1100px] h-[70vh] grid grid-cols-1 md:grid-cols-[1.5fr_1fr] overflow-hidden shadow-2xl relative">
            <div class="bg-[radial-gradient(circle_at_center,#333_0%,#000_100%)] relative">
              <ClientOnly>
                <model-viewer
                  :src="`/storage/${model.file_path}`"
                  camera-controls
                  auto-rotate
                  shadow-intensity="1"
                  camera-orbit="45deg 55deg 2.5m"
                  class="w-full h-full"
                ></model-viewer>
              </ClientOnly>
            </div>
            
            <div class="p-10 md:p-14 flex flex-col justify-center relative bg-gradient-to-b from-transparent to-black/20">
              <span v-if="model.category" class="bg-[var(--theme-color)] text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide self-start mb-6 shadow-lg shadow-[var(--theme-color)]/30">{{ model.category }}</span>
              <h2 class="text-4xl md:text-5xl font-bold mb-5 leading-none">{{ model.name }}</h2>
              <p class="text-slate-400 text-lg leading-relaxed mb-8 line-clamp-3">{{ model.description }}</p>
              
              <div class="mt-auto flex gap-5 items-center">
                <span v-if="model.price" class="text-2xl font-bold text-white">{{ formatPrice(model.price, model.currency) }}</span>
                <button class="px-8 py-3.5 bg-white text-black border-none font-bold rounded-full text-sm hover:scale-105 transition-transform shadow-[0_10px_30px_rgba(255,255,255,0.2)] ml-auto" @click="openDetail(model)">
                  🔍 {{ $t('showroom.public.details') || 'Détails' }}
                </button>
              </div>
            </div>
          </div>
        </swiper-slide>
      </swiper-container>
    </div>

    <!-- Empty State -->
    <div v-else class="flex-1 flex items-center justify-center text-slate-500">
      <p>{{ $t('showroom.public.models.empty') }}</p>
    </div>

    <!-- Modal (Reused from other themes logic) -->
    <div v-if="selectedModel" class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-5 md:p-10 animate-fade-in" @click.self="closeDetail">
      <div class="bg-[#1a1a1a] p-0 rounded-[30px] w-full max-w-[1200px] h-[85vh] grid grid-cols-1 md:grid-cols-[1.5fr_1fr] relative overflow-hidden shadow-2xl border border-white/10">
        <button class="absolute top-6 right-6 w-12 h-12 bg-white/10 rounded-full text-white text-2xl border border-white/10 flex items-center justify-center cursor-pointer hover:bg-white hover:text-black transition-all z-20" @click="closeDetail">✕</button>
        
        <!-- Media Column -->
        <div class="bg-black relative h-[40vh] md:h-full">
           <div v-if="hasMedia" class="relative w-full h-full">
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
                      :data-model-id="selectedModel.id"
                    >
                      <button slot="ar-button" @click="trackAR(selectedModel.id)" class="absolute bottom-10 left-1/2 -translate-x-1/2 px-8 py-3.5 bg-white text-slate-900 border-none rounded-full font-bold text-sm shadow-xl flex items-center gap-2.5 z-10 transition-all hover:scale-105 hover:shadow-2xl">
                        <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                        {{ $t('showroom.public.viewAR') }}
                      </button>
                    </model-viewer>
                 </ClientOnly>
               </div>
             </div>
             
             <button v-if="mediaList.length > 1" class="absolute left-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white text-white hover:text-black flex items-center justify-center transition-all z-10" @click="prevSlide">‹</button>
             <button v-if="mediaList.length > 1" class="absolute right-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white text-white hover:text-black flex items-center justify-center transition-all z-10" @click="nextSlide">›</button>
             
             <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-2 z-10" v-if="mediaList.length > 1">
               <span v-for="(item, idx) in mediaList" :key="idx" class="w-2 h-2 rounded-full cursor-pointer transition-all" :class="currentSlide === idx ? 'bg-[var(--theme-color)] w-6' : 'bg-white/30 hover:bg-white/60'" @click="currentSlide = idx"></span>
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
               :data-model-id="selectedModel.id"
             >
               <button slot="ar-button" @click="trackAR(selectedModel.id)" class="absolute bottom-10 left-1/2 -translate-x-1/2 px-8 py-3.5 bg-white text-slate-900 border-none rounded-full font-bold text-sm shadow-xl flex items-center gap-2.5 z-10 transition-all hover:scale-105 hover:shadow-2xl">
                 <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                 {{ $t('showroom.public.viewAR') }}
               </button>
             </model-viewer>
           </ClientOnly>
        </div>
        
        <!-- Info Column -->
        <div class="p-8 md:p-12 overflow-y-auto bg-[#1a1a1a]">
          <h2 class="text-4xl font-bold mb-4 leading-tight">{{ selectedModel.name }}</h2>
          <div class="flex gap-3 mb-8">
            <span v-if="selectedModel.category" class="bg-white/10 px-3 py-1 rounded-lg text-xs font-semibold uppercase text-slate-300">{{ selectedModel.category }}</span>
            <span v-if="selectedModel.price" class="text-emerald-400 font-bold ml-auto text-xl">{{ formatPrice(selectedModel.price, selectedModel.currency) }}</span>
          </div>
          
          <div class="prose prose-invert prose-lg max-w-none text-slate-300">
             <p>{{ selectedModel.long_description || selectedModel.description }}</p>
          </div>
          
          <div class="mt-10 pt-10 border-t border-white/10">
             <button @click="closeDetail" class="w-full py-4 bg-white/10 hover:bg-white hover:text-black rounded-2xl font-bold transition-all">Retour au catalogue</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Quick Contact Form Overlay -->
    <div v-if="showContactForm" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[60] flex items-center justify-center p-5" @click.self="showContactForm = false">
      <div class="bg-[#222] p-8 rounded-3xl w-full max-w-[500px] border border-white/10 shadow-2xl relative">
        <button class="absolute top-5 right-5 text-white/50 hover:text-white" @click="showContactForm = false">✕</button>
        <h3 class="text-2xl font-bold mb-6">Nous contacter</h3>
        <input v-model="contactForm.email" placeholder="Email" class="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-[var(--theme-color)] mb-4 transition-colors" />
        <textarea v-model="contactForm.message" placeholder="Votre message..." rows="4" class="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-[var(--theme-color)] mb-6 transition-colors font-sans resize-none"></textarea>
        <button @click="submitContact" class="w-full py-4 bg-[var(--theme-color)] rounded-xl font-bold text-white hover:opacity-90 transition-opacity">Envoyer</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import IconAR from '~/components/icons/IconAR.vue'
import { useTracking } from '~/composables/useTracking'

onMounted(async () => {
  const { register } = await import('swiper/element/bundle')
  register()
})

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const selectedModel = ref<any>(null)
const showContactForm = ref(false)
const contactForm = ref({ email: '', message: '' })
const currentSlide = ref(0)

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

const filteredModels = computed(() => props.showroom?.models || [])

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = (model: any) => { 
  selectedModel.value = model
  currentSlide.value = 0
  
  try {
    const { trackView } = useTracking()
    trackView(model.id)
  } catch (e) {}
}
const closeDetail = () => { selectedModel.value = null }

const trackAR = (modelId: number) => {
  try {
    const { trackEvent } = useTracking()
    trackEvent('ar_activation', modelId)
  } catch (e) {}
}

const submitContact = async () => { /* Logic same as others */ showContactForm.value = false }


</script>
