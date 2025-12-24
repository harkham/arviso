<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Hero Header -->
    <header class="story-hero">
      <div class="hero-content">
        <img v-if="showroom.company.logo" :src="`/storage/${showroom.company.logo}`" alt="Logo" class="hero-logo" />
        <h1>{{ showroom.company.name }}</h1>
        <p class="hero-subtitle">{{ showroom.company.description }}</p>
        <div class="scroll-indicator">
          <span>Scroll to discover</span>
          <div class="arrow">↓</div>
        </div>
      </div>
      <div class="hero-bg"></div>
    </header>

    <!-- Story Sections -->
    <main class="story-container">
      <section 
        v-for="(model, index) in filteredModels" 
        :key="model.id" 
        class="story-section"
        :class="{ 'reverse': Number(index) % 2 !== 0 }"
      >
        <div class="story-text" data-aos="fade-up">
          <span class="story-chapter">Chapter 0{{ Number(index) + 1 }}</span>
          <h2>{{ model.name }}</h2>
          <p class="story-desc">{{ model.long_description || model.description }}</p>
          
          <div class="story-specs" v-if="model.specifications">
            <div class="spec-item" v-for="(val, key) in Object.entries(model.specifications).slice(0, 3)" :key="key">
              <span class="spec-label">{{ key }}</span>
              <span class="spec-value">{{ val }}</span>
            </div>
          </div>

          <div class="story-actions">
            <span class="price-story">{{ formatPrice(model.price, model.currency) }}</span>
            <button class="btn-story-primary" @click="activeModel = model">
              View Details
            </button>
          </div>
        </div>

        <div class="story-visual" data-aos="zoom-in">
          <div class="visual-card">
            <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               class="story-image"
               alt="" 
            />
            <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               class="story-image"
               alt="" 
            />
            <ClientOnly v-else>
              <model-viewer
                :src="`/storage/${model.file_path}`"
                auto-rotate
                disable-zoom
                interaction-prompt="none"
                shadow-intensity="1"
                class="story-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
        </div>
      </section>

      <!-- Footer CTA -->
      <section class="story-footer">
        <h2>Interested in our collection?</h2>
        <button class="btn-contact-large" @click="showContactForm = true">Get in touch</button>
      </section>
    </main>

    <!-- Detail Modal (Minimal) -->
    <div v-if="activeModel" class="modal-overlay" @click.self="activeModel = null">
      <div class="detail-modal">
        <button class="btn-close" @click="activeModel = null">✕</button>
        <div class="modal-content">
          <div class="modal-media-wrapper">
            <div v-if="hasMedia" class="media-carousel">
              <button v-if="mediaList.length > 1" class="nav-btn prev" @click="prevSlide">‹</button>
              <button v-if="mediaList.length > 1" class="nav-btn next" @click="nextSlide">›</button>
              
              <div class="slide-container" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
                <div v-for="(item, idx) in mediaList" :key="idx" class="slide-item">
                  <img v-if="item.type === 'image'" :src="item.url" class="slide-image" />
                  <ClientOnly v-else-if="item.type === '3d'">
                     <model-viewer 
                       :src="`/storage/${activeModel.file_path}`"
                       ar
                       ar-modes="webxr scene-viewer quick-look" 
                       camera-controls 
                       auto-rotate
                       class="modal-viewer"
                     >
                       <button slot="ar-button" class="ar-button-premium">
                         <IconAR class="ar-icon" />
                         View in AR
                       </button>
                     </model-viewer>
                  </ClientOnly>
                </div>
              </div>
              
              <div class="carousel-dots" v-if="mediaList.length > 1">
                <span v-for="(item, idx) in mediaList" :key="idx" class="dot" :class="{ active: currentSlide === idx }" @click="currentSlide = idx"></span>
              </div>
            </div>

            <ClientOnly v-else>
               <model-viewer 
                 :src="`/storage/${activeModel.file_path}`"
                 ar
                 ar-modes="webxr scene-viewer quick-look" 
                 camera-controls 
                 auto-rotate
                 class="modal-viewer"
               >
                 <button slot="ar-button" class="ar-button-premium">
                   <IconAR class="ar-icon" />
                   View in AR
                 </button>
               </model-viewer>
             </ClientOnly>
          </div>
           <div class="modal-text">
             <h2>{{ activeModel.name }}</h2>
             <p>{{ activeModel.description }}</p>
           </div>
        </div>
      </div>
    </div>
    
    <!-- Contact Modal -->
    <div v-if="showContactForm" class="modal-overlay" @click.self="showContactForm = false">
      <div class="contact-modal">
        <h3>Contact Us</h3>
        <button @click="showContactForm = false">Close</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import AOS from 'aos'
import 'aos/dist/aos.css'
import IconAR from '~/components/icons/IconAR.vue'

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const activeModel = ref<any>(null)
const showContactForm = ref(false)
const filteredModels = computed(() => props.showroom?.models || [])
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

onMounted(() => {
  AOS.init()
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}
</script>

<style scoped>
.showroom-wrapper {
  background: white;
  color: #1a1a1a;
  font-family: 'Playfair Display', serif;
}

.story-hero {
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  text-align: center;
  background: #fdfbf7;
}

.hero-content { z-index: 2; max-width: 800px; padding: 20px; }
.hero-logo { height: 80px; margin-bottom: 20px; }
.hero-content h1 { font-size: 64px; font-weight: 400; margin-bottom: 20px; letter-spacing: -1px; }
.hero-subtitle { font-family: 'Inter', sans-serif; font-size: 18px; color: #666; line-height: 1.6; }

.scroll-indicator {
  position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%);
  font-family: 'Inter', sans-serif; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; color: #999;
}
.arrow { font-size: 24px; margin-top: 10px; animation: bounce 2s infinite; }

.story-container { max-width: 1400px; margin: 0 auto; padding: 100px 20px; }

.story-section {
  display: flex;
  align-items: center;
  gap: 80px;
  margin-bottom: 200px;
  min-height: 60vh;
}

.story-section.reverse {
  flex-direction: row-reverse;
}

.story-text { flex: 1; padding: 40px; }
.story-chapter { font-family: 'Inter', sans-serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: var(--theme-color); font-weight: 700; display: block; margin-bottom: 20px; }
.story-text h2 { font-size: 48px; margin: 0 0 30px 0; font-weight: 400; }
.story-desc { font-family: 'Inter', sans-serif; font-size: 18px; line-height: 1.8; color: #555; margin-bottom: 40px; }

.story-specs { display: flex; gap: 40px; margin-bottom: 40px; border-top: 1px solid #eee; padding-top: 20px; }
.spec-item { display: flex; flex-direction: column; }
.spec-label { font-family: 'Inter', sans-serif; font-size: 10px; text-transform: uppercase; color: #999; margin-bottom: 5px; }
.spec-value { font-family: 'Inter', sans-serif; font-weight: 600; font-size: 14px; }

.story-actions { display: flex; align-items: center; gap: 30px; }
.price-story { font-family: 'Inter', sans-serif; font-size: 24px; font-weight: 700; color: #1a1a1a; }

.btn-story-primary {
  padding: 16px 32px; background: #1a1a1a; color: white; border: none; border-radius: 4px; font-family: 'Inter', sans-serif; text-transform: uppercase; letter-spacing: 1px; font-size: 12px; cursor: pointer; transition: all 0.3s;
}
.btn-story-primary:hover { background: var(--theme-color); }

.story-visual { flex: 1; height: 600px; position: relative; }
.visual-card {
  width: 100%; height: 100%; background: #fdfbf7; border-radius: 50%; /* Circle shape as style choice? Or rounded rect */
  border-radius: 400px 400px 0 0; /* Arch shape */
  overflow: hidden;
  box-shadow: 0 40px 100px -20px rgba(0,0,0,0.1);
}
.story-section.reverse .visual-card { border-radius: 0 0 400px 400px; /* Inverted Arch */ }

.story-viewer { width: 100%; height: 100%; }

.story-footer { text-align: center; padding: 100px 0; background: #1a1a1a; color: white; margin-top: 100px; border-radius: 20px; }
.story-footer h2 { font-size: 40px; margin-bottom: 40px; color: white; }
.btn-contact-large { padding: 20px 50px; background: white; color: black; border: none; font-size: 18px; cursor: pointer; font-family: 'Inter', sans-serif; font-weight: 700; transition: transform 0.2s; }
.btn-contact-large:hover { transform: scale(1.05); }

/* Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.95); z-index: 100; display: flex; align-items: center; justify-content: center; }
.detail-modal { width: 90%; max-width: 1000px; height: 80vh; background: white; box-shadow: 0 40px 100px rgba(0,0,0,0.1); position: relative; display: flex; }
.btn-close { position: absolute; top: 20px; right: 20px; background: transparent; border: none; font-size: 30px; cursor: pointer; z-index: 10; }
.modal-content { display: flex; width: 100%; height: 100%; }
.modal-viewer { flex: 1; background: #fdfbf7; }
.modal-text { width: 400px; padding: 60px; display: flex; flex-direction: column; justify-content: center; }

/* AR Button Customization */
.ar-button-premium {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  padding: 14px 28px;
  background: white;
  color: black;
  border: none;
  border-radius: 50px;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  align-items: center;
  gap: 8px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.ar-button-premium:hover {
  transform: translateX(-50%) scale(1.05);
  box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

.ar-icon {
  width: 18px;
  height: 18px;
  color: var(--theme-color);
}

.ar-button:hover {
  transform: translateX(-50%) scale(1.05);
  box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}



@keyframes bounce { 0%, 20%, 50%, 80%, 100% {transform: translateY(0);} 40% {transform: translateY(-10px);} 60% {transform: translateY(-5px);} }

@media (max-width: 1000px) {
  .story-hero { height: auto; min-height: 80vh; padding: 100px 0; }
  .story-section, .story-section.reverse { flex-direction: column-reverse; margin-bottom: 100px; gap: 40px; }
  /* Put visual on top (column-reverse because DOM is Text then Visual, so Visual becomes first? No, Text is first in DOM. 
     If I want Visual first, I want column-reverse? 
     DOM: [Text, Visual]
     column: Text top, Visual bottom.
     column-reverse: Visual top, Text bottom. -> YES.
  */
  
  .story-visual { 
    height: 50vh; 
    width: 100%; 
    flex: none; /* Prevent collapsing */
  }
  
  .visual-card {
    border-radius: 40px; /* Simpler shape on mobile */
  }
  
  .story-text { padding: 0; text-align: center; }
  .story-specs { justify-content: center; }
  .story-actions { justify-content: center; }
  
  .modal-content { flex-direction: column; }
  .modal-text { width: 100%; height: auto; padding: 30px; }
  .modal-viewer { height: 50vh; }
}

.story-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Modal Carousel Styles */
.modal-media-wrapper {
  flex: 1;
  position: relative;
  background: #fdfbf7;
}

.media-carousel {
  width: 100%;
  height: 100%;
  position: relative;
}

.slide-container {
  display: flex;
  width: 100%;
  height: 100%;
  transition: transform 0.3s ease;
}

.slide-item {
  min-width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.slide-image {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.2);
  border: none;
  color: white;
  font-size: 24px;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  transition: all 0.2s;
}

.nav-btn:hover { background: black; }
.nav-btn.prev { left: 20px; }
.nav-btn.next { right: 20px; }

.carousel-dots {
  position: absolute;
  bottom: 20px;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
  gap: 8px;
  z-index: 10;
}

.dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: rgba(0,0,0,0.2);
  cursor: pointer;
  transition: all 0.2s;
}

.dot.active {
  background: var(--theme-color);
  transform: scale(1.2);
}
</style>
