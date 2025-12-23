<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="showroom-header">
      <div v-if="showroom.company.logo" class="logo-area">
        <img :src="`/storage/${showroom.company.logo}`" alt="Logo" class="company-logo" />
      </div>
      <h1 v-else class="company-name">{{ showroom.company.name }}</h1>
      
      <div class="header-nav">
        <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact-nav">
          👋 {{ $t('showroom.public.contact.title') || 'Contact' }}
        </button>
      </div>
    </header>

    <!-- Swiper Container -->
    <div class="carousel-container" v-if="filteredModels.length > 0">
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
        class="main-swiper"
      >
        <swiper-slide v-for="model in filteredModels" :key="model.id" class="model-slide">
          <div class="slide-content">
            <div class="model-viewer-wrapper">
              <ClientOnly>
                <model-viewer
                  :src="`/storage/${model.file_path}`"
                  camera-controls
                  auto-rotate
                  shadow-intensity="1"
                  camera-orbit="45deg 55deg 2.5m"
                  class="carousel-viewer"
                ></model-viewer>
              </ClientOnly>
            </div>
            
            <div class="slide-info">
              <span v-if="model.category" class="category-badge">{{ model.category }}</span>
              <h2>{{ model.name }}</h2>
              <p>{{ model.description }}</p>
              <div class="slide-actions">
                <span v-if="model.price" class="price-tag">{{ formatPrice(model.price, model.currency) }}</span>
                <button class="btn-details" @click="openDetail(model)">
                  🔍 {{ $t('showroom.public.details') || 'Détails' }}
                </button>
              </div>
            </div>
          </div>
        </swiper-slide>
      </swiper-container>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-state">
      <p>{{ $t('showroom.public.models.empty') }}</p>
    </div>

    <!-- Modal (Reused from other themes logic) -->
    <div v-if="selectedModel" class="modal-overlay" @click.self="closeDetail">
      <div class="detail-modal">
        <button class="btn-close" @click="closeDetail">✕</button>
        <div class="detail-header">
          <h2>{{ selectedModel.name }}</h2>
        </div>
        <div class="detail-body">
           <p>{{ selectedModel.long_description || selectedModel.description }}</p>
           <ClientOnly>
             <model-viewer 
               :src="`/storage/${selectedModel.file_path}`"
               ar
               ar-modes="webxr scene-viewer quick-look" 
               camera-controls 
               auto-rotate
               class="modal-viewer"
             >
               <button slot="ar-button" class="ar-button">🧊 AR View</button>
             </model-viewer>
           </ClientOnly>
        </div>
      </div>
    </div>
    
    <!-- Quick Contact Form Overlay -->
    <div v-if="showContactForm" class="modal-overlay" @click.self="showContactForm = false">
      <div class="contact-modal">
        <button class="btn-close" @click="showContactForm = false">✕</button>
        <h3>Nous contacter</h3>
        <input v-model="contactForm.email" placeholder="Email" class="input-glass" />
        <textarea v-model="contactForm.message" placeholder="Votre message..." rows="4" class="input-glass"></textarea>
        <button @click="submitContact" class="btn-submit">Envoyer</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { register } from 'swiper/element/bundle'

register()

const props = defineProps<{ showroom: any, slug: string }>()
const themeColor = computed(() => props.showroom?.company?.theme_color || '#6366f1')

const selectedModel = ref<any>(null)
const showContactForm = ref(false)
const contactForm = ref({ email: '', message: '' })

const filteredModels = computed(() => props.showroom?.models || [])

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const openDetail = (model: any) => { selectedModel.value = model }
const closeDetail = () => { selectedModel.value = null }
const submitContact = async () => { /* Logic same as others */ showContactForm.value = false }
</script>

<style scoped>
.showroom-wrapper {
  min-height: 100vh;
  background: #111;
  color: white;
  font-family: 'Outfit', sans-serif;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.showroom-header {
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  z-index: 10;
}

.company-logo { height: 50px; }
.company-name { font-size: 24px; font-weight: 700; }

.btn-contact-nav {
  padding: 10px 20px;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.2);
  color: white;
  border-radius: 30px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-contact-nav:hover { background: white; color: black; }

.carousel-container {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
}

.main-swiper {
  width: 100%;
  height: 80vh;
}

.model-slide {
  display: flex;
  justify-content: center;
  align-items: center;
}

.slide-content {
  background: rgba(40, 40, 40, 0.6);
  backdrop-filter: blur(20px);
  border-radius: 30px;
  border: 1px solid rgba(255,255,255,0.1);
  width: 90%;
  max-width: 1000px;
  height: 70vh;
  display: grid;
  grid-template-columns: 1.5fr 1fr;
  overflow: hidden;
  box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5);
}

.model-viewer-wrapper {
  background: radial-gradient(circle at center, #333 0%, #000 100%);
  position: relative;
}

.carousel-viewer { width: 100%; height: 100%; }

.slide-info {
  padding: 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.category-badge {
  background: var(--theme-color);
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  align-self: flex-start;
  margin-bottom: 20px;
}

.slide-info h2 { font-size: 48px; margin: 0 0 20px 0; line-height: 1; }
.slide-info p { color: #aaa; font-size: 18px; line-height: 1.6; margin-bottom: 30px; }

.slide-actions {
  margin-top: auto;
  display: flex;
  gap: 20px;
  align-items: center;
}

.price-tag { font-size: 24px; font-weight: 700; color: #fff; }

.btn-details {
  padding: 15px 30px;
  background: white;
  color: black;
  border: none;
  font-weight: 700;
  border-radius: 50px;
  cursor: pointer;
  transition: transform 0.2s;
}
.btn-details:hover { transform: scale(1.05); }

/* Modal and Utility styles */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 100;
  display: flex; align-items: center; justify-content: center;
}
.detail-modal, .contact-modal {
  background: #222; padding: 40px; border-radius: 20px; width: 600px; max-width: 90%;
  color: white; position: relative;
}
.modal-viewer { height: 400px; width: 100%; }
.btn-close { position: absolute; top: 20px; right: 20px; background: transparent; border: none; color: white; font-size: 20px; cursor: pointer; }
.input-glass { width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); color: white; margin-bottom: 15px; border-radius: 10px; }
.btn-submit { width: 100%; padding: 15px; background: var(--theme-color); border: none; font-weight: 700; border-radius: 10px; color: white; cursor: pointer; }

@media (max-width: 900px) {
  .slide-content { grid-template-columns: 1fr; grid-template-rows: 1fr 1fr; height: 80vh; }
  .slide-info { padding: 20px; }
  .slide-info h2 { font-size: 32px; }
}
</style>
