<template>
  <div class="bg-black text-white min-h-screen font-sans border-x border-neutral-800" :style="{ '--theme-color': themeColor }">
    <div class="max-w-xl mx-auto min-h-screen bg-black relative shadow-2xl overflow-hidden">
      <!-- Instagram-style Header -->
      <header class="sticky top-0 z-20 bg-black border-b border-neutral-800 px-4 py-3 flex justify-between items-center backdrop-blur-sm bg-opacity-90">
        <h1 class="font-[Billabong] text-2xl tracking-wide select-none cursor-pointer">{{ showroom.company.name }}</h1>
        <div class="flex items-center gap-4">
           <button class="text-2xl hover:scale-110 transition-transform" @click="showContactForm = true">
             <span class="sr-only">Messages</span>
             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
              </svg>
           </button>
        </div>
      </header>

      <!-- Bio / Profile Section -->
      <div class="p-5 grid grid-cols-[80px_1fr] gap-6 items-center">
        <div class="w-20 h-20 rounded-full p-[2px] bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-500">
          <div class="w-full h-full rounded-full border-2 border-black overflow-hidden bg-neutral-800">
            <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-2xl font-bold text-neutral-500">{{ showroom.company.name.charAt(0) }}</div>
          </div>
        </div>
        
        <div class="flex flex-col gap-3">
          <div class="flex gap-6 text-center">
            <div class="flex flex-col">
              <span class="font-bold text-lg leading-none">{{ filteredModels.length }}</span>
              <span class="text-xs text-neutral-400">Products</span>
            </div>
            <div class="flex flex-col">
              <span class="font-bold text-lg leading-none">10.5k</span>
              <span class="text-xs text-neutral-400">Followers</span>
            </div>
            <div class="flex flex-col">
              <span class="font-bold text-lg leading-none">154</span>
              <span class="text-xs text-neutral-400">Following</span>
            </div>
          </div>
        </div>
        
        <div class="col-span-2">
          <h2 class="font-bold text-sm">{{ showroom.company.name }}</h2>
          <p class="text-sm text-neutral-200 whitespace-pre-wrap leading-relaxed">{{ showroom.company.description }}</p>
          <a :href="showroom.company.website" target="_blank" class="text-blue-200 text-sm font-semibold hover:underline block mt-1" v-if="showroom.company.website">{{ showroom.company.website }}</a>
        </div>
        
        <div class="col-span-2 flex gap-2">
           <button class="flex-1 py-1.5 bg-neutral-800 rounded-lg text-sm font-semibold hover:bg-neutral-700 transition-colors" @click="showContactForm = true">Message</button>
           <button class="flex-1 py-1.5 bg-neutral-800 rounded-lg text-sm font-semibold hover:bg-neutral-700 transition-colors">Contact</button>
        </div>
      </div>

      <!-- Stories / Highlights (Categories) -->
      <div class="flex gap-4 overflow-x-auto px-4 pb-4 scrollbar-hide border-b border-neutral-800">
        <div class="flex flex-col items-center gap-1.5 cursor-pointer min-w-[64px]" @click="selectedCategory = null">
          <div class="w-16 h-16 rounded-full p-[2px]" :class="!selectedCategory ? 'bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-500' : 'bg-neutral-700'">
            <div class="w-full h-full rounded-full border-2 border-black bg-neutral-900 flex items-center justify-center">
              <span class="font-bold text-[10px]">ALL</span>
            </div>
          </div>
          <span class="text-xs truncate w-16 text-center">All</span>
        </div>
        
        <div 
          v-for="cat in categories" 
          :key="cat" 
          class="flex flex-col items-center gap-1.5 cursor-pointer min-w-[64px]"
          @click="selectedCategory = cat"
        >
          <div class="w-16 h-16 rounded-full p-[2px]" :class="selectedCategory === cat ? 'bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-500' : 'bg-neutral-800'">
            <div class="w-full h-full rounded-full border-2 border-black bg-neutral-900 flex items-center justify-center">
               <span class="font-bold text-[10px]">{{ cat.substring(0,2).toUpperCase() }}</span>
            </div>
          </div>
          <span class="text-xs truncate w-16 text-center text-neutral-300">{{ cat }}</span>
        </div>
      </div>

      <!-- Grid / Feed -->
      <div class="grid grid-cols-3 gap-0.5 mt-0.5 pb-20">
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="aspect-square bg-neutral-900 relative cursor-pointer group overflow-hidden"
          @click="openDetail(model)"
        >
          <div class="w-full h-full">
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
                interaction-prompt="none"
                class="w-full h-full pointer-events-none"
              ></model-viewer>
            </ClientOnly>
          </div>
          
          <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
            <div class="flex gap-4 text-white font-bold">
              <span class="flex items-center gap-1">❤️ 345</span>
              <span class="flex items-center gap-1">💬 12</span>
            </div>
          </div>
          
          <div class="absolute top-2 right-2" v-if="model.images && model.images.length > 1">
             <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-white drop-shadow-md">
                <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
              </svg>
          </div>
        </div>
      </div>

      <!-- Post Modal -->
      <div v-if="selectedModel" class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4" @click.self="selectedModel = null">
        <div class="bg-black w-full max-w-[90vw] md:max-w-4xl max-h-[90vh] rounded-lg overflow-hidden flex flex-col md:flex-row shadow-2xl border border-neutral-800">
           <!-- Mobile Header (only visible on small screens inside modal if we want, but standard Insta web modal has different layout. Let's stick to flex-row for Desktop, flex-col for mobile) -->
           
           <div class="w-full md:w-[60%] bg-black h-[50vh] md:h-auto border-b md:border-b-0 md:border-r border-neutral-800 relative flex items-center justify-center">
             <div v-if="hasMedia" class="relative w-full h-full">
                <div class="absolute inset-0 flex items-center justify-center">
                   <div v-for="(item, idx) in mediaList" :key="idx" class="w-full h-full absolute inset-0 transition-opacity duration-300 flex items-center justify-center" :class="{ 'opacity-100 z-10': currentSlide === idx, 'opacity-0 z-0': currentSlide !== idx }">
                      <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-contain" />
                      <ClientOnly v-else-if="item.type === '3d'">
                        <model-viewer 
                          :src="`/storage/${selectedModel.file_path}`"
                          ar
                          ar-modes="webxr scene-viewer quick-look" 
                          camera-controls 
                          auto-rotate
                          class="w-full h-full"
                        >
                          <button slot="ar-button" class="absolute bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 bg-white text-black rounded-full font-bold text-xs shadow-lg flex items-center gap-1 z-20">
                            <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                            Open AR
                          </button>
                        </model-viewer>
                      </ClientOnly>
                   </div>
                </div>
                
                <button v-if="mediaList.length > 1" class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-1 text-black z-20" @click="prevSlide">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </button>
                <button v-if="mediaList.length > 1" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-1 text-black z-20" @click="nextSlide">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
                
                <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-1.5 z-20" v-if="mediaList.length > 1">
                   <div v-for="(item, idx) in mediaList" :key="idx" class="w-1.5 h-1.5 rounded-full transition-colors" :class="currentSlide === idx ? 'bg-blue-500' : 'bg-white/40'"></div>
                </div>
             </div>
             <ClientOnly v-else>
               <model-viewer 
                 :src="`/storage/${selectedModel.file_path}`"
                 ar
                 ar-modes="webxr scene-viewer quick-look" 
                 camera-controls 
                 auto-rotate
                 class="w-full h-full"
               >
                 <button slot="ar-button" class="absolute bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 bg-white text-black rounded-full font-bold text-xs shadow-lg flex items-center gap-1 z-20">
                   <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                   Open AR
                 </button>
               </model-viewer>
             </ClientOnly>
           </div>
           
           <div class="flex-1 flex flex-col h-[40vh] md:h-96 min-h-full">
             <!-- Modal Header -->
             <div class="p-4 border-b border-neutral-800 flex items-center justify-between">
               <div class="flex items-center gap-3">
                 <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-500 p-[1.5px]">
                   <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" class="w-full h-full rounded-full object-cover border border-black" />
                   <div v-else class="w-full h-full rounded-full bg-neutral-800 border border-black"></div>
                 </div>
                 <span class="font-bold text-sm">{{ showroom.company.name }}</span>
                 <span class="text-blue-500 text-sm font-semibold cursor-pointer hover:text-white transition-colors">Follow</span>
               </div>
               <button class="text-white hover:opacity-50" @click="selectedModel = null">✕</button>
             </div>
             
             <!-- Comments Area -->
             <div class="flex-1 p-4 overflow-y-auto space-y-4">
               <div class="flex gap-3">
                  <div class="w-8 h-8 rounded-full bg-neutral-800 flex-shrink-0">
                    <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" class="w-full h-full rounded-full object-cover" />
                  </div>
                  <div class="text-sm">
                    <span class="font-bold mr-2">{{ showroom.company.name }}</span>
                    <span class="text-neutral-200">{{ selectedModel.description }}</span>
                    <div class="text-xs text-neutral-500 mt-2 flex gap-3">
                      <span>2h</span>
                      <span class="font-semibold text-neutral-400 cursor-pointer">Reply</span>
                    </div>
                  </div>
               </div>
               
               <!-- Mock comments -->
               <div class="flex gap-3">
                  <div class="w-8 h-8 rounded-full bg-neutral-700 flex-shrink-0"></div>
                  <div class="text-sm">
                    <span class="font-bold mr-2">alex_design</span>
                    <span class="text-neutral-200">Amazing details! 🔥</span>
                    <div class="text-xs text-neutral-500 mt-2 flex gap-3">
                      <span>1h</span>
                      <span class="font-semibold text-neutral-400 cursor-pointer">Reply</span>
                    </div>
                  </div>
               </div>
             </div>
             
             <!-- Action Bar -->
             <div class="p-4 border-t border-neutral-800">
               <div class="flex justify-between mb-2 text-2xl">
                 <div class="flex gap-4">
                   <button class="hover:text-neutral-400 transition-colors">❤️</button>
                   <button class="hover:text-neutral-400 transition-colors">💬</button>
                   <button class="hover:text-neutral-400 transition-colors">🚀</button>
                 </div>
                 <button class="hover:text-neutral-400 transition-colors">🔖</button>
               </div>
               <div class="font-bold text-sm mb-1">10,234 likes</div>
               <div class="text-[10px] text-neutral-500 uppercase tracking-wide">2 HOURS AGO</div>
             </div>
             
             <!-- Comment Input -->
             <div class="p-4 border-t border-neutral-800 flex items-center gap-2">
               <span class="text-2xl">😊</span>
               <input placeholder="Add a comment..." class="bg-transparent flex-1 outline-none text-sm" />
               <button class="text-blue-500 font-bold text-sm disabled:opacity-50">Post</button>
             </div>
           </div>
        </div>
      </div>
      
      <!-- Contact Modal -->
      <div v-if="showContactForm" class="fixed inset-0 bg-black/80 z-[60] flex items-center justify-center p-5" @click.self="showContactForm = false">
        <div class="bg-neutral-900 rounded-xl p-6 w-full max-w-sm border border-neutral-800 text-center relative">
          <h3 class="font-bold text-lg mb-4">Send Message</h3>
          <textarea rows="4" placeholder="Write a message..." class="w-full bg-neutral-800 rounded-lg p-3 text-sm outline-none focus:ring-1 focus:ring-neutral-600 mb-4 resize-none block"></textarea>
          <button class="w-full bg-blue-500 text-white rounded-lg py-2 font-bold text-sm hover:bg-blue-600 transition-colors" @click="showContactForm = false">Send</button>
          <button class="mt-4 text-xs text-neutral-400 hover:text-white" @click="showContactForm = false">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const selectedCategory = ref<string | null>(null)
const selectedModel = ref<any>(null)
const showContactForm = ref(false)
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

const allModels = computed(() => props.showroom?.models || [])

const categories = computed(() => {
  const cats = new Set(allModels.value.map((m: any) => m.category).filter(Boolean))
  return Array.from(cats) as string[]
})

const filteredModels = computed(() => {
  if (!selectedCategory.value) return allModels.value
  return allModels.value.filter((m: any) => m.category === selectedCategory.value)
})

const openDetail = (model: any) => { 
  selectedModel.value = model
  currentSlide.value = 0
}
</script>
