<script setup lang="ts">
import { useI18n } from 'vue-i18n'
import ShowroomIntro from '~/components/showroom/ShowroomIntro.vue'

const route = useRoute()
const token = route.params.token as string
const toast = useToast()
const { locale } = useI18n()

// Auto-detect language: French if browser is French, otherwise English
const detectLanguage = () => {
  const browserLang = navigator.language || (navigator as any).userLanguage || 'en'
  locale.value = browserLang.startsWith('fr') ? 'fr' : 'en'
}

const showroom = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)
const requiresPassword = ref(false)
const passwordInput = ref('')
const verifying = ref(false)
const companyPreview = ref<any>(null)
const showIntro = ref(false)

// State for actual showroom (same as [slug].vue)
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
  // Detect browser language
  detectLanguage()

  try {
    const data = await $fetch(`/api/showroom/private/${token}`)

    if ((data as any).requires_password) {
      requiresPassword.value = true
      companyPreview.value = (data as any).company
    } else {
      showroom.value = data
      // Check for intro
      if (showroom.value?.company?.showroom_intro_enabled) {
        showIntro.value = true
      }
    }
  } catch (e: any) {
    error.value = e.statusCode === 404 ? 'Showroom not found' : 'An error occurred'
  } finally {
    loading.value = false
  }
})

const themeColor = computed(() => {
  if (showroom.value?.company?.theme_color) return showroom.value.company.theme_color
  if (companyPreview.value?.theme_color) return companyPreview.value.theme_color
  return '#6366f1'
})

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

const verifyPassword = async () => {
  if (!passwordInput.value) {
    toast.warning('Veuillez entrer le mot de passe')
    return
  }

  verifying.value = true
  try {
    const data = await $fetch(`/api/showroom/private/${token}/verify`, {
      method: 'POST',
      body: { password: passwordInput.value }
    })

    showroom.value = data
    requiresPassword.value = false

    // Check for intro after password verification
    if ((data as any)?.company?.showroom_intro_enabled) {
      showIntro.value = true
    }

    // Store access in sessionStorage
    sessionStorage.setItem(`showroom_access_${token}`, 'true')
  } catch (e: any) {
    toast.error(e.data?.error || 'Mot de passe incorrect')
  } finally {
    verifying.value = false
  }
}

const openDetail = async (model: any) => {
  selectedModel.value = model
  showContactForm.value = false
  
  try {
    await $fetch(`/api/track/${model.id}`, { method: 'POST' })
  } catch (e) {}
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
    await $fetch(`/api/showroom/private/${token}/contact`, {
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

    <!-- Password Gate -->
    <div v-else-if="requiresPassword" class="password-gate">
      <div class="gate-card">
        <div class="gate-header">
          <img 
            v-if="companyPreview?.logo" 
            :src="`/storage/${companyPreview.logo}`" 
            class="gate-logo" 
            alt="Logo"
          />
          <div v-else class="gate-logo-placeholder">
            {{ companyPreview?.name?.charAt(0) || '🔒' }}
          </div>
          <h1>{{ companyPreview?.name || 'Showroom Privé' }}</h1>
          <p>Ce showroom est protégé par mot de passe</p>
        </div>
        
        <form @submit.prevent="verifyPassword" class="gate-form">
          <div class="input-group">
            <input 
              v-model="passwordInput"
              type="password"
              placeholder="Entrez le mot de passe"
              autofocus
            />
          </div>
          <button type="submit" :disabled="verifying" class="btn-unlock">
            {{ verifying ? '⏳ Vérification...' : '🔓 Accéder au showroom' }}
          </button>
        </form>
        
        <p class="gate-hint">
          Demandez le mot de passe au propriétaire du showroom
        </p>
      </div>
    </div>

    <!-- Intro Animation -->
    <ShowroomIntro
      v-if="showIntro && showroom"
      :showroom="showroom"
      @complete="showIntro = false"
    />

    <!-- Showroom Content (same as [slug].vue but with private token) -->
    <div v-else-if="showroom" class="showroom-content">
      <!-- Header -->
      <header 
        class="showroom-header"
        :class="{ 'has-banner': showroom.company.banner && showroom.company.plan !== 'free' }"
      >
        <div 
          v-if="showroom.company.banner && showroom.company.plan !== 'free'" 
          class="header-banner-bg"
          :style="{ backgroundImage: `url(/storage/${showroom.company.banner})` }"
        ></div>
        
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
        
        <!-- Private badge -->
        <div class="private-badge">
          🔒 Accès Privé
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
                ar-modes="scene-viewer quick-look webxr"
                :ar-scale="selectedModel.ar_scale_locked ? 'fixed' : 'auto'"
                interaction-prompt="auto"
                camera-orbit="30deg 75deg 150%"
                shadow-intensity="0.8"
                exposure="1"
              >
                <button slot="ar-button" class="ar-button">
                  🧊 Voir en Réalité Augmentée
                </button>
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
            
            <!-- Question Form Toggle -->
            <button v-if="!showContactForm" @click="showContactForm = true" class="btn-contact">
              ❓ Poser une question
            </button>
            
            <!-- Question Form -->
            <div v-else class="contact-form">
              <h3>Votre question</h3>
              <div class="form-row">
                <input v-model="contactForm.name" placeholder="Votre nom *" required />
                <input v-model="contactForm.email" type="email" placeholder="Email *" required />
              </div>
              <textarea v-model="contactForm.message" rows="4" placeholder="Votre question sur ce produit..." required></textarea>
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
        <p>Propulsé par <strong>ARVISO</strong></p>
      </footer>
    </div>
  </div>
</template>

<style scoped>
/* Inherit all styles from [slug].vue + password gate styles */
.showroom-page {
  min-height: 100vh;
  background: #0f172a; 
  color: #f8fafc;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  overflow-x: hidden;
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
  border: 3px solid rgba(255,255,255,0.1);
  border-top-color: var(--theme-color);
  border-radius: 50%;
  animation: spin 0.8s ease-in-out infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-state h1 { font-size: 48px; margin: 0; }

.btn-home {
  padding: 12px 28px;
  background: var(--theme-color);
  color: white;
  text-decoration: none;
  border-radius: 50px;
  font-weight: 500;
}

/* Password Gate */
.password-gate {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: radial-gradient(ellipse at center, rgba(99, 102, 241, 0.15), transparent 70%),
              linear-gradient(180deg, #0f172a, #1e293b);
}

.gate-card {
  background: rgba(30, 41, 59, 0.8);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 24px;
  padding: 48px;
  max-width: 400px;
  width: 100%;
  text-align: center;
  backdrop-filter: blur(20px);
}

.gate-header {
  margin-bottom: 32px;
}

.gate-logo {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border-radius: 20px;
  background: white;
  padding: 10px;
  margin-bottom: 20px;
}

.gate-logo-placeholder {
  width: 80px;
  height: 80px;
  margin: 0 auto 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  font-weight: 700;
  background: var(--theme-color);
  color: white;
  border-radius: 20px;
}

.gate-header h1 {
  margin: 0 0 8px;
  font-size: 24px;
  font-weight: 700;
}

.gate-header p {
  margin: 0;
  color: #94a3b8;
  font-size: 14px;
}

.gate-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.input-group input {
  width: 100%;
  padding: 16px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  color: white;
  font-size: 16px;
  text-align: center;
}

.input-group input:focus {
  outline: none;
  border-color: var(--theme-color);
  background: rgba(255,255,255,0.08);
}

.btn-unlock {
  padding: 16px 32px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-unlock:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
}

.btn-unlock:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

.gate-hint {
  margin-top: 24px;
  color: #64748b;
  font-size: 12px;
}

/* Private Badge */
.private-badge {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(99, 102, 241, 0.2);
  border: 1px solid rgba(99, 102, 241, 0.5);
  color: #a5b4fc;
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}

/* Showroom Header (copied from [slug].vue) */
.showroom-header {
  position: relative;
  z-index: 10;
  padding: 60px 20px 40px;
  background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 40%),
              linear-gradient(to bottom, #0f172a, rgba(15, 23, 42, 0.9));
  border-bottom: 1px solid rgba(255,255,255,0.05);
  text-align: center;
}

.showroom-header.has-banner { min-height: 200px; }

.header-banner-bg {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  opacity: 0.15;
  filter: grayscale(30%);
  z-index: 0;
}

.company-info {
  position: relative;
  z-index: 1;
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
}

.company-text h1 {
  margin: 0 0 8px;
  font-size: 32px;
  font-weight: 700;
}

.company-text p {
  margin: 0;
  color: #94a3b8;
  font-size: 16px;
}

/* Main content (simplified from [slug].vue) */
.showroom-main {
  max-width: 1400px;
  margin: 0 auto;
  padding: 40px 20px 80px;
}

.collection-tabs {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 40px;
}

.tab-btn {
  padding: 10px 24px;
  border-radius: 50px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(30, 41, 59, 0.8);
  color: #94a3b8;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s;
}

.tab-btn:hover { background: rgba(255,255,255,0.1); color: white; }
.tab-btn.active {
  background: var(--tab-color, var(--theme-color));
  border-color: transparent;
  color: white;
}

.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 30px;
}

.model-card {
  background: #1e293b;
  border-radius: 24px;
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
  cursor: pointer;
  border: 1px solid rgba(255,255,255,0.05);
}

.model-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.model-card.featured { border-color: var(--theme-color); }

.model-preview {
  height: 280px;
  background: radial-gradient(circle at center, #334155, #1e293b);
}

.grid-viewer {
  width: 100%;
  height: 100%;
  pointer-events: none;
  --poster-color: transparent;
}

.model-info { padding: 24px; }
.model-info h3 { margin: 0 0 10px; font-size: 18px; font-weight: 600; }
.model-info p { margin: 0 0 12px; color: #94a3b8; font-size: 14px; }

.model-meta { display: flex; gap: 8px; }
.price-tag {
  background: rgba(16, 185, 129, 0.1);
  color: #34d399;
  padding: 6px 14px;
  border-radius: 8px;
  font-weight: 600;
}
.category-tag {
  color: #94a3b8;
  font-size: 13px;
  background: rgba(255,255,255,0.05);
  padding: 6px 12px;
  border-radius: 8px;
}

.featured-badge {
  display: inline-block;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  margin-bottom: 8px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #64748b;
}

/* Modal (simplified) */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.95);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.detail-modal {
  background: #1e293b;
  border-radius: 24px;
  width: 95%;
  max-width: 900px;
  max-height: 85vh;
  display: grid;
  grid-template-columns: 1fr 1fr;
  overflow: hidden;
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
}

.detail-viewer {
  background: radial-gradient(circle at center, #475569, #1e293b);
  min-height: 400px;
}

.detail-viewer model-viewer {
  width: 100%;
  height: 100%;
}

.ar-button {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  padding: 16px 32px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 16px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
}

.detail-content {
  padding: 40px;
  overflow-y: auto;
}

.detail-header h2 { font-size: 28px; margin: 0; }
.price-big {
  font-size: 24px;
  font-weight: 700;
  color: #34d399;
}

.detail-meta {
  display: flex;
  gap: 12px;
  margin: 16px 0;
}

.detail-desc {
  color: #94a3b8;
  line-height: 1.6;
}

.btn-contact {
  width: 100%;
  padding: 16px;
  background: var(--theme-color);
  color: white;
  border: none;
  border-radius: 16px;
  font-weight: 600;
  cursor: pointer;
  margin-top: auto;
}

.contact-form {
  background: rgba(0,0,0,0.2);
  padding: 20px;
  border-radius: 16px;
}

.contact-form h3 { margin: 0 0 16px; font-size: 16px; }

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 12px;
}

.contact-form input,
.contact-form textarea {
  width: 100%;
  padding: 12px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 10px;
  color: white;
  font-family: inherit;
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 16px;
}

.btn-cancel {
  flex: 1;
  padding: 12px;
  background: transparent;
  border: 1px solid rgba(255,255,255,0.2);
  color: #94a3b8;
  border-radius: 10px;
  cursor: pointer;
}

.btn-submit {
  flex: 1;
  padding: 12px;
  background: var(--theme-color);
  border: none;
  color: white;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
}

.showroom-footer {
  text-align: center;
  padding: 80px 20px 40px;
  color: #64748b;
  font-size: 14px;
}

@media (max-width: 900px) {
  .detail-modal {
    grid-template-columns: 1fr;
    grid-template-rows: 45vh 1fr;
    height: 100vh;
    max-height: 100vh;
    border-radius: 0;
  }
  
  .detail-viewer { height: 100%; min-height: unset; }
  .detail-content { padding: 24px; }
}
</style>
