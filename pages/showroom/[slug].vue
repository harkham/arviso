<script setup lang="ts">
const route = useRoute()
const slug = route.params.slug as string
const toast = useToast()

const showroom = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)
const selectedModel = ref<any>(null)
const selectedCollection = ref<number | null>(null)
const showContactForm = ref(false)
const submitting = ref(false)
const contactForm = ref({
  name: '',
  email: '',
  phone: '',
  company: '',
  message: ''
})

onMounted(async () => {
  try {
    const data = await $fetch(`/api/showroom/${slug}`)
    showroom.value = data
  } catch (e: any) {
    error.value = e.statusCode === 404 ? 'Showroom not found' : 'An error occurred'
  } finally {
    loading.value = false
  }
})

const themeColor = computed(() => showroom.value?.company?.theme_color || '#6366f1')

const filteredModels = computed(() => {
  if (!showroom.value?.models) return []
  if (selectedCollection.value === null) return showroom.value.models
  return showroom.value.models.filter((m: any) => m.collection_id === selectedCollection.value)
})

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency || 'EUR' }).format(price)
}

const statusLabels: Record<string, string> = {
  available: '✅ Disponible',
  out_of_stock: '❌ Rupture de stock',
  coming_soon: '🔜 Bientôt disponible',
  discontinued: '⛔ Arrêté'
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  showContactForm.value = false
  
  // Track view
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {
    // Silent fail for analytics
  }
}

const closeDetail = () => {
  selectedModel.value = null
  showContactForm.value = false
}

const submitContact = async () => {
  if (!contactForm.value.name || !contactForm.value.email) {
    toast.warning('Veuillez remplir votre nom et email')
    return
  }
  
  submitting.value = true
  try {
    await $fetch(`/api/showroom/${slug}/contact`, {
      method: 'POST',
      body: {
        ...contactForm.value,
        model_id: selectedModel.value?.id
      }
    })
    
    toast.success('Votre demande a été envoyée !')
    showContactForm.value = false
    contactForm.value = { name: '', email: '', phone: '', company: '', message: '' }
  } catch (e) {
    toast.error('Erreur lors de l\'envoi')
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <div class="showroom-page" :style="{ '--theme-color': themeColor }">
    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Loading showroom...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <h1>😕</h1>
      <p>{{ error }}</p>
      <NuxtLink to="/" class="btn-home">Go Home</NuxtLink>
    </div>

    <!-- Showroom Content -->
    <div v-else-if="showroom" class="showroom-content">
      <!-- Header -->
      <header class="showroom-header">
        <div class="company-info">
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
      </header>

      <!-- Models Grid -->
      <main class="showroom-main">
        <!-- Collection Filter Tabs -->
        <div v-if="showroom.collections && showroom.collections.length > 0" class="collection-tabs">
          <button 
            class="tab-btn" 
            :class="{ active: selectedCollection === null }" 
            @click="selectedCollection = null"
          >
            Tous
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
          <p>No models available yet.</p>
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
              <ClientOnly>
                <model-viewer 
                  :src="`/storage/${model.file_path}`"
                  camera-orbit="45deg 55deg 2.5m"
                  camera-controls
                  auto-rotate
                  loading="lazy"
                ></model-viewer>
              </ClientOnly>
            </div>
            <div class="model-info">
              <span v-if="model.visibility === 'featured'" class="featured-badge">⭐ Featured</span>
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
            <ClientOnly>
              <model-viewer 
                :src="`/storage/${selectedModel.file_path}`"
                camera-controls
                auto-rotate
                ar
                ar-modes="webxr scene-viewer quick-look"
              >
                <button slot="ar-button" class="ar-button">📱 View in AR</button>
              </model-viewer>
            </ClientOnly>
          </div>
          
          <div class="detail-content">
            <div class="detail-header">
              <div>
                <span v-if="selectedModel.visibility === 'featured'" class="featured-badge">⭐ Featured</span>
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
              <h3>Caractéristiques</h3>
              <table class="specs-table">
                <tr v-for="(value, key) in selectedModel.specifications" :key="key">
                  <td class="spec-key">{{ key }}</td>
                  <td class="spec-value">{{ value }}</td>
                </tr>
              </table>
            </div>
            
            <!-- Contact Form Toggle -->
            <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact">
              📧 Demander un devis
            </button>
            
            <!-- Contact Form -->
            <div v-else class="contact-form">
              <h3>Demande de devis</h3>
              <div class="form-row">
                <input v-model="contactForm.name" placeholder="Votre nom *" required />
                <input v-model="contactForm.email" type="email" placeholder="Email *" required />
              </div>
              <div class="form-row">
                <input v-model="contactForm.phone" placeholder="Téléphone" />
                <input v-model="contactForm.company" placeholder="Société" />
              </div>
              <textarea v-model="contactForm.message" rows="3" placeholder="Votre message..."></textarea>
              <div class="form-actions">
                <button type="button" @click="showContactForm = false" class="btn-cancel">Annuler</button>
                <button @click="submitContact" :disabled="submitting" class="btn-submit">
                  {{ submitting ? 'Envoi...' : 'Envoyer' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <footer class="showroom-footer">
        <p>Powered by <strong>ARVISO</strong></p>
      </footer>
    </div>
  </div>
</template>

<style scoped>
.showroom-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
  color: white;
}

.loading-state, .error-state {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 20px;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 4px solid rgba(255,255,255,0.1);
  border-top-color: var(--theme-color);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-state h1 {
  font-size: 64px;
  margin: 0;
}

.btn-home {
  padding: 12px 24px;
  background: var(--theme-color);
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: 600;
}

/* Header */
.showroom-header {
  padding: 30px 20px;
  background: rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

.company-info {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 20px;
}

.company-logo {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border-radius: 16px;
  background: rgba(255,255,255,0.1);
}

.company-logo-placeholder {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 36px;
  font-weight: bold;
  background: var(--theme-color);
  border-radius: 16px;
}

.company-text h1 {
  margin: 0 0 5px 0;
  font-size: 28px;
}

.company-text p {
  margin: 0;
  color: rgba(255,255,255,0.7);
  font-size: 14px;
}

/* Main Content */
.showroom-main {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
}

.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 25px;
}

.model-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 20px;
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
  cursor: pointer;
}

.model-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.model-card.featured {
  border-color: var(--theme-color);
  box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
}

.model-preview {
  height: 250px;
  background: rgba(0,0,0,0.3);
}

.model-preview model-viewer {
  width: 100%;
  height: 100%;
  --poster-color: transparent;
}

.model-info {
  padding: 20px;
}

.model-meta {
  display: flex;
  gap: 8px;
  margin-top: 10px;
  flex-wrap: wrap;
}

.featured-badge {
  display: inline-block;
  padding: 4px 10px;
  background: var(--theme-color);
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 8px;
}

.price-tag {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 600;
}

.category-tag {
  background: rgba(99, 102, 241, 0.2);
  color: var(--theme-color);
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 13px;
}

.model-info h3 {
  margin: 0 0 8px 0;
  font-size: 18px;
}

.model-info p {
  margin: 0;
  color: rgba(255,255,255,0.6);
  font-size: 14px;
}

/* Detail Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.9);
  backdrop-filter: blur(10px);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.detail-modal {
  background: #1a1a2e;
  border-radius: 24px;
  max-width: 900px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  display: grid;
  grid-template-columns: 1fr 1fr;
}

.btn-close {
  position: absolute;
  top: 16px;
  right: 16px;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: rgba(255,255,255,0.1);
  color: white;
  font-size: 20px;
  cursor: pointer;
  z-index: 10;
}

.detail-viewer {
  height: 400px;
  background: rgba(0,0,0,0.3);
  border-radius: 24px 0 0 24px;
}

.detail-viewer model-viewer {
  width: 100%;
  height: 100%;
}

.ar-button {
  position: absolute;
  bottom: 16px;
  left: 50%;
  transform: translateX(-50%);
  padding: 12px 24px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 25px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.detail-content {
  padding: 30px;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.detail-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 15px;
}

.detail-header h2 {
  margin: 0;
  font-size: 24px;
}

.price-big {
  font-size: 28px;
  font-weight: 700;
  color: #10b981;
}

.detail-meta {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.status-badge {
  padding: 4px 12px;
  background: rgba(255,255,255,0.1);
  border-radius: 20px;
  font-size: 13px;
}

.detail-desc {
  color: rgba(255,255,255,0.7);
  margin: 0;
}

.detail-long-desc {
  color: rgba(255,255,255,0.6);
  font-size: 14px;
  line-height: 1.6;
  white-space: pre-wrap;
}

.specs-section h3 {
  margin: 0 0 10px 0;
  font-size: 16px;
}

.specs-table {
  width: 100%;
  border-collapse: collapse;
}

.specs-table tr {
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

.specs-table td {
  padding: 10px 0;
}

.spec-key {
  color: rgba(255,255,255,0.5);
  width: 40%;
}

.spec-value {
  color: white;
  font-weight: 500;
}

.btn-contact {
  display: block;
  text-align: center;
  padding: 14px 24px;
  background: var(--theme-color);
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: 600;
  margin-top: auto;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: rgba(255,255,255,0.5);
}

/* Footer */
.showroom-footer {
  text-align: center;
  padding: 30px;
  color: rgba(255,255,255,0.4);
  font-size: 13px;
}

.showroom-footer strong {
  color: var(--theme-color);
}

@media (max-width: 768px) {
  .company-info {
    flex-direction: column;
    text-align: center;
  }
  
  .company-text h1 {
    font-size: 22px;
  }
  
  .models-grid {
    grid-template-columns: 1fr;
  }
  
  .detail-modal {
    grid-template-columns: 1fr;
  }
  
  .detail-viewer {
    border-radius: 24px 24px 0 0;
    height: 300px;
  }
  
  .detail-header {
    flex-direction: column;
  }
}

/* Collection Tabs */
.collection-tabs {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 30px;
}

.tab-btn {
  padding: 10px 20px;
  border-radius: 25px;
  border: 1px solid rgba(255,255,255,0.2);
  background: rgba(255,255,255,0.05);
  color: rgba(255,255,255,0.7);
  cursor: pointer;
  transition: all 0.3s;
}

.tab-btn:hover {
  background: rgba(255,255,255,0.1);
}

.tab-btn.active {
  background: var(--tab-color, var(--theme-color));
  border-color: var(--tab-color, var(--theme-color));
  color: white;
}

/* Contact Form */
.contact-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  background: rgba(0,0,0,0.2);
  padding: 20px;
  border-radius: 12px;
}

.contact-form h3 {
  margin: 0 0 10px 0;
  font-size: 16px;
}

.contact-form .form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}

.contact-form input,
.contact-form textarea {
  padding: 12px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(0,0,0,0.3);
  color: white;
  font-size: 14px;
}

.contact-form textarea {
  resize: vertical;
  min-height: 80px;
}

.form-actions {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.btn-cancel {
  padding: 10px 20px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.2);
  background: transparent;
  color: white;
  cursor: pointer;
}

.btn-submit {
  padding: 10px 20px;
  border-radius: 8px;
  border: none;
  background: var(--theme-color);
  color: white;
  cursor: pointer;
  font-weight: 600;
}

.btn-submit:disabled {
  opacity: 0.5;
}

@media (max-width: 600px) {
  .contact-form .form-row {
    grid-template-columns: 1fr;
  }
}
</style>

