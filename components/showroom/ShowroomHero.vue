<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Header -->
    <header class="showroom-header minimal">
      <div class="header-content">
        <div class="logo-area">
           <img 
            v-if="showroom.company.logo" 
            :src="`/storage/${showroom.company.logo}`" 
            class="company-logo-small" 
            alt="Logo"
          />
          <span v-else class="company-name-text">{{ showroom.company.name }}</span>
        </div>
        <div class="header-actions">
           <!-- Links or contact could go here -->
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <section v-if="featuredModel" class="hero-section">
      <div class="hero-viewer">
        <ClientOnly>
          <model-viewer 
            :src="`/storage/${featuredModel.file_path}`"
            camera-orbit="45deg 55deg 2.5m"
            auto-rotate
            interaction-prompt="auto"
            camera-controls
            disable-zoom
            shadow-intensity="1"
            class="hero-model-viewer"
          ></model-viewer>
        </ClientOnly>
      </div>
      <div class="hero-info">
        <span class="hero-badge">Featured</span>
        <h1>{{ featuredModel.name }}</h1>
        <p>{{ featuredModel.description }}</p>
        <div class="hero-price" v-if="featuredModel.price">{{ formatPrice(featuredModel.price, featuredModel.currency) }}</div>
        <button class="btn-hero-action" @click="openDetail(featuredModel)">
          🔍 {{ $t('showroom.public.details') || 'Voir les détails' }}
        </button>
      </div>
    </section>

    <!-- Models Main -->
    <main class="showroom-main">
      <h2 class="section-title">{{ $t('dashboard.tabs.products') }}</h2>
      
      <!-- Collection Filter Tabs -->
      <div v-if="showroom.collections && showroom.collections.length > 0" class="collection-tabs">
        <button 
          class="tab-btn" 
          :class="{ active: selectedCollection === null }" 
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button 
          v-for="col in showroom.collections" 
          :key="col.id"
          class="tab-btn"
          :class="{ active: selectedCollection === col.id }"
          :style="{ '--tab-color': col.color }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </div>

      <div v-if="filteredModels.length === 0" class="empty-state">
        <p>{{ $t('showroom.public.models.empty') }}</p>
      </div>

      <div v-else class="models-grid">
        <!-- Exclude featured from grid if shown in hero? Maybe. Let's keep duplicate for now or filter out -->
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="model-card"
          @click="openDetail(model)"
        >
          <div class="model-preview">
            <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               class="grid-image"
               alt="" 
            />
            <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               class="grid-image"
               alt="" 
            />
            <ClientOnly v-else>
               <model-viewer 
                :src="`/storage/${model.file_path}`"
                camera-orbit="45deg 55deg 2.5m"
                disable-zoom
                loading="lazy"
                class="grid-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="model-info">
            <h3>{{ model.name }}</h3>
             <div class="model-meta">
              <span v-if="model.price" class="price-tag">{{ formatPrice(model.price, model.currency) }}</span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal (Same as Grid) -->
    <div v-if="selectedModel" class="modal-overlay" @click.self="closeDetail">
      <div class="detail-modal">
        <button class="btn-close" @click="closeDetail">✕</button>
        
        <div class="detail-viewer">
          <div v-if="hasMedia" class="media-carousel">
            <button v-if="mediaList.length > 1" class="nav-btn prev" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="nav-btn next" @click="nextSlide">›</button>
            
            <div class="slide-container" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="slide-item">
                <img v-if="item.type === 'image'" :src="item.url" class="slide-image" />
                <ClientOnly v-else-if="item.type === '3d'">
                   <model-viewer 
                    :src="`/storage/${selectedModel.file_path}`"
                    camera-controls
                    auto-rotate
                    ar
                    :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                    interaction-prompt="auto"
                    camera-orbit="30deg 75deg 150%"
                  >
                    <button slot="ar-button" class="ar-button-premium">
                      <IconAR class="ar-icon" />
                      {{ $t('showroom.public.viewAR') }}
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
              :src="`/storage/${selectedModel.file_path}`"
              camera-controls
              auto-rotate
              ar
              :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
              interaction-prompt="auto"
              camera-orbit="30deg 75deg 150%"
            >
              <button slot="ar-button" class="ar-button-premium">
                <IconAR class="ar-icon" />
                {{ $t('showroom.public.viewAR') }}
              </button>
            </model-viewer>
          </ClientOnly>
        </div>
        
        <div class="detail-content">
          <div class="detail-header">
            <h2>{{ selectedModel.name }}</h2>
            <div v-if="selectedModel.price" class="price-big">{{ formatPrice(selectedModel.price, selectedModel.currency) }}</div>
          </div>
          <p v-if="selectedModel.description" class="detail-desc">{{ selectedModel.description }}</p>
          <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact">
            {{ $t('showroom.public.askQuestion') }}
          </button>
          <div v-else class="contact-form">
            <!-- Simplified for brevity -->
            <button type="button" @click="showContactForm = false" class="btn-cancel">Annuler</button>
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
</script>

<style scoped>
.showroom-wrapper {
  min-height: 100vh;
  background: #0f172a;
  color: white;
  font-family: 'Inter', system-ui, sans-serif;
}

.showroom-header.minimal {
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  background: rgba(15, 23, 42, 0.8);
  backdrop-filter: blur(10px);
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  z-index: 50;
}

.company-logo-small {
  height: 40px;
  width: auto;
  border-radius: 8px;
}

.company-name-text {
  font-weight: 700;
  font-size: 20px;
  letter-spacing: -0.5px;
}

/* Hero Section */
.hero-section {
  height: 85vh; /* Taller hero */
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  background: radial-gradient(circle at 70% 50%, rgba(var(--theme-rgb), 0.15), #0f172a 70%);
}

.hero-viewer {
  width: 100%;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 1;
}

.hero-model-viewer {
  width: 100%;
  height: 100%;
}

.hero-info {
  position: absolute;
  left: 10%;
  z-index: 2;
  max-width: 600px;
  pointer-events: none;
}

.hero-info > * {
  pointer-events: auto;
}

.hero-badge {
  background: var(--theme-color);
  padding: 6px 16px;
  border-radius: 50px;
  font-size: 13px;
  text-transform: uppercase;
  font-weight: 700;
  margin-bottom: 24px;
  display: inline-block;
  box-shadow: 0 4px 20px rgba(var(--theme-rgb), 0.4);
}

.hero-info h1 {
  font-size: 80px;
  font-weight: 900;
  margin: 0 0 20px 0;
  line-height: 0.95;
  letter-spacing: -2px;
  background: linear-gradient(to bottom right, #ffffff, #94a3b8);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.hero-info p {
  font-size: 20px;
  color: #cbd5e1;
  margin-bottom: 32px;
  line-height: 1.6;
  max-width: 90%;
  text-shadow: 0 2px 10px rgba(0,0,0,0.5);
}

.hero-price {
  font-size: 32px;
  font-weight: 700;
  color: white;
  margin-bottom: 30px;
}

.btn-hero-action {
  padding: 18px 40px;
  background: white;
  color: black;
  border: none;
  border-radius: 50px;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 10px 40px -10px rgba(255,255,255,0.5);
}

.btn-hero-action:hover {
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 20px 50px -10px rgba(255,255,255,0.6);
}

/* Main Layout */
.showroom-main {
  max-width: 1600px;
  margin: 0 auto;
  padding: 80px 40px;
}

.section-title {
  text-align: center;
  margin: 0 0 60px;
  font-weight: 200;
  font-size: 32px;
  text-transform: uppercase;
  letter-spacing: 8px;
  color: #64748b;
  position: relative;
}

.section-title::after {
  content: '';
  display: block;
  width: 60px;
  height: 2px;
  background: var(--theme-color);
  margin: 20px auto 0;
}

/* Tabs */
.collection-tabs {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 60px;
}

.tab-btn {
  padding: 12px 28px;
  border-radius: 50px;
  border: 1px solid rgba(255,255,255,0.1);
  background: transparent;
  color: #94a3b8;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s;
}

.tab-btn:hover {
  border-color: rgba(255,255,255,0.3);
  color: white;
}

.tab-btn.active {
  background: var(--theme-color);
  border-color: var(--theme-color);
  color: white;
}

/* Grid Override */
.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 40px;
}

.model-card {
  background: transparent;
  border-radius: 20px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.model-card:hover {
  transform: translateY(-10px);
}

.model-preview {
  height: 320px;
  background: #1e293b;
  border-radius: 20px;
  margin-bottom: 20px;
  transition: all 0.4s;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,0.05);
}

.model-card:hover .model-preview {
  background: #283648;
  border-color: rgba(255,255,255,0.1);
  box-shadow: 0 20px 40px -5px rgba(0,0,0,0.3);
}

.grid-viewer {
  width: 100%;
  height: 100%;
}

.grid-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.model-info h3 {
  margin: 0 0 8px 0;
  font-size: 18px;
  font-weight: 600;
}

.price-tag {
  color: #94a3b8;
  font-size: 15px;
  font-weight: 500;
}

/* Modal - Premium Styles */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(20px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
  animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeIn {
  from { opacity: 0; backdrop-filter: blur(0); }
  to { opacity: 1; backdrop-filter: blur(20px); }
}

.detail-modal {
  background: #1e293b;
  border-radius: 32px;
  width: 100%;
  max-width: 1200px;
  height: 85vh;
  display: grid;
  grid-template-columns: 1.2fr 0.8fr;
  overflow: hidden;
  box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.5);
  border: 1px solid rgba(255,255,255,0.1);
  position: relative;
}

.btn-close {
  position: absolute;
  top: 30px;
  right: 30px;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(0,0,0,0.3);
  color: white;
  font-size: 24px;
  cursor: pointer;
  z-index: 20;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(10px);
}

.btn-close:hover {
  transform: rotate(90deg);
  background: white;
  color: black;
}

.detail-viewer {
  background: radial-gradient(circle at center, #334155 0%, #0f172a 100%);
  position: relative;
  height: 100%;
}

.detail-viewer model-viewer {
  width: 100%;
  height: 100%;
}

.detail-content {
  padding: 60px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  background: rgba(30, 41, 59, 0.5);
}

.detail-header {
  margin-bottom: 30px;
}

.detail-header h2 {
  font-size: 42px;
  margin: 0 0 10px 0;
  font-weight: 800;
  letter-spacing: -1px;
}

.price-big {
  font-size: 32px;
  font-weight: 300;
  color: #34d399;
}

.detail-meta {
  display: flex;
  gap: 12px;
  margin-bottom: 40px;
}

.category-tag, .status-badge {
  padding: 6px 14px;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
  font-size: 13px;
  color: #94a3b8;
}

.detail-desc {
  font-size: 18px;
  line-height: 1.7;
  color: #cbd5e1;
  margin-bottom: 40px;
}

.ar-button-premium {
  position: absolute;
  bottom: 40px;
  left: 50%;
  transform: translateX(-50%);
  padding: 16px 32px;
  background: white;
  color: #1e293b;
  border: none;
  border-radius: 50px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 10px;
}

.ar-button-premium:hover {
  transform: translateX(-50%) scale(1.1);
}

.ar-icon {
  width: 20px;
  height: 20px;
  color: var(--theme-color);
}

/* Contact Form */
.contact-form {
  background: rgba(255,255,255,0.03);
  padding: 30px;
  border-radius: 24px;
  margin-top: auto;
  border: 1px solid rgba(255,255,255,0.05);
}

.contact-form h3 { margin-top: 0; }

.form-row { display: flex; gap: 16px; margin-bottom: 16px; }
.form-row input { flex: 1; }

.contact-form input, .contact-form textarea {
  width: 100%;
  background: rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,255,0.1);
  padding: 14px;
  border-radius: 12px;
  color: white;
  font-family: inherit;
  margin-bottom: 16px;
}

.contact-form input:focus, .contact-form textarea:focus {
  outline: none;
  border-color: var(--theme-color);
  background: rgba(0,0,0,0.4);
}

.btn-contact, .btn-submit {
  width: 100%;
  padding: 16px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 16px;
  font-weight: 600;
  cursor: pointer;
}

.btn-cancel {
  background: transparent;
  width: 100%;
  padding: 12px;
  color: #94a3b8;
  border: none;
  cursor: pointer;
}

/* Responsive */
@media (max-width: 900px) {
  .hero-section {
    flex-direction: column;
    height: auto;
    min-height: 100vh;
    padding-top: 80px;
  }

  .hero-viewer {
    position: relative;
    height: 60vh;
  }

  .hero-info {
    position: relative;
    left: 0;
    width: 100%;
    max-width: 100%;
    padding: 40px 20px;
    background: linear-gradient(to top, #0f172a 20%, transparent);
    margin-top: -150px;
    z-index: 10;
  }

  .hero-info h1 {
    font-size: 48px;
  }
  
  .detail-modal {
    grid-template-columns: 1fr;
    grid-template-rows: 40vh 1fr;
    height: 100vh;
    border-radius: 0;
  }
  
  .detail-content {
    padding: 30px 20px;
  }
  
  .modal-overlay {
    padding: 0;
  }
}

/* Carousel Styles */
.media-carousel {
  width: 100%;
  height: 100%;
  overflow: hidden;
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
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.2);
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
  backdrop-filter: blur(4px);
  transition: all 0.2s;
}

.nav-btn:hover {
  background: white;
  color: black;
}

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
  background: rgba(255,255,255,0.3);
  cursor: pointer;
  transition: all 0.2s;
}

.dot.active {
  background: var(--theme-color);
  transform: scale(1.2);
}
</style>
