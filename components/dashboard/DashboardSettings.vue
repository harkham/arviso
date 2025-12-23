<template>
  <div class="tab-content">
    <!-- Company Info -->
    <div class="dashboard-card">
      <h2>🏢 {{ $t('dashboard.company.title') }}</h2>
      <form @submit.prevent="updateProfile" class="company-form">
        <div class="company-layout">
          <!-- Logo Section -->
          <div class="logo-section">
            <div class="logo-container">
              <img v-if="localCompanyForm.company_logo" :src="`/storage/${localCompanyForm.company_logo}`" class="logo-preview" alt="Logo" />
              <div v-else class="logo-placeholder">
                <span class="logo-icon">🏢</span>
              </div>
            </div>
            <label class="logo-upload-btn">
              <input type="file" @change="handleLogoChange" accept="image/*" hidden />
              {{ logoFile ? logoFile.name : '📷 ' + $t('dashboard.company.logoChange') }}
            </label>
          </div>
          
          <!-- Form Fields -->
          <div class="fields-section">
            <div class="form-group">
              <label>{{ $t('dashboard.company.nameLabel') }}</label>
              <input v-model="localCompanyForm.company_name" :placeholder="$t('dashboard.company.namePlaceholder')" />
            </div>
            <div class="form-group">
              <label>{{ $t('dashboard.company.description') }}</label>
              <textarea v-model="localCompanyForm.company_description" rows="3" :placeholder="$t('dashboard.company.description') + '...'"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">💾 {{ $t('dashboard.company.save') }}</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Custom Domain Section (Enterprise Only) -->
    <div v-if="user?.plan === 'enterprise'" class="dashboard-card enterprise-section">
      <h2>🌐 {{ $t('dashboard.customDomain.title') }} <span class="enterprise-badge">Enterprise</span></h2>
      <p class="section-desc">{{ $t('dashboard.customDomain.description') }}</p>
      
      <!-- Current Status -->
      <div v-if="customDomain.request" class="domain-status">
        <div class="domain-status-card" :class="customDomain.request.status">
          <div class="domain-info">
            <span class="domain-url">{{ customDomain.request.domain }}</span>
            <span class="domain-badge" :class="customDomain.request.status">
              {{ customDomain.request.status === 'pending' ? '⏳ En attente' : 
                 customDomain.request.status === 'active' ? '✅ Actif' : '❌ Rejeté' }}
            </span>
          </div>
          <p class="domain-message" v-if="customDomain.request.message">Note: {{ customDomain.request.message }}</p>
        </div>
      </div>
      
      <!-- Request Form -->
      <div class="domain-form" v-else>
        <div class="form-group">
          <label>{{ $t('dashboard.customDomain.label') }}</label>
          <div class="domain-input-group">
            <input 
              v-model="customDomain.newDomain" 
              placeholder="showroom.mon-entreprise.com" 
              :disabled="customDomain.loading"
            />
            <button 
              @click="submitDomainRequest" 
              :disabled="customDomain.loading || !customDomain.newDomain"
              class="btn btn-primary"
            >
              {{ customDomain.loading ? '...' : $t('dashboard.customDomain.submit') }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Showroom Configuration -->
    <div class="dashboard-card showroom-section">
      <div class="section-header">
        <span class="section-icon">🎨</span>
        <h3>{{ $t('dashboard.showroom.configTitle') }}</h3>
      </div>
      
      <div class="showroom-config-grid">
        <!-- Visibility -->
        <div class="config-col">
          <div class="form-group">
            <label>{{ $t('dashboard.showroom.visibilityLabel') }}</label>
            <select v-model="localShowroomForm.showroom_visibility" class="select-modern">
              <option value="public">🌍 {{ $t('dashboard.showroom.visibility.public') }}</option>
              <option value="private">🔒 {{ $t('dashboard.showroom.visibility.private') }}</option>
              <option value="password">🔑 {{ $t('dashboard.showroom.visibility.password') }}</option>
            </select>
          </div>
          
          <div class="form-group">
            <label class="switch-label">
              <span>{{ $t('dashboard.showroom.enable') }}</span>
              <input type="checkbox" v-model="localShowroomForm.showroom_enabled" class="toggle-switch" />
            </label>
          </div>
          
          <!-- Public URL (for public mode) -->
          <div v-if="localShowroomForm.showroom_visibility === 'public'" class="url-config">
            <div class="form-group">
              <label>{{ $t('dashboard.showroom.urlLabel') }}</label>
              <div class="slug-input-group">
                <span class="slug-prefix">{{ origin }}/showroom/</span>
                <input 
                  v-model="localShowroomForm.showroom_slug" 
                  placeholder="mon-entreprise" 
                  pattern="[a-z0-9-]+"
                  class="slug-input"
                />
              </div>
            </div>
            <div v-if="showroomUrl" class="url-actions">
              <div class="live-url">
                <span class="url-badge public">🌍 {{ $t('dashboard.showroom.visibility.public') }}</span>
                <a :href="showroomUrl" target="_blank" class="url-link">{{ showroomUrl }}</a>
              </div>
              <div class="url-buttons">
                <button type="button" @click="copyShowroomUrl" class="btn-action">
                  📋 {{ $t('dashboard.showroom.copyLink') }}
                </button>
                <button type="button" @click="openShowroomQR" class="btn-action">
                  📱 {{ $t('dashboard.models.qrCode') }}
                </button>
                <a :href="showroomUrl" target="_blank" class="btn-action primary">
                  🔗 {{ $t('dashboard.showroom.open') }}
                </a>
              </div>
            </div>
          </div>
          
          <!-- Private Link (for private/password modes) -->
          <div v-if="localShowroomForm.showroom_visibility !== 'public'" class="private-link-section">
            <div class="private-link-box">
              <div class="link-header">
                <span class="url-badge private">🔒 {{ $t('dashboard.showroom.privateLink') }}</span>
                <span class="link-hint">{{ $t('dashboard.showroom.privateLinkHint') }}</span>
              </div>
              <div v-if="privateShowroomUrl" class="link-row">
                <input type="text" :value="privateShowroomUrl" readonly class="private-link-input" />
                <button type="button" @click="copyPrivateLink" class="btn-copy">
                  📋 {{ $t('dashboard.showroom.copy') }}
                </button>
              </div>
              <p v-else class="link-pending">
                💡 {{ $t('dashboard.showroom.pendingLink') }}
              </p>
            </div>
            
            <!-- Password Input (for password mode) -->
            <div v-if="localShowroomForm.showroom_visibility === 'password'" class="password-section">
              <div class="form-group">
                <label>{{ $t('dashboard.showroom.passwordLabel') }}</label>
                <p class="form-hint">{{ $t('dashboard.showroom.passwordHint') }}</p>
                <input 
                  type="password" 
                  v-model="newShowroomPassword" 
                  :placeholder="$t('dashboard.showroom.newPasswordPlaceholder')"
                  minlength="4"
                  class="password-input"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Theme Section -->
        <div class="dashboard-card showroom-section">
          <div class="section-header">
            <span class="section-icon">🎨</span>
            <h3>{{ $t('dashboard.showroom.appearance') }}</h3>
          </div>
          <div class="theme-config">
            <!-- Theme Selector -->
            <div class="form-group">
              <label>{{ $t('dashboard.showroom.layoutLabel') || 'Mise en page' }}</label>
              <div class="theme-selector">
                <div 
                  class="theme-option" 
                  :class="{ active: localShowroomForm.showroom_theme === 'grid' }"
                  @click="localShowroomForm.showroom_theme = 'grid'"
                >
                  <span class="theme-icon">📦</span>
                  <span class="theme-name">Grille</span>
                  <span class="theme-desc">Classique</span>
                </div>
                <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'hero' }"
                  @click="localShowroomForm.showroom_theme = 'hero'"
                >
                  <span class="theme-icon">✨</span>
                  <span class="theme-name">Vitrine</span>
                  <span class="theme-desc">Star</span>
                </div>
                <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'list' }"
                  @click="localShowroomForm.showroom_theme = 'list'"
                >
                  <span class="theme-icon">📝</span>
                  <span class="theme-name">Liste</span>
                  <span class="theme-desc">B2B</span>
                </div>
                <!-- New Premium Themes -->
                <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'carousel' }"
                  @click="localShowroomForm.showroom_theme = 'carousel'"
                >
                  <span class="theme-icon">🎠</span>
                  <span class="theme-name">Carousel</span>
                  <span class="theme-desc">Slide</span>
                </div>
                <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'immersive' }"
                  @click="localShowroomForm.showroom_theme = 'immersive'"
                >
                  <span class="theme-icon">🏛️</span>
                  <span class="theme-name">Immersif</span>
                  <span class="theme-desc">3D Scene</span>
                </div>
                 <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'technical' }"
                  @click="localShowroomForm.showroom_theme = 'technical'"
                >
                  <span class="theme-icon">🔬</span>
                  <span class="theme-name">Tech</span>
                  <span class="theme-desc">Pro</span>
                </div>
                 <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'storytelling' }"
                  @click="localShowroomForm.showroom_theme = 'storytelling'"
                >
                  <span class="theme-icon">📚</span>
                  <span class="theme-name">Story</span>
                  <span class="theme-desc">Editorial</span>
                </div>
                 <div 
                  class="theme-option"
                  :class="{ active: localShowroomForm.showroom_theme === 'instagram' }"
                  @click="localShowroomForm.showroom_theme = 'instagram'"
                >
                  <span class="theme-icon">📱</span>
                  <span class="theme-name">Insta</span>
                  <span class="theme-desc">Visual</span>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>{{ $t('dashboard.showroom.themeColor') }}</label>
              <div class="color-picker-wrapper">
                <input type="color" v-model="localShowroomForm.theme_color" class="color-input" />
                <span class="color-value">{{ localShowroomForm.theme_color }}</span>
              </div>
            </div>
            
            <div class="form-group">
              <label>{{ $t('dashboard.showroom.bannerLabel') }}</label>
              <div class="banner-upload">
                <div v-if="localShowroomForm.showroom_banner" class="banner-preview">
                  <img :src="`/storage/${localShowroomForm.showroom_banner}`" alt="Banner" />
                  <button type="button" @click="removeBanner" class="btn-remove-banner">✕</button>
                </div>
                <label class="banner-upload-btn">
                  <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                  <span>{{ bannerFile ? bannerFile.name : (localShowroomForm.showroom_banner ? '📷 ' + $t('dashboard.showroom.changeBanner') : '➕ ' + $t('dashboard.showroom.addBanner')) }}</span>
                </label>
                <p class="help-text">JPG, PNG (max 2MB). Ideal: 1200x400px</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="showroom-actions">
        <button @click="updateShowroom" class="btn btn-primary" :disabled="showroomLoading">
          {{ showroomLoading ? '...' : '💾 ' + $t('dashboard.showroom.save') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'
import { useI18n } from 'vue-i18n'
import { useApi } from '~/composables/useApi'

const props = defineProps<{
  user: any
}>()

const emit = defineEmits(['open-qr', 'refresh'])

const { t } = useI18n()
const toast = useToast()
const { fetchUser } = useAuth()

// State
const localCompanyForm = ref({
  company_name: '',
  company_description: '',
  company_logo: ''
})

const localShowroomForm = ref({
  showroom_enabled: false,
  showroom_slug: '',
  showroom_visibility: 'public',
  showroom_private_token: '',
  showroom_password: '', // Never show password
  showroom_theme: 'grid',
  theme_color: '#6366f1',
  showroom_banner: ''
})

const logoFile = ref<File | null>(null)
const bannerFile = ref<File | null>(null)
const newShowroomPassword = ref('')
const showroomLoading = ref(false)

// Custom Domain
const customDomain = ref<{ request: any; newDomain: string; loading: boolean }>({
  request: null,
  newDomain: '',
  loading: false
})

const origin = ref('')

onMounted(async () => {
  origin.value = window.location.origin
  syncLocalForms()
  if (props.user?.plan === 'enterprise') {
    await fetchCustomDomain()
  }
})

// Sync on user change
watch(() => props.user, (newUser) => {
  if (newUser) syncLocalForms()
}, { deep: true })

const syncLocalForms = () => {
  if (!props.user) return
  
  localCompanyForm.value = { 
    company_name: props.user.company_name || '',
    company_description: props.user.company_description || '',
    company_logo: props.user.company_logo || ''
  }
  
  localShowroomForm.value = {
    showroom_enabled: Boolean(props.user.showroom_enabled),
    showroom_slug: props.user.showroom_slug || '',
    showroom_visibility: props.user.showroom_visibility || 'public',
    showroom_private_token: props.user.showroom_private_token || '',
    showroom_password: '', // Never show password
    theme_color: props.user.theme_color || '#6366f1',
    showroom_banner: props.user.showroom_banner || '',
    showroom_theme: props.user.showroom_theme || 'grid'
  }
}

// Computed
const showroomUrl = computed(() => {
  if (localShowroomForm.value.showroom_slug) {
    return `${origin.value}/showroom/${localShowroomForm.value.showroom_slug}`
  }
  return ''
})

const privateShowroomUrl = computed(() => {
  if (!localShowroomForm.value.showroom_private_token) return ''
  return `${origin.value}/presentation/${localShowroomForm.value.showroom_private_token}`
})

// Actions
const handleLogoChange = (e: Event) => {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (file) logoFile.value = file
}

const updateProfile = async () => {
  try {
    const formData = new FormData()
    formData.append('company_name', localCompanyForm.value.company_name || '')
    formData.append('company_description', localCompanyForm.value.company_description || '')
    
    if (logoFile.value) {
      formData.append('company_logo', logoFile.value)
    }

    await useApi('/api/user/profile', {
      method: 'POST',
      body: formData
    })
    
    toast.success(t('dashboard.profile.success'))
    logoFile.value = null
    await fetchUser() // Refresh global user state
    emit('refresh')
  } catch (e: any) {
    toast.error(t('dashboard.profile.error'))
  }
}

// Showroom Actions
const handleBannerChange = (e: Event) => {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (file) bannerFile.value = file
}

const removeBanner = async () => {
  try {
    await useApi('/api/user/profile', {
      method: 'POST',
      body: { showroom_banner: null }
    })
    localShowroomForm.value.showroom_banner = ''
    await fetchUser()
    toast.success(t('dashboard.banner.deleted'))
  } catch (e) {
    toast.error(t('dashboard.banner.deleteError'))
  }
}

const updateShowroom = async () => {
  showroomLoading.value = true
  try {
    const formData = new FormData()
    formData.append('showroom_enabled', localShowroomForm.value.showroom_enabled ? '1' : '0')
    formData.append('showroom_slug', localShowroomForm.value.showroom_slug)
    formData.append('showroom_visibility', localShowroomForm.value.showroom_visibility)
    formData.append('theme_color', localShowroomForm.value.theme_color)
    formData.append('showroom_theme', localShowroomForm.value.showroom_theme)
    
    if (newShowroomPassword.value) {
      formData.append('showroom_password', newShowroomPassword.value)
    }
    
    if (bannerFile.value) {
      formData.append('showroom_banner', bannerFile.value)
    }

    const result = await useApi<any>('/api/user/showroom', {
      method: 'POST',
      body: formData
    })
    
    if (result.private_link) {
      localShowroomForm.value.showroom_private_token = result.private_link.split('/').pop() || ''
    }

    toast.success(t('dashboard.showroom.success'))
    bannerFile.value = null
    newShowroomPassword.value = ''
    await fetchUser()
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.showroom.error'))
  } finally {
    showroomLoading.value = false
  }
}

const copyShowroomUrl = () => {
  if (showroomUrl.value) {
    navigator.clipboard.writeText(showroomUrl.value)
    toast.success('Lien copié !')
  }
}

const copyPrivateLink = () => {
  if (privateShowroomUrl.value) {
    navigator.clipboard.writeText(privateShowroomUrl.value)
    toast.success('Lien privé copié !')
  }
}

const openShowroomQR = () => {
  if (!showroomUrl.value) return
  emit('open-qr', {
    url: showroomUrl.value,
    title: 'Showroom',
    filename: 'qr-showroom'
  })
}

// Custom Domain
const fetchCustomDomain = async () => {
  try {
    const response = await useApi<any>('/api/custom-domain/status')
    if (response.allowed && response.request) {
      customDomain.value.request = response.request
    }
  } catch (e) {
    console.error('Failed to fetch custom domain status', e)
  }
}

const submitDomainRequest = async () => {
  if (!customDomain.value.newDomain) return
  customDomain.value.loading = true
  try {
    const response = await useApi<any>('/api/custom-domain/request', {
      method: 'POST',
      body: { domain: customDomain.value.newDomain }
    })
    customDomain.value.request = response.request
    customDomain.value.newDomain = ''
    toast.success(t('dashboard.customDomain.success'))
  } catch (e: any) {
    toast.error(e.data?.error || t('dashboard.customDomain.error'))
  } finally {
    customDomain.value.loading = false
  }
}
</script>

<style scoped>
/* Copied styles from dashboard/index.vue */
.dashboard-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 30px;
  height: 100%;
}

.dashboard-card h2 {
  font-size: 20px;
  margin-top: 0;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

.company-layout {
  display: flex;
  gap: 30px;
}

.logo-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 150px;
}

.logo-container {
  width: 120px;
  height: 120px;
  border-radius: 20px;
  overflow: hidden;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--glass-border);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
}

.logo-preview {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.logo-icon {
  font-size: 40px;
  opacity: 0.5;
}

.logo-upload-btn {
  font-size: 12px;
  color: var(--primary);
  cursor: pointer;
  text-align: center;
}

.fields-section {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  margin-bottom: 16px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  color: var(--text-muted);
}

.form-group input, 
.form-group textarea, 
.form-group select {
  width: 100%;
  padding: 12px;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  color: white;
  font-family: inherit;
  font-size: 14px;
}

.btn-primary {
  padding: 10px 20px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  align-self: flex-start;
}

.enterprise-section {
  border-color: #f59e0b;
  box-shadow: 0 4px 20px rgba(245, 158, 11, 0.1);
  margin-top: 30px;
}

.enterprise-badge {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 800;
  vertical-align: middle;
  margin-left: 8px;
}

.domain-status-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 16px;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
}

.domain-status-card.active { border-color: #10b981; }
.domain-status-card.rejected { border-color: #ef4444; }

.domain-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.domain-url {
  font-weight: 600;
  font-size: 16px;
}

.domain-badge {
  font-size: 12px;
  padding: 4px 8px;
  border-radius: 20px;
  background: rgba(0, 0, 0, 0.3);
}

.domain-input-group {
  display: flex;
  gap: 10px;
}

/* Showroom Section */
.showroom-section {
  margin-top: 30px;
}

.section-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 24px;
}

.section-icon {
  font-size: 24px;
}

.showroom-config-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
}

.switch-label {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
}

.toggle-switch {
  width: 40px;
  height: 20px;
  appearance: none;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  position: relative;
  transition: all 0.3s;
  cursor: pointer;
}

.toggle-switch:checked {
  background: var(--primary);
}

.toggle-switch::after {
  content: '';
  position: absolute;
  top: 2px;
  left: 2px;
  width: 16px;
  height: 16px;
  background: white;
  border-radius: 50%;
  transition: all 0.3s;
}

.toggle-switch:checked::after {
  transform: translateX(20px);
}

.slug-input-group {
  display: flex;
  align-items: center;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  padding: 0 12px;
}

.slug-prefix {
  color: var(--text-muted);
  font-size: 14px;
  white-space: nowrap;
}

.slug-input {
  border: none !important;
  background: transparent !important;
  padding-left: 0 !important;
}

.url-actions {
  margin-top: 16px;
  background: rgba(255, 255, 255, 0.05);
  padding: 16px;
  border-radius: 12px;
}

.live-url {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
}

.url-badge {
  font-size: 10px;
  padding: 2px 6px;
  border-radius: 4px;
  text-transform: uppercase;
  font-weight: 700;
}

.url-badge.public { background: #10b981; color: white; }
.url-badge.private { background: #f59e0b; color: white; }

.url-link {
  color: var(--primary);
  text-decoration: none;
  font-weight: 500;
  word-break: break-all;
}

.url-buttons {
  display: flex;
  gap: 10px;
}

.btn-action {
  padding: 6px 12px;
  border: 1px solid var(--glass-border);
  background: transparent;
  color: white;
  border-radius: 6px;
  cursor: pointer;
  font-size: 12px;
  text-decoration: none;
}

.btn-action.primary {
  background: var(--primary);
  border-color: var(--primary);
}

.theme-selector {
  display: flex;
  gap: 12px;
  flex-wrap: wrap; 
}

.theme-option {
  flex: 1;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  padding: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  transition: all 0.2s;
}

.theme-option:hover {
  background: rgba(255, 255, 255, 0.05);
}

.theme-option.active {
  background: rgba(99, 102, 241, 0.1);
  border-color: var(--primary);
  box-shadow: 0 0 15px rgba(99, 102, 241, 0.2);
}

.theme-icon {
  font-size: 24px;
}

.theme-name {
  font-weight: 600;
  font-size: 14px;
  color: white;
}

.theme-desc {
  font-size: 10px;
  color: var(--text-muted);
  text-transform: uppercase;
}

.private-link-box {
  background: rgba(245, 158, 11, 0.05);
  border: 1px solid rgba(245, 158, 11, 0.2);
  border-radius: 12px;
  padding: 16px;
  margin-top: 16px;
}

.link-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 12px;
}

.link-row {
  display: flex;
  gap: 8px;
}

.private-link-input {
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid rgba(245, 158, 11, 0.2);
  color: var(--text-muted);
  font-size: 12px;
  padding: 8px;
  border-radius: 6px;
  flex: 1;
}

.btn-copy {
  padding: 0 12px;
  background: rgba(245, 158, 11, 0.2);
  border: none;
  color: #f59e0b;
  border-radius: 6px;
  cursor: pointer;
}

.color-picker-wrapper {
  display: flex;
  align-items: center;
  gap: 12px;
}

.color-input {
  width: 50px !important;
  height: 40px;
  padding: 0 !important;
  border: none !important;
  background: transparent !important;
  cursor: pointer;
}

.banner-upload {
  border: 2px dashed var(--glass-border);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
}

.banner-preview {
  position: relative;
  margin-bottom: 12px;
}

.banner-preview img {
  width: 100%;
  height: 100px;
  object-fit: cover;
  border-radius: 8px;
}

.btn-remove-banner {
  position: absolute;
  top: 5px;
  right: 5px;
  background: rgba(0, 0, 0, 0.5);
  color: white;
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  cursor: pointer;
}

.banner-upload-btn {
  display: inline-block;
  padding: 8px 16px;
  background: var(--glass-border);
  border-radius: 8px;
  cursor: pointer;
  font-size: 12px;
}

.help-text {
  font-size: 10px;
  color: var(--text-muted);
  margin-top: 8px;
}

.showroom-actions {
  margin-top: 30px;
  display: flex;
  justify-content: flex-end;
}

@media (max-width: 768px) {
  .company-layout, .showroom-config-grid {
    flex-direction: column;
  }
}
</style>
