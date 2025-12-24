<template>
  <div class="flex flex-col md:flex-row h-screen bg-slate-50 text-slate-700 font-sans overflow-hidden relative" :style="{ '--theme-color': themeColor }">
    <!-- Sidebar Header -->
    <aside class="w-full md:w-[280px] bg-white border-b md:border-b-0 md:border-r border-slate-200 flex flex-col p-6 z-20 shadow-sm md:shadow-none flex-shrink-0">
      <div class="mb-8 md:mb-10 text-center md:text-left">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="max-w-[120px] max-h-[60px] object-contain mb-4 mx-auto md:mx-0" />
        <h1 v-else class="text-xl font-bold text-slate-900 mb-2">{{ showroom.company.name }}</h1>
        <p class="text-sm text-slate-500 leading-relaxed">{{ showroom.company.description }}</p>
      </div>

      <nav class="flex-1 overflow-y-auto hidden md:block">
        <h3 class="text-xs uppercase font-bold text-slate-400 mb-4 tracking-wider">{{ $t('dashboard.tabs.categories') || 'Technologies' }}</h3>
        <ul class="space-y-1">
          <li 
            class="px-3 py-2.5 rounded-lg cursor-pointer text-sm font-medium transition-colors"
            :class="!selectedCategory ? 'bg-blue-50 text-[var(--theme-color)] font-bold' : 'text-slate-600 hover:bg-slate-50'"
            @click="selectedCategory = null"
          >
            All Categories
          </li>
          <li 
            v-for="cat in categories" 
            :key="cat"
            class="px-3 py-2.5 rounded-lg cursor-pointer text-sm font-medium transition-colors"
            :class="selectedCategory === cat ? 'bg-blue-50 text-[var(--theme-color)] font-bold' : 'text-slate-600 hover:bg-slate-50'"
            @click="selectedCategory = cat"
          >
            {{ cat }}
          </li>
        </ul>
      </nav>

      <div class="mt-auto pt-6 border-t border-slate-100 hidden md:flex flex-col gap-3">
        <button class="w-full py-2.5 px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors flex items-center justify-center gap-2">
          📄 {{ $t('showroom.public.downloadCatalog') || 'Download Catalog' }}
        </button>
        <button v-if="!showContactForm" @click="showContactForm = true" class="w-full py-2.5 px-4 rounded-lg border border-[var(--theme-color)] bg-[var(--theme-color)] text-white text-sm font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2 shadow-sm">
          ✉️ {{ $t('showroom.public.contact.title') || 'Contact Sales' }}
        </button>
      </div>
    </aside>

    <!-- Main Content: Dense List -->
    <main class="flex-1 flex flex-col bg-slate-50 overflow-hidden relative">
      <div class="p-5 md:px-10 md:py-5 bg-white border-b border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 shadow-sm z-10">
        <div class="relative w-full sm:w-[350px]">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
          <input 
            v-model="searchQuery" 
            :placeholder="$t('common.search') || 'Search reference, name...'" 
            class="w-full pl-10 pr-4 py-2 bg-slate-100 border-none rounded-full text-sm outline-none focus:ring-2 focus:ring-[var(--theme-color)]/20 transition-all text-slate-700 placeholder:text-slate-400"
          />
        </div>
        <div class="text-sm font-medium text-slate-500 bg-slate-50 px-3 py-1.5 rounded-md border border-slate-200">
          {{ filteredModels.length }} <span class="hidden sm:inline">items</span>
        </div>
      </div>

      <div class="flex-1 overflow-auto p-5 md:p-8">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
              <tr>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider w-[80px]">Preview</th>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Name / Reference</th>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider hidden sm:table-cell">Status</th>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider hidden md:table-cell">Specs</th>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Price</th>
                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider w-[50px]"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr 
                v-for="model in filteredModels" 
                :key="model.id" 
                @click="activeModel = model" 
                class="hover:bg-blue-50/50 cursor-pointer transition-colors group"
                :class="{ 'bg-blue-50/80 hover:bg-blue-50': activeModel?.id === model.id }"
              >
                <td class="p-3">
                  <div class="w-12 h-12 bg-slate-100 rounded-lg overflow-hidden border border-slate-200 relative">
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
                        disable-zoom
                        auto-rotate
                        class="w-full h-full pointer-events-none"
                      ></model-viewer>
                    </ClientOnly>
                  </div>
                </td>
                <td class="p-3">
                  <div class="flex flex-col">
                    <strong class="text-sm text-slate-900 group-hover:text-[var(--theme-color)] transition-colors">{{ model.name }}</strong>
                    <span class="text-[10px] text-slate-400 font-mono mt-0.5">REF-{{ model.id.toString().substring(0,6).toUpperCase() }}</span>
                  </div>
                </td>
                <td class="p-3 hidden sm:table-cell">
                  <span 
                    class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border"
                    :class="{
                      'bg-emerald-50 text-emerald-700 border-emerald-100': !model.status || model.status === 'available',
                      'bg-red-50 text-red-700 border-red-100': model.status === 'out_of_stock',
                      'bg-amber-50 text-amber-700 border-amber-100': model.status === 'coming_soon'
                    }"
                  >
                    {{ model.status ? model.status.replace('_', ' ') : 'Available' }}
                  </span>
                </td>
                <td class="p-3 hidden md:table-cell">
                  <div class="flex flex-col gap-1" v-if="model.specifications">
                    <span v-for="(val, key) in Object.entries(model.specifications || {}).slice(0,2)" :key="key" class="text-xs text-slate-500">
                      <span class="text-slate-400">{{ key }}:</span> {{ val }}
                    </span>
                  </div>
                  <span v-else class="text-xs text-slate-300 italic">No specs</span>
                </td>
                <td class="p-3 text-right text-sm font-semibold text-slate-700 tabular-nums">
                  {{ formatPrice(model.price, model.currency) }}
                </td>
                <td class="p-3 text-center">
                  <button class="text-slate-400 hover:text-[var(--theme-color)] transition-colors">➡️</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>

    <!-- Detailed Sidebar (Slide-over) -->
    <transition 
      enter-active-class="transform transition ease-in-out duration-300 sm:duration-500" 
      enter-from-class="translate-x-full" 
      enter-to-class="translate-x-0" 
      leave-active-class="transform transition ease-in-out duration-300 sm:duration-500" 
      leave-from-class="translate-x-0" 
      leave-to-class="translate-x-full"
    >
      <div class="fixed inset-y-0 right-0 w-full sm:w-[450px] bg-white shadow-2xl z-50 flex flex-col border-l border-slate-200" v-if="activeModel">
        <button class="absolute top-4 right-4 z-20 w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 transition-colors" @click="activeModel = null">✕</button>
        
        <div class="h-[40vh] bg-slate-50 relative flex-shrink-0 border-b border-slate-200">
          <div v-if="hasMedia" class="relative w-full h-full">
            <button v-if="mediaList.length > 1" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/80 border border-slate-200 text-slate-600 flex items-center justify-center cursor-pointer z-10 hover:bg-white" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/80 border border-slate-200 text-slate-600 flex items-center justify-center cursor-pointer z-10 hover:bg-white" @click="nextSlide">›</button>
            
            <div class="flex w-full h-full transition-transform duration-300 ease-in-out" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="w-full h-full flex-shrink-0 flex items-center justify-center">
                <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain p-8" />
                <ClientOnly v-else-if="item.type === '3d'">
                   <model-viewer 
                     :src="`/storage/${activeModel.file_path}`"
                     ar
                     ar-modes="webxr scene-viewer quick-look" 
                     camera-controls 
                     auto-rotate
                     class="w-full h-full"
                   ></model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10" v-if="mediaList.length > 1">
              <span v-for="(item, idx) in mediaList" :key="idx" class="w-1.5 h-1.5 rounded-full cursor-pointer transition-all" :class="currentSlide === idx ? 'bg-[var(--theme-color)] scale-125' : 'bg-slate-300 hover:bg-slate-400'" @click="currentSlide = idx"></span>
            </div>
          </div>

          <ClientOnly v-else>
             <model-viewer 
               :src="`/storage/${activeModel.file_path}`"
               ar
               ar-modes="webxr scene-viewer quick-look" 
               camera-controls 
               auto-rotate
               class="w-full h-full"
             ></model-viewer>
           </ClientOnly>
        </div>

        <div class="flex-1 overflow-y-auto p-8">
          <div class="flex justify-between items-start mb-6 pb-6 border-b border-slate-100">
            <div>
              <h2 class="text-2xl font-bold text-slate-900 mb-1">{{ activeModel.name }}</h2>
              <span class="text-xs font-mono text-slate-400">REF-{{ activeModel.id.toString().substring(0,8).toUpperCase() }}</span>
            </div>
            <div class="text-xl font-bold text-[var(--theme-color)] whitespace-nowrap">{{ formatPrice(activeModel.price, activeModel.currency) }}</div>
          </div>

          <div class="mb-8">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wide mb-3">Description</h3>
            <p class="text-sm text-slate-600 leading-relaxed">{{ activeModel.description }}</p>
          </div>

          <div class="mb-8" v-if="activeModel.specifications && Object.keys(activeModel.specifications).length > 0">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wide mb-3">Technical Specifications</h3>
            <table class="w-full text-sm">
              <tr v-for="(val, key) in activeModel.specifications" :key="key" class="border-b border-slate-100 last:border-0">
                <td class="py-2 text-slate-500 w-1/3">{{ key }}</td>
                <td class="py-2 text-slate-900 font-medium">{{ val }}</td>
              </tr>
            </table>
          </div>

          <div class="grid grid-cols-2 gap-3 mt-auto pt-6 border-t border-slate-100">
            <button class="py-3 px-4 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-slate-800 transition-colors flex items-center justify-center gap-2">
              📄 Spec Sheet
            </button>
            <button @click="showContactForm = true" class="py-3 px-4 border border-slate-200 text-slate-900 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors flex items-center justify-center gap-2">
              Request Quote
            </button>
          </div>
        </div>
      </div>
    </transition>
    
    <!-- Backdrop for slide-over on mobile -->
    <div v-if="activeModel" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-40 md:hidden" @click="activeModel = null"></div>
    
    <!-- Contact Modal Overlay -->
    <div v-if="showContactForm" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] flex items-center justify-center p-5" @click.self="showContactForm = false">
      <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl animate-fade-in">
        <h3 class="text-xl font-bold text-slate-900 mb-4">Contact Sales</h3>
        <p class="text-slate-500 text-sm mb-6">Interested in {{ activeModel ? activeModel.name : 'our products' }}? Leave a message.</p>
        
        <div class="space-y-4">
          <input placeholder="Your Email" class="w-full p-3 border border-slate-200 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)]" />
          <textarea rows="4" placeholder="Message..." class="w-full p-3 border border-slate-200 rounded-lg outline-none focus:border-[var(--theme-color)] focus:ring-1 focus:ring-[var(--theme-color)] font-sans resize-none"></textarea>
          <div class="flex justify-end gap-3 pt-2">
             <button @click="showContactForm = false" class="px-4 py-2 text-slate-500 hover:text-slate-800 font-medium text-sm">Cancel</button>
             <button @click="showContactForm = false" class="px-6 py-2 bg-[var(--theme-color)] text-white rounded-lg font-bold text-sm hover:opacity-90">Send Request</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const searchQuery = ref('')
const selectedCategory = ref<string | null>(null)
const activeModel = ref<any>(null)
const showContactForm = ref(false)
const currentSlide = ref(0)

const hasMedia = computed(() => {
  return activeModel.value && (activeModel.value.images?.length > 0)
})

const mediaList = computed(() => {
  if (!activeModel.value) return []
  const list: Array<{type: 'image', url: string} | {type: '3d'}> = []
  
  if (activeModel.value.images && activeModel.value.images.length > 0) {
    activeModel.value.images.forEach((img: any) => {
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

const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(allModels.value.map((m: any) => m.category).filter(Boolean))
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  return allModels.value.filter((m: any) => {
    const matchesSearch = !searchQuery.value || m.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesCat = !selectedCategory.value || m.category === selectedCategory.value
    return matchesSearch && matchesCat
  })
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}
</script>
