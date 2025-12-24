<template>
  <div class="bg-white text-slate-900 font-serif selection:bg-[var(--theme-color)] selection:text-white" :style="{ '--theme-color': themeColor }">
    <!-- Hero Header -->
    <header class="h-screen flex items-center justify-center relative text-center bg-[#fdfbf7] p-5">
      <div class="relative z-10 max-w-3xl">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="h-24 mx-auto mb-8 drop-shadow-sm" />
        <h1 class="text-5xl md:text-7xl font-normal mb-8 tracking-tight text-slate-900">{{ showroom.company.name }}</h1>
        <p class="font-sans text-lg md:text-xl text-slate-500 leading-relaxed max-w-xl mx-auto">{{ showroom.company.description }}</p>
        <div class="absolute bottom-[-15vh] left-1/2 -translate-x-1/2 flex flex-col items-center gap-3 opacity-50">
          <span class="font-sans text-[10px] uppercase tracking-[0.2em] text-slate-400">Scroll to discover</span>
          <div class="text-2xl animate-bounce">↓</div>
        </div>
      </div>
    </header>

    <!-- Story Sections -->
    <main class="max-w-[1400px] mx-auto py-24 px-5 overflow-hidden">
      <section 
        v-for="(model, index) in filteredModels" 
        :key="model.id" 
        class="flex flex-col md:flex-row items-center gap-12 md:gap-24 mb-32 md:mb-56 min-h-[60vh]"
        :class="{ 'md:flex-row-reverse': Number(index) % 2 !== 0 }"
      >
        <div class="flex-1 text-center md:text-left px-5" data-aos="fade-up">
          <span class="font-sans text-xs tracking-[0.3em] uppercase text-[var(--theme-color)] font-bold block mb-6">Chapter 0{{ Number(index) + 1 }}</span>
          <h2 class="text-4xl md:text-5xl lg:text-6xl font-normal mb-6 text-slate-900 leading-tight">{{ model.name }}</h2>
          <p class="font-sans text-base md:text-lg leading-loose text-slate-500 mb-10">{{ model.long_description || model.description }}</p>
          
          <div class="flex flex-wrap gap-8 md:gap-12 mb-10 border-t border-slate-100 pt-8 justify-center md:justify-start" v-if="model.specifications">
            <div class="flex flex-col text-left" v-for="(val, key) in Object.entries(model.specifications).slice(0, 3)" :key="key">
              <span class="font-sans text-[10px] uppercase text-slate-400 mb-1.5 tracking-wider">{{ key }}</span>
              <span class="font-sans font-semibold text-sm text-slate-800">{{ val }}</span>
            </div>
          </div>

          <div class="flex flex-col md:flex-row items-center gap-8 justify-center md:justify-start">
            <span class="font-sans text-2xl font-bold text-slate-900" v-if="model.price">{{ formatPrice(model.price, model.currency) }}</span>
            <button class="px-8 py-4 bg-slate-900 text-white border border-slate-900 rounded-sm font-sans uppercase tracking-widest text-xs font-bold hover:bg-[var(--theme-color)] hover:border-[var(--theme-color)] transition-all duration-300" @click="activeModel = model">
              View Details
            </button>
          </div>
        </div>

        <div class="flex-1 w-full relative group" data-aos="zoom-in">
          <div 
             class="w-full h-[500px] md:h-[700px] bg-[#fdfbf7] overflow-hidden shadow-2xl relative transition-transform duration-700 hover:scale-[1.02]"
             :class="Number(index) % 2 !== 0 ? 'rounded-b-full' : 'rounded-t-full'"
          >
            <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
               alt="" 
            />
            <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
               alt="" 
            />
            <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                auto-rotate
                disable-zoom
                interaction-prompt="none"
                shadow-intensity="1"
                class="w-full h-full"
              ></model-viewer>
            </ClientOnly>
          </div>
        </div>
      </section>

      <!-- Footer CTA -->
      <section class="text-center py-24 md:py-32 bg-slate-900 text-white rounded-[32px] mt-24">
        <h2 class="text-3xl md:text-5xl font-normal mb-10">Interested in our collection?</h2>
        <button class="px-12 py-5 bg-white text-slate-900 rounded-full font-sans font-bold text-sm uppercase tracking-widest hover:scale-105 transition-transform shadow-xl" @click="showContactForm = true">Get in touch</button>
      </section>
    </main>

    <!-- Detail Modal (Minimal) -->
    <div v-if="activeModel" class="fixed inset-0 bg-white/95 z-50 flex items-center justify-center p-5 md:p-10 animate-fade-in" @click.self="activeModel = null">
      <div class="w-full max-w-6xl h-[85vh] bg-white shadow-2xl relative flex flex-col md:flex-row overflow-hidden border border-slate-100">
        <button class="absolute top-6 right-6 z-20 w-12 h-12 flex items-center justify-center text-3xl font-light text-slate-400 hover:text-slate-900 transition-colors bg-white/50 backdrop-blur-sm rounded-full" @click="activeModel = null">✕</button>
        
        <div class="flex-1 bg-[#fdfbf7] relative h-[40vh] md:h-full">
           <div v-if="hasMedia" class="relative w-full h-full">
             <button v-if="mediaList.length > 1" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white text-slate-900 flex items-center justify-center cursor-pointer z-10 shadow-lg hover:scale-110 transition-transform" @click="prevSlide">‹</button>
             <button v-if="mediaList.length > 1" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white text-slate-900 flex items-center justify-center cursor-pointer z-10 shadow-lg hover:scale-110 transition-transform" @click="nextSlide">›</button>
             
             <div class="flex w-full h-full transition-transform duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
               <div v-for="(item, idx) in mediaList" :key="idx" class="w-full h-full flex-shrink-0 flex items-center justify-center">
                 <img v-if="item.type === 'image'" :src="item.url" class="w-full h-full object-cover" />
                 <ClientOnly v-else-if="item.type === '3d'">
                    <model-viewer 
                      :src="`/storage/${activeModel.file_path}`"
                      ar
                      ar-modes="webxr scene-viewer quick-look" 
                      camera-controls 
                      auto-rotate
                      class="w-full h-full"
                    >
                      <button slot="ar-button" class="absolute bottom-8 left-1/2 -translate-x-1/2 px-8 py-3.5 bg-white text-slate-900 border-none rounded-full font-sans font-bold text-xs uppercase tracking-wider shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl">
                        <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                        View in AR
                      </button>
                    </model-viewer>
                 </ClientOnly>
               </div>
             </div>
             
             <!-- Dots -->
             <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-3 z-10" v-if="mediaList.length > 1">
               <span v-for="(item, idx) in mediaList" :key="idx" class="w-2 h-2 rounded-full cursor-pointer transition-all border border-slate-400" :class="currentSlide === idx ? 'bg-slate-900 border-slate-900 scale-125' : 'bg-transparent hover:bg-slate-300'" @click="currentSlide = idx"></span>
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
              >
                <button slot="ar-button" class="absolute bottom-8 left-1/2 -translate-x-1/2 px-8 py-3.5 bg-white text-slate-900 border-none rounded-full font-sans font-bold text-xs uppercase tracking-wider shadow-xl flex items-center gap-2 z-10 transition-all hover:-translate-y-1 hover:shadow-2xl">
                  <IconAR class="w-4 h-4 text-[var(--theme-color)]" />
                  View in AR
                </button>
              </model-viewer>
            </ClientOnly>
        </div>
        
        <div class="w-full md:w-[450px] p-10 md:p-16 flex flex-col justify-center bg-white overflow-y-auto">
          <h2 class="text-4xl font-normal mb-8 text-slate-900 leading-tight">{{ activeModel.name }}</h2>
          <p class="font-sans text-base leading-7 text-slate-500 mb-10">{{ activeModel.description }}</p>
          <div class="text-2xl font-bold text-slate-900 font-sans mb-10">{{ formatPrice(activeModel.price, activeModel.currency) }}</div>
          
          <div class="mt-auto border-t border-slate-100 pt-8">
            <button @click="showContactForm = true" class="w-full py-4 border border-slate-900 text-slate-900 font-sans font-bold text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-colors">
              Request Information
            </button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Contact Modal -->
    <div v-if="showContactForm" class="fixed inset-0 bg-slate-900/90 z-[100] flex items-center justify-center p-5 animate-fade-in" @click.self="showContactForm = false">
      <div class="bg-white p-10 md:p-16 max-w-lg w-full text-center relative shadow-2xl">
        <button class="absolute top-5 right-5 text-2xl text-slate-400 hover:text-slate-900" @click="showContactForm = false">✕</button>
        <h3 class="text-3xl font-normal mb-2 text-slate-900">Contact Us</h3>
        <p class="text-slate-500 font-sans mb-8">We'll get back to you shortly.</p>
        
        <div class="flex flex-col gap-4">
          <input placeholder="Your Email" class="w-full p-4 border-b border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] font-sans placeholder:text-slate-300 transition-colors" />
          <textarea rows="3" placeholder="Message" class="w-full p-4 border-b border-slate-200 bg-transparent outline-none focus:border-[var(--theme-color)] font-sans placeholder:text-slate-300 resize-none transition-colors"></textarea>
          <button class="mt-6 w-full py-4 bg-slate-900 text-white font-sans font-bold text-xs uppercase tracking-widest hover:bg-[var(--theme-color)] transition-colors" @click="showContactForm = false">Send Message</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

// ... (existing code)

onMounted(async () => {
  if (import.meta.client) {
    const AOS = (await import('aos')).default
    await import('aos/dist/aos.css')
    AOS.init({
      duration: 800,
      once: true,
      offset: 100
    })
  }
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}
</script>
