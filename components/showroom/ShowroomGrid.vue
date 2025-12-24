<template>
  <div class="min-h-screen" :style="{ '--theme-color': themeColor }">
    <!-- Header with optional banner -->
    <header 
      class="relative z-10 px-5 pt-16 pb-10 bg-gradient-to-b from-slate-900 to-slate-900/90 border-b border-white/5 text-center overflow-hidden"
      :class="{ 'min-h-[200px]': showroom.company.banner && showroom.company.plan !== 'free' }"
    >
      <!-- Banner Background (Premium only) -->
      <div 
        v-if="showroom.company.banner && showroom.company.plan !== 'free'" 
        class="absolute inset-0 bg-cover bg-center opacity-15 grayscale-[30%] mix-blend-luminosity pointer-events-none -z-10"
        :style="{ backgroundImage: `url(/storage/${showroom.company.banner})` }"
      ></div>
      
      <!-- Gradient Overlay -->
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(99,102,241,0.15),transparent_40%)] pointer-events-none -z-10"></div>
      
      <div class="max-w-4xl mx-auto flex flex-col items-center gap-5" v-if="showroom.company.plan !== 'free'">
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="w-[100px] h-[100px] object-contain rounded-3xl bg-white p-2.5 shadow-2xl" 
          alt="Logo"
        />
        <div v-else class="w-[100px] h-[100px] flex items-center justify-center text-[40px] font-bold bg-[var(--theme-color)] text-white rounded-3xl shadow-2xl">
          {{ showroom.company.name?.charAt(0) || '?' }}
        </div>
        <div class="text-center">
          <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white mb-2">{{ showroom.company.name }}</h1>
          <p v-if="showroom.company.description" class="text-slate-400 text-base max-w-2xl mx-auto">{{ showroom.company.description }}</p>
        </div>
      </div>
      
      <!-- Free Plan Fallback Header -->
      <div class="max-w-4xl mx-auto flex flex-col items-center gap-5" v-else>
        <div class="w-[100px] h-[100px] flex items-center justify-center text-[40px] font-bold bg-[var(--theme-color)] text-white rounded-3xl shadow-2xl">
          A
        </div>
        <div class="text-center">
          <h1 class="text-3xl font-bold tracking-tight text-white mb-2">{{ $t('showroom.public.defaultTitle') }}</h1>
          <p class="text-slate-400 max-w-2xl mx-auto">{{ $t('showroom.public.defaultSubtitle') }}</p>
        </div>
      </div>
    </header>

    <!-- Models Main -->
    <main class="max-w-[1400px] mx-auto px-5 py-10 pb-20">
      <!-- Collection Filter Tabs -->
      <div v-if="showroom.collections && showroom.collections.length > 0" class="flex flex-wrap gap-3 justify-center mb-10 sticky top-5 z-40 py-2.5">
        <button 
          class="px-6 py-2.5 rounded-full border border-white/10 bg-slate-800/80 backdrop-blur-xl text-slate-400 text-sm font-medium transition-all shadow-lg hover:bg-white/10 hover:text-white hover:border-white/20" 
          :class="{ '!bg-[var(--theme-color)] !border-transparent !text-white !shadow-[0_0_15px_var(--theme-color)]': selectedCollection === null }" 
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button 
          v-for="col in showroom.collections" 
          :key="col.id"
          class="px-6 py-2.5 rounded-full border border-white/10 bg-slate-800/80 backdrop-blur-xl text-slate-400 text-sm font-medium transition-all shadow-lg hover:bg-white/10 hover:text-white hover:border-white/20"
          :class="{ '!bg-[var(--tab-color)] !border-transparent !text-white !shadow-[0_0_15px_var(--tab-color)]': selectedCollection === col.id }"
          :style="{ '--tab-color': col.color }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </div>

      <div v-if="filteredModels.length === 0" class="text-center py-20">
        <p class="text-slate-400 text-lg">{{ $t('showroom.public.models.empty') }}</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="group bg-slate-800 rounded-3xl overflow-hidden transition-all duration-300 cursor-pointer border border-white/5 flex flex-col hover:-translate-y-2 hover:shadow-2xl hover:z-10 hover:border-white/10"
          :class="{ 'border-[var(--theme-color)]': model.visibility === 'featured' }"
          @click="openDetail(model)"
        >
          <div class="h-[280px] bg-[radial-gradient(circle_at_center,#334155_0%,#1e293b_100%)] relative">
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
               class="w-full h-full object-contain p-5"
               alt="" 
            />

            <ClientOnly v-if="!model.images || model.images.length === 0">
              <model-viewer 
                :src="`/storage/${model.file_path}`"
                camera-orbit="45deg 55deg 2.5m"
                auto-rotate
                auto-rotate-delay="0"
                rotation-per-second="10deg"
                interaction-prompt="none"
                disable-zoom
                loading="lazy"
                class="w-full h-full pointer-events-none"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="p-6 flex-grow flex flex-col">
            <span v-if="model.visibility === 'featured'" class="inline-block text-xs font-bold text-amber-500 mb-2">⭐ {{ $t('showroom.public.models.featured') }}</span>
            <h3 class="text-lg font-semibold text-slate-50 mb-2.5">{{ model.name }}</h3>
            <p v-if="model.description" class="text-slate-400 text-sm line-clamp-2 mb-3">{{ model.description }}</p>
            <div class="mt-auto flex gap-2 items-center">
              <span v-if="model.price" class="px-3.5 py-1.5 bg-emerald-500/10 text-emerald-400 text-sm font-semibold rounded-lg">{{ formatPrice(model.price, model.currency) }}</span>
              <span v-if="model.category" class="px-3 py-1.5 bg-white/5 text-slate-400 text-xs rounded-lg">{{ model.category }}</span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal -->
    <div v-if="selectedModel" class="fixed inset-0 bg-slate-900/95 backdrop-blur-xl z-[100] flex items-center justify-center p-5 animate-fade-in" @click.self="closeDetail">
      <div class="bg-slate-800 rounded-3xl w-[95%] max-w-[900px] max-h-[75vh] md:max-h-[85vh] grid grid-cols-1 md:grid-cols-2 overflow-hidden shadow-2xl border border-white/10 relative">
        <button class="absolute top-5 right-5 w-11 h-11 flex items-center justify-center rounded-full bg-black/50 text-white text-xl border-none cursor-pointer z-20 hover:bg-white/10 hover:rotate-90 transition-all" @click="closeDetail">✕</button>
        
        <div class="bg-[radial-gradient(circle_at_center,#475569_0%,#1e293b_100%)] relative h-[400px] md:h-full">
          <div v-if="hasMedia" class="relative w-full h-full">
            <!-- Navigation -->
            <button v-if="mediaList.length > 1" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center cursor-pointer hover:bg-white/20 z-10" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center cursor-pointer hover:bg-white/20 z-10" @click="nextSlide">›</button>
            
            <!-- Slides -->
            <div class="flex w-full h-full transition-transform duration-300 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="min-w-full h-full flex items-center justify-center">
                <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain" />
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
                    <button slot="ar-button" class="absolute bottom-6 left-1/2 -translate-x-1/2 px-7 py-3.5 bg-white text-slate-800 rounded-xl font-bold text-sm shadow-xl flex items-center gap-2.5 z-10 hover:-translate-x-1/2 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                      <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                      {{ $t('showroom.public.viewAR') }}
                    </button>
                  </model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <!-- Dots -->
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-10" v-if="mediaList.length > 1">
              <span 
                v-for="(item, idx) in mediaList" 
                :key="idx" 
                class="w-2 h-2 rounded-full cursor-pointer transition-all" 
                :class="currentSlide === idx ? 'bg-white w-4' : 'bg-white/40 hover:bg-white/60'"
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
              <button slot="ar-button" class="absolute bottom-6 left-1/2 -translate-x-1/2 px-7 py-3.5 bg-white text-slate-800 rounded-xl font-bold text-sm shadow-xl flex items-center gap-2.5 z-10 hover:-translate-x-1/2 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                <IconAR class="w-5 h-5 text-[var(--theme-color)]" />
                {{ $t('showroom.public.viewAR') }}
              </button>
            </model-viewer>
          </ClientOnly>
        </div>
        
        <div class="p-10 overflow-y-auto flex flex-col gap-5 bg-slate-800">
          <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
              <span v-if="selectedModel.visibility === 'featured'" class="inline-block text-xs font-bold text-amber-500 mb-2">⭐ {{ $t('showroom.public.models.featured') }}</span>
              <h2 class="text-3xl font-bold text-white mb-2">{{ selectedModel.name }}</h2>
            </div>
            <div v-if="selectedModel.price" class="text-2xl md:text-3xl font-light text-emerald-400">
              {{ formatPrice(selectedModel.price, selectedModel.currency) }}
            </div>
          </div>
          
          <div class="flex gap-3 text-sm">
            <span v-if="selectedModel.category" class="px-3.5 py-1.5 bg-white/5 text-slate-400 rounded-lg">{{ selectedModel.category }}</span>
            <span v-if="selectedModel.status" class="px-3.5 py-1.5 bg-white/5 text-slate-400 rounded-lg">{{ statusLabels[selectedModel.status] || selectedModel.status }}</span>
          </div>
          
          <p v-if="selectedModel.description" class="text-slate-300 text-lg leading-relaxed">{{ selectedModel.description }}</p>
          
          <div v-if="selectedModel.long_description" class="text-slate-400 leading-relaxed whitespace-pre-wrap">
            {{ selectedModel.long_description }}
          </div>
          
          <!-- Specifications Table -->
          <div v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0" class="mt-2">
            <h3 class="text-lg font-semibold text-white mb-3">{{ $t('dashboard.models.edit.specifications') }}</h3>
            <table class="w-full">
              <tr v-for="(value, key) in selectedModel.specifications" :key="key" class="border-b border-white/5 last:border-0">
                <td class="py-3 text-slate-400">{{ key }}</td>
                <td class="py-3 text-slate-50 font-medium text-right">{{ value }}</td>
              </tr>
            </table>
          </div>
          
          <!-- Question Form Toggle -->
          <div class="mt-auto pt-5">
            <button v-if="!showContactForm" @click="showContactForm = true" class="w-full py-4 bg-[var(--theme-color)] text-white rounded-2xl font-bold shadow-lg hover:opacity-90 transition-opacity">
              {{ $t('showroom.public.askQuestion') }}
            </button>
            
            <!-- Question Form -->
            <div v-else class="bg-black/20 p-6 rounded-2xl border border-white/5">
              <h3 class="text-lg font-semibold text-white mb-4">{{ $t('showroom.public.contact.title') }}</h3>
              <div class="flex flex-col gap-4">
                <div class="flex gap-4">
                  <input v-model="contactForm.name" :placeholder="$t('showroom.public.contact.name')" required class="flex-1 bg-white/5 border border-white/5 text-white p-3.5 rounded-xl outline-none focus:bg-white/10 focus:border-[var(--theme-color)] transition-all" />
                  <input v-model="contactForm.email" type="email" :placeholder="$t('showroom.public.contact.email')" required class="flex-1 bg-white/5 border border-white/5 text-white p-3.5 rounded-xl outline-none focus:bg-white/10 focus:border-[var(--theme-color)] transition-all" />
                </div>
                <textarea v-model="contactForm.message" rows="3" :placeholder="$t('showroom.public.contact.message')" required class="w-full bg-white/5 border border-white/5 text-white p-3.5 rounded-xl outline-none focus:bg-white/10 focus:border-[var(--theme-color)] transition-all resize-y"></textarea>
                <div class="flex gap-3">
                  <button type="button" @click="showContactForm = false" class="flex-1 py-3 text-slate-400 hover:text-white transition-colors">{{ $t('showroom.public.contact.cancel') }}</button>
                  <button @click="submitContact" :disabled="submitting" class="flex-1 py-3 bg-[var(--theme-color)] text-white rounded-xl font-bold shadow-lg hover:opacity-90 transition-opacity disabled:opacity-70 disabled:cursor-not-allowed">
                    {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-10 text-slate-500 text-sm">
      <p>{{ $t('showroom.public.footer.poweredBy') }} <strong class="text-slate-300">ARVISO</strong></p>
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

// State
const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactForm = ref(false)
const submitting = ref(false)
const currentSlide = ref(0)

const hasMedia = computed(() => {
  return selectedModel.value && (selectedModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!selectedModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []
  
  if (selectedModel.value.images && selectedModel.value.images.length > 0) {
    selectedModel.value.images.forEach((img: any) => {
       // Use relative path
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

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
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
  
  // Track view
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {
    // Silent fail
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
