<template>
  <div class="showroom-wrapper" :style="{ '--theme-color': themeColor }">
    <!-- Header with optional banner -->
    <header 
      class="showroom-header"
      :class="{ 'has-banner': showroom.company.banner && showroom.company.plan !== 'free' }"
    >
      <!-- Banner Background (Premium only) -->
      <div 
        v-if="showroom.company.banner && showroom.company.plan !== 'free'" 
        class="header-banner-bg"
        :style="{ backgroundImage: `url(/storage/${showroom.company.banner})` }"
      ></div>
      
      <div class="company-info" v-if="showroom.company.plan !== 'free'">
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="company-logo" 
          alt="Logo"
        />
        <div v-else class="company-logo-placeholder">
          {{ showroom.company.name?.charAt(0) || '?' }}
        </div>
        <div class="company-text">
          <h1>{{ showroom.company.name }}</h1>
          <p v-if="showroom.company.description">{{ showroom.company.description }}</p>
        </div>
      </div>
      
      <!-- Free Plan Fallback Header -->
      <div class="company-info" v-else>
        <div class="company-logo-placeholder arviso-placeholder">
          A
        </div>
        <div class="company-text">
          <h1>{{ $t('showroom.public.defaultTitle') }}</h1>
          <p>{{ $t('showroom.public.defaultSubtitle') }}</p>
        </div>
      </div>
    </header>

    <!-- Models Main -->
    <main class="showroom-main">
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
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="model-card"
          :class="{ featured: model.visibility === 'featured' }"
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
            <img 
               v-else
               :src="`/storage/${model.file_path.replace('.glb', '.png')}`" 
               onerror="this.style.display='none'" 
               class="grid-image"
               style="object-fit: contain; padding: 20px;"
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
                class="grid-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="model-info">
            <span v-if="model.visibility === 'featured'" class="featured-badge">⭐ {{ $t('showroom.public.models.featured') }}</span>
            <h3>{{ model.name }}</h3>
            <p v-if="model.description">{{ model.description }}</p>
            <div class="model-meta">
              <span v-if="model.price" class="price-tag">{{ formatPrice(model.price, model.currency) }}</span>
              <span v-if="model.category" class="category-tag">{{ model.category }}</span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal -->
    <div v-if="selectedModel" class="modal-overlay" @click.self="closeDetail">
      <div class="detail-modal">
        <button class="btn-close" @click="closeDetail">✕</button>
        
        <div class="detail-viewer">
          <div v-if="hasMedia" class="media-carousel">
            <!-- Navigation -->
            <button v-if="mediaList.length > 1" class="nav-btn prev" @click="prevSlide">‹</button>
            <button v-if="mediaList.length > 1" class="nav-btn next" @click="nextSlide">›</button>
            
            <!-- Slides -->
            <div class="slide-container" :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
              <div v-for="(item, idx) in mediaList" :key="idx" class="slide-item">
                <img v-if="item.type === 'image'" :src="item.url" class="slide-image" />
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
                  >
                    <button slot="ar-button" class="ar-button-premium">
                      <IconAR class="ar-icon" />
                      {{ $t('showroom.public.viewAR') }}
                    </button>
                  </model-viewer>
                </ClientOnly>
              </div>
            </div>
            
            <!-- Dots -->
            <div class="carousel-dots" v-if="mediaList.length > 1">
              <span 
                v-for="(item, idx) in mediaList" 
                :key="idx" 
                class="dot" 
                :class="{ active: currentSlide === idx }"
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
            <div>
              <span v-if="selectedModel.visibility === 'featured'" class="featured-badge">⭐ {{ $t('showroom.public.models.featured') }}</span>
              <h2>{{ selectedModel.name }}</h2>
            </div>
            <div v-if="selectedModel.price" class="price-big">
              {{ formatPrice(selectedModel.price, selectedModel.currency) }}
            </div>
          </div>
          
          <div class="detail-meta">
            <span v-if="selectedModel.category" class="category-tag">{{ selectedModel.category }}</span>
            <span v-if="selectedModel.status" class="status-badge">{{ statusLabels[selectedModel.status] || selectedModel.status }}</span>
          </div>
          
          <p v-if="selectedModel.description" class="detail-desc">{{ selectedModel.description }}</p>
          
          <div v-if="selectedModel.long_description" class="detail-long-desc">
            {{ selectedModel.long_description }}
          </div>
          
          <!-- Specifications Table -->
          <div v-if="selectedModel.specifications && Object.keys(selectedModel.specifications).length > 0" class="specs-section">
            <h3>{{ $t('dashboard.models.edit.specifications') }}</h3>
            <table class="specs-table">
              <tr v-for="(value, key) in selectedModel.specifications" :key="key">
                <td class="spec-key">{{ key }}</td>
                <td class="spec-value">{{ value }}</td>
              </tr>
            </table>
          </div>
          
          <!-- Question Form Toggle -->
          <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact">
            {{ $t('showroom.public.askQuestion') }}
          </button>
          
          <!-- Question Form -->
          <div v-else class="contact-form">
            <h3>{{ $t('showroom.public.contact.title') }}</h3>
            <div class="form-row">
              <input v-model="contactForm.name" :placeholder="$t('showroom.public.contact.name')" required />
              <input v-model="contactForm.email" type="email" :placeholder="$t('showroom.public.contact.email')" required />
            </div>
            <textarea v-model="contactForm.message" rows="4" :placeholder="$t('showroom.public.contact.message')" required></textarea>
            <div class="form-actions">
              <button type="button" @click="showContactForm = false" class="btn-cancel">{{ $t('showroom.public.contact.cancel') }}</button>
              <button @click="submitContact" :disabled="submitting" class="btn-submit">
                {{ submitting ? $t('showroom.public.contact.sending') : $t('showroom.public.contact.submit') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="showroom-footer">
      <p>{{ $t('showroom.public.footer.poweredBy') }} <strong>ARVISO</strong></p>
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

<style scoped>
/* Copied styles from showroom/[slug].vue, mostly layout */
.showroom-wrapper {
  min-height: 100vh;
}

/* Header */
.showroom-header {
  position: relative;
  z-index: 10;
  padding: 60px 20px 40px;
  background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 40%),
              linear-gradient(to bottom, #0f172a, rgba(15, 23, 42, 0.9));
  border-bottom: 1px solid rgba(255,255,255,0.05);
  text-align: center;
  overflow: hidden;
}

.showroom-header.has-banner {
  min-height: 200px;
}

/* Banner Background */
.header-banner-bg {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  opacity: 0.15;
  filter: grayscale(30%);
  mix-blend-mode: luminosity;
  z-index: 0;
  pointer-events: none;
}

.company-info {
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 20px;
}

.company-logo {
  width: 100px;
  height: 100px;
  object-fit: contain;
  border-radius: 20px;
  background: white;
  padding: 10px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.company-logo-placeholder {
  width: 100px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 40px;
  font-weight: 700;
  background: var(--theme-color);
  color: white;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.company-text h1 {
  margin: 0 0 8px 0;
  font-size: 32px;
  font-weight: 700;
  letter-spacing: -0.5px;
}

.company-text p {
  margin: 0;
  color: #94a3b8;
  font-size: 16px;
  line-height: 1.5;
  max-width: 600px;
  margin: 0 auto;
}

/* Main Content */
.showroom-main {
  max-width: 1400px;
  margin: 0 auto;
  padding: 40px 20px 80px;
}

/* Collection Tabs - Sticky */
.collection-tabs {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 40px;
  position: sticky;
  top: 20px;
  z-index: 50;
  padding: 10px 0;
}

.tab-btn {
  padding: 10px 24px;
  border-radius: 50px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(30, 41, 59, 0.8);
  backdrop-filter: blur(12px);
  color: #94a3b8;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s ease;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.tab-btn:hover {
  background: rgba(255,255,255,0.1);
  color: white;
}

.tab-btn.active {
  background: var(--tab-color, var(--theme-color));
  border-color: transparent;
  color: white;
  box-shadow: 0 0 15px var(--tab-color, var(--theme-color));
}

/* Grid */
.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 30px;
}

.model-card {
  background: #1e293b;
  border-radius: 24px;
  overflow: hidden;
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
  cursor: pointer;
  border: 1px solid rgba(255,255,255,0.05);
  display: flex;
  flex-direction: column;
}

.model-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px -5px rgba(0,0,0,0.3);
  z-index: 2;
}

.model-card.featured {
  border: 1px solid var(--theme-color);
}

.model-preview {
  height: 280px;
  background: radial-gradient(circle at center, #334155 0%, #1e293b 100%);
  position: relative;
}

.grid-viewer {
  width: 100%;
  height: 100%;
  pointer-events: none;
  --poster-color: transparent;
}

.grid-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.model-info {
  padding: 24px;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}

.model-info h3 {
  margin: 0 0 10px 0;
  font-size: 18px;
  font-weight: 600;
  color: #f8fafc;
}

.model-info p {
  margin: 0;
  color: #94a3b8;
  font-size: 14px;
  line-height: 1.5;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  margin-bottom: 12px;
}

.model-meta {
  margin-top: auto;
  display: flex;
  gap: 8px;
  align-items: center;
}

.price-tag {
  background: rgba(16, 185, 129, 0.1);
  color: #34d399;
  padding: 6px 14px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
}

.category-tag {
  color: #94a3b8;
  font-size: 13px;
  background: rgba(255,255,255,0.05);
  padding: 6px 12px;
  border-radius: 8px;
}

/* Modal */
/* Using styles from parent but scoped */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(15px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.detail-modal {
  background: #1e293b;
  border-radius: 24px;
  width: 95%;
  max-width: 900px;
  max-height: 75vh;
  display: grid;
  grid-template-columns: 1fr 1fr;
  overflow: hidden;
  box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.4);
  border: 1px solid rgba(255,255,255,0.08);
  position: relative;
}

.btn-close {
  position: absolute;
  top: 20px;
  right: 20px;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: none;
  background: rgba(0,0,0,0.5);
  color: white;
  font-size: 20px;
  cursor: pointer;
  z-index: 20;
  transition: transform 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-close:hover {
  transform: rotate(90deg);
  background: rgba(255,255,255,0.1);
}

.detail-viewer {
  background: radial-gradient(circle at center, #475569 0%, #1e293b 100%);
  position: relative;
  height: 100%;
  min-height: 400px;
}

.detail-viewer model-viewer {
  width: 100%;
  height: 100%;
  display: block;
}

.detail-content {
  padding: 40px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.detail-header h2 {
  font-size: 32px;
  margin: 0 0 10px 0;
  font-weight: 700;
}

.ar-button-premium {
  position: absolute;
  bottom: 25px;
  left: 50%;
  transform: translateX(-50%);
  padding: 14px 28px;
  background: white;
  color: #1e293b;
  border: none;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2), 0 0 0 1px rgba(0,0,0,0.05);
  display: flex;
  align-items: center;
  gap: 10px;
  z-index: 10;
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.ar-button-premium:hover {
  transform: translateX(-50%) translateY(-2px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.25), 0 0 0 1px rgba(0,0,0,0.05);
}

.ar-button-premium:active {
  transform: translateX(-50%) translateY(0);
}

.ar-icon {
  width: 20px;
  height: 20px;
  color: var(--theme-color);
}

.specs-table {
  width: 100%;
  margin-top: 10px;
}

.specs-table td {
  padding: 12px 0;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}

.spec-key { color: #94a3b8; }
.spec-value { color: #f8fafc; font-weight: 500; text-align: right; }

.contact-form {
  background: rgba(0,0,0,0.2);
  padding: 24px;
  border-radius: 20px;
  margin-top: 20px;
}

.contact-form input, 
.contact-form textarea {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.05);
  color: white;
  padding: 14px;
  border-radius: 12px;
  font-family: inherit;
  transition: all 0.2s;
}

.contact-form input:focus, 
.contact-form textarea:focus {
  background: rgba(255,255,255,0.1);
  border-color: var(--theme-color);
  outline: none;
}

.btn-contact {
  width: 100%;
  margin-top: auto;
  padding: 16px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 16px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.2s;
}

.btn-contact:hover {
  opacity: 0.9;
}

/* Responsive Overhaul */
@media (min-width: 901px) {
  .detail-modal {
    height: 85vh; /* Fixed height on desktop for immersive feeling */
  }
}

@media (max-width: 900px) {
  .modal-overlay {
    padding: 0;
    align-items: flex-end;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
  }

  .detail-modal {
    width: 100%;
    max-width: 100%;
    height: auto;
    max-height: calc(85vh - env(safe-area-inset-bottom));
    border-radius: 24px 24px 0 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 -10px 40px rgba(0,0,0,0.3);
    animation: slideUp 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
    min-height: auto;
    background: white;
    margin-bottom: 0;
  }

  .detail-viewer {
    width: 100%;
    height: 35vh;
    min-height: 250px;
    flex-shrink: 0;
    background: #475569;
    position: relative;
  }
  
  .detail-content {
    flex: 1 1 auto;
    overflow-y: auto;
    padding: 24px 24px 40px;
    background: white;
  }
  
  .btn-close {
    top: 15px;
    right: 15px;
    background: rgba(0,0,0,0.5);
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    width: 36px;
    height: 36px;
  }

  .ar-button-premium {
    bottom: 20px;
    width: auto;
    padding: 12px 24px;
    font-size: 14px;
  }
}

.showroom-footer {
  text-align: center;
  padding: 80px 20px 40px;
  color: #64748b;
  font-size: 14px;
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
