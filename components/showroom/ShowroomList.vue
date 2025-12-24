<template>
  <div class="showroom-wrapper-list" :style="{ '--theme-color': themeColor }">
    <!-- Sidebar Header (Desktop) or Top Header (Mobile) -->
    <header class="sidebar">
      <div class="brand">
        <img 
          v-if="showroom.company.logo" 
          :src="`/storage/${showroom.company.logo}`" 
          class="logo" 
          alt="Logo"
        />
        <h1>{{ showroom.company.name }}</h1>
        <p>{{ showroom.company.description }}</p>
      </div>
      
      <nav class="collections-nav">
        <h3>{{ $t('dashboard.stats.collections') }}</h3>
        <button 
          class="nav-item" 
          :class="{ active: selectedCollection === null }" 
          @click="selectedCollection = null"
        >
          {{ $t('common.all') }}
        </button>
        <button 
          v-for="col in showroom.collections" 
          :key="col.id"
          class="nav-item"
          :class="{ active: selectedCollection === col.id }"
          @click="selectedCollection = col.id"
        >
          {{ col.name }}
        </button>
      </nav>
      
      <div class="sidebar-footer">
        Powered by ARVISO
      </div>
    </header>

    <!-- Main List Content -->
    <main class="list-content">
      <div class="list-header">
        <h2>Catalogue</h2>
        <div class="count">{{ filteredModels.length }} produits</div>
      </div>

      <div class="products-list">
        <div 
          v-for="model in filteredModels" 
          :key="model.id" 
          class="product-row"
          @click="openDetail(model)"
        >
          <div class="row-image">
            <img 
               v-if="model.images && model.images.find((i:any) => i.is_thumbnail)" 
               :src="`/storage/${model.images.find((i:any) => i.is_thumbnail).file_path}`" 
               alt="" 
            />
            <img 
               v-else-if="model.images && model.images.length > 0" 
               :src="`/storage/${model.images[0].file_path}`" 
               alt="" 
            />
            <img 
               v-else
               :src="`/storage/${model.file_path.replace('.glb', '.png')}`" 
               onerror="this.style.display='none'" 
               alt="" 
            />
            
            <!-- Fallback to model-viewer thumbnail logic if real thumb exists -->
            <ClientOnly v-if="!model.images || model.images.length === 0">
               <model-viewer 
                :src="`/storage/${model.file_path}`"
                disable-zoom
                interaction-prompt="none"
                auto-rotate
                class="row-viewer"
              ></model-viewer>
            </ClientOnly>
          </div>
          <div class="row-info">
            <h3>{{ model.name }}</h3>
            <p>{{ model.description }}</p>
          </div>
          <div class="row-meta">
            <span class="category-badge" v-if="model.category">{{ model.category }}</span>
            <span class="status-dot" :class="model.status"></span>
          </div>
          <div class="row-price">
            {{ formatPrice(model.price, model.currency) }}
          </div>
          <div class="row-action">
            <button class="btn-view">Voir</button>
          </div>
        </div>
      </div>
    </main>

    <!-- Product Detail Modal (Copied/Adapted from Grid) -->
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

const { t } = useI18n()
const toast = useToast()

const selectedCollection = ref<number | null>(null)
const selectedModel = ref<any>(null)
const showContactForm = ref(false)
const submitting = ref(false)
const currentSlide = ref(0)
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
  let models = props.showroom.models
  if (selectedCollection.value !== null) {
    models = models.filter((m: any) => m.collection_id === selectedCollection.value)
  }
  return models
})

// Modal Logic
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

const formatPrice = (price: any, currency: string) => {
  if (!price) return '-'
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
  
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {
    // Silent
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
.showroom-wrapper-list {
  display: flex;
  min-height: 100vh;
  background: #f8fafc;
  color: #1e293b;
  font-family: 'Inter', sans-serif;
}

.sidebar {
  width: 300px;
  background: white;
  border-right: 1px solid #e2e8f0;
  padding: 40px 30px;
  display: flex;
  flex-direction: column;
  position: fixed;
  height: 100vh;
}

.brand { margin-bottom: 40px; }
.logo { width: 60px; height: 60px; border-radius: 12px; margin-bottom: 20px; }
.brand h1 { font-size: 24px; font-weight: 700; margin: 0 0 8px 0; }
.brand p { color: #64748b; font-size: 14px; }

.collections-nav h3 {
  font-size: 12px;
  text-transform: uppercase;
  color: #94a3b8;
  letter-spacing: 1px;
  margin-bottom: 16px;
}

.nav-item {
  display: block;
  width: 100%;
  text-align: left;
  padding: 10px 16px;
  margin-bottom: 4px;
  border-radius: 8px;
  border: none;
  background: transparent;
  color: #475569;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.2s;
}

.nav-item:hover { background: #f1f5f9; }
.nav-item.active { background: var(--theme-color); color: white; }

.sidebar-footer { margin-top: auto; font-size: 12px; color: #cbd5e1; }

.list-content {
  flex: 1;
  margin-left: 300px;
  padding: 40px 60px;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40px;
}

.count { color: #64748b; font-weight: 500; }

.products-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.product-row {
  display: flex;
  align-items: center;
  background: white;
  padding: 16px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  gap: 24px;
  transition: all 0.2s;
  cursor: pointer;
}

.product-row:hover {
  transform: translateX(4px);
  border-color: var(--theme-color);
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.row-image {
  width: 80px;
  height: 80px;
  background: #f1f5f9;
  border-radius: 8px;
  overflow: hidden;
  flex-shrink: 0;
}

.row-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.row-viewer { width: 100%; height: 100%; }

.row-info { flex: 2; }
.row-info h3 { margin: 0 0 4px 0; font-size: 16px; }
.row-info p { margin: 0; color: #64748b; font-size: 14px; }

.row-meta { flex: 1; display: flex; gap: 8px; align-items: center; }
.category-badge {
  background: #f1f5f9;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  color: #475569;
}

.row-price {
  flex: 1;
  font-weight: 700;
  color: #1e293b;
  text-align: right;
}

.btn-view {
  padding: 8px 16px;
  border: 1px solid #e2e8f0;
  background: white;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
}

@media (max-width: 900px) {
  .showroom-wrapper-list { flex-direction: column; }
  .sidebar { width: 100%; height: auto; position: relative; border-right: none; border-bottom: 1px solid #e2e8f0; padding: 15px 20px; }
  .list-content { margin-left: 0; padding: 16px; padding-bottom: 80px; }
  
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
    /* Use dynamic viewport height - safe area */
    max-height: calc(85vh - env(safe-area-inset-bottom));
    border-radius: 24px 24px 0 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 -10px 40px rgba(0,0,0,0.3);
    animation: slideUp 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
    /* Ensure no fixed height forces white space */
    min-height: auto;
    background: white;
    margin-bottom: 0;
  }

  @keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
  }

  .detail-viewer {
    width: 100%;
    height: 35vh; /* Fixed height for image area */
    min-height: 250px;
    background: #f1f5f9;
    flex-shrink: 0;
    position: relative;
  }

  .detail-content {
    /* Let content define height naturally, but allow scrolling if too tall */
    flex: 1 1 auto;
    overflow-y: auto;
    padding: 24px 24px 40px; /* Extra padding bottom for safe scroll */
    background: white;
  }

  .btn-close {
    top: 15px;
    right: 15px;
    background: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    width: 36px;
    height: 36px;
    color: #1e293b;
    border: 1px solid rgba(0,0,0,0.05);
  }
}

/* Modal Styles */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(5px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  animation: fadeIn 0.2s ease;
}

.detail-modal {
  background: white;
  border-radius: 24px;
  width: 95%;
  max-width: 1100px;
  height: 85vh;
  display: grid;
  grid-template-columns: 1.2fr 1fr; /* More space for viewer on desktop */
  overflow: hidden;
  box-shadow: 0 20px 50px rgba(0,0,0,0.3);
  position: relative;
}

.btn-close {
  position: absolute;
  top: 20px;
  right: 20px;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: rgba(0,0,0,0.1);
  color: #1e293b;
  font-size: 24px;
  cursor: pointer;
  z-index: 20;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}

.btn-close:hover { background: rgba(0,0,0,0.2); }

/* Detail Viewer (Left Side) */
.detail-viewer {
  background: #f1f5f9;
  position: relative;
  height: 100%;
}

.detail-viewer model-viewer {
  width: 100%;
  height: 100%;
}

/* Carousel */
.media-carousel {
  position: relative;
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.slide-container {
  display: flex;
  width: 100%;
  height: 100%;
  transition: transform 0.3s ease-in-out;
}

.slide-item {
  width: 100%;
  height: 100%;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}

.slide-image {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.slide-item model-viewer {
  width: 100%;
  height: 100%;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.8);
  border: none;
  font-size: 24px;
  cursor: pointer;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #1e293b;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.nav-btn.prev { left: 20px; }
.nav-btn.next { right: 20px; }

.carousel-dots {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 8px;
  z-index: 10;
}

.dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.2);
  cursor: pointer;
  transition: all 0.2s;
}

.dot.active {
  background: var(--theme-color);
  transform: scale(1.2);
}

/* Detail Content (Right Side) */
.detail-content {
  padding: 40px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.detail-header h2 {
  font-size: 28px;
  margin: 0 0 8px 0;
  color: #1e293b;
}

.price-big {
  font-size: 24px;
  font-weight: 700;
  color: #1e293b;
}

.detail-meta {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.status-badge {
  background: #f1f5f9;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 13px;
  color: #475569;
}

.detail-desc {
  color: #64748b;
  line-height: 1.6;
}

.specs-table {
  width: 100%;
  border-collapse: collapse;
}

.specs-table td {
  padding: 12px 0;
  border-bottom: 1px solid #e2e8f0;
  font-size: 14px;
}

.spec-key { color: #64748b; width: 40%; }
.spec-value { color: #1e293b; font-weight: 500; text-align: right; }

/* Contact Form */
.contact-form {
  background: #f8fafc;
  padding: 24px;
  border-radius: 16px;
  margin-top: 20px;
}

.form-row { display: flex; gap: 12px; margin-bottom: 12px; }

.contact-form input, .contact-form textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: white;
  font-family: inherit;
  color: #1e293b;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 12px;
}

.btn-cancel {
  padding: 8px 16px;
  background: transparent;
  border: none;
  color: #64748b;
  cursor: pointer;
}

.btn-submit {
  padding: 8px 24px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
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
</style>
