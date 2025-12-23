<template>
  <div class="settings-page">
    <!-- Page Header -->
    <div class="settings-header">
      <div class="header-content">
        <h1>⚙️ {{ $t('dashboard.settings.title') }}</h1>
        <p class="header-subtitle">{{ $t('dashboard.settings.subtitle') }}</p>
      </div>
    </div>

    <!-- Settings Grid -->
    <div class="settings-grid">
      
      <!-- Company Profile Card -->
      <section class="settings-card profile-card">
        <div class="card-header">
          <div class="card-icon gradient-blue">🏢</div>
          <div>
            <h2>{{ $t('dashboard.settings.profile.title') }}</h2>
            <p>{{ $t('dashboard.settings.profile.subtitle') }}</p>
          </div>
        </div>
        
        <form @submit.prevent="updateProfile" class="card-body">
          <div class="profile-layout">
            <!-- Logo Upload -->
            <div class="logo-upload-area">
              <div class="logo-frame" :class="{ 'has-logo': localCompanyForm.company_logo }">
                <img 
                  v-if="localCompanyForm.company_logo" 
                  :src="`/storage/${localCompanyForm.company_logo}`" 
                  alt="Logo"
                  class="logo-image"
                />
                <div v-else class="logo-empty">
                  <span class="empty-icon">📷</span>
                  <span class="empty-text">{{ $t('dashboard.settings.profile.yourLogo') }}</span>
                </div>
                <label class="logo-overlay">
                  <input type="file" @change="handleLogoChange" accept="image/*" hidden />
                  <span class="overlay-content">
                    <span class="overlay-icon">📷</span>
                    <span>{{ logoFile ? logoFile.name : $t('dashboard.settings.profile.logoChange') }}</span>
                  </span>
                </label>
              </div>
              <p class="upload-hint">{{ $t('dashboard.settings.profile.logoHint') }}</p>
            </div>

            <!-- Form Fields -->
            <div class="profile-fields">
              <div class="input-group">
                <label>{{ $t('dashboard.settings.profile.companyName') }}</label>
                <input 
                  v-model="localCompanyForm.company_name" 
                  type="text"
                  :placeholder="$t('dashboard.settings.profile.companyNamePlaceholder')"
                  class="input-modern"
                />
              </div>
              
              <div class="input-group">
                <label>{{ $t('dashboard.settings.profile.description') }} <span class="optional">({{ $t('dashboard.settings.profile.optional') }})</span></label>
                <textarea 
                  v-model="localCompanyForm.company_description" 
                  rows="4"
                  :placeholder="$t('dashboard.settings.profile.descriptionPlaceholder')"
                  class="input-modern textarea"
                ></textarea>
              </div>
            </div>
          </div>
          
          <div class="card-actions">
            <button type="submit" class="btn-save">
              <span class="btn-icon">💾</span>
              {{ $t('dashboard.settings.profile.saveProfile') }}
            </button>
          </div>
        </form>
      </section>

      <!-- Showroom Configuration Card -->
      <section class="settings-card showroom-card">
        <div class="card-header">
          <div class="card-icon gradient-purple">🎨</div>
          <div>
            <h2>{{ $t('dashboard.settings.showroom.title') }}</h2>
            <p>{{ $t('dashboard.settings.showroom.subtitle') }}</p>
          </div>
          <div class="toggle-wrapper">
            <span class="toggle-label">{{ localShowroomForm.showroom_enabled ? $t('dashboard.settings.showroom.active') : $t('dashboard.settings.showroom.inactive') }}</span>
            <label class="modern-toggle">
              <input type="checkbox" v-model="localShowroomForm.showroom_enabled" />
              <span class="toggle-track"></span>
            </label>
          </div>
        </div>
        
        <div class="card-body" :class="{ 'disabled-section': !localShowroomForm.showroom_enabled }">
          <!-- Status Banner -->
          <div class="status-banner" :class="localShowroomForm.showroom_enabled ? 'active' : 'inactive'">
            <span class="status-icon">{{ localShowroomForm.showroom_enabled ? '✅' : '🌙' }}</span>
            <span class="status-text">
              {{ localShowroomForm.showroom_enabled 
                ? $t('dashboard.settings.showroom.statusActive') 
                : $t('dashboard.settings.showroom.statusInactive') }}
            </span>
          </div>

          <!-- URL & Visibility Section -->
          <div class="config-section">
            <h3 class="section-title">🔗 {{ $t('dashboard.settings.showroom.accessSection') }}</h3>
            
            <div class="config-row">
              <div class="input-group">
                <label>{{ $t('dashboard.settings.showroom.visibility') }}</label>
                <div class="visibility-selector">
                  <button 
                    type="button"
                    class="visibility-option"
                    :class="{ active: localShowroomForm.showroom_visibility === 'public' }"
                    @click="localShowroomForm.showroom_visibility = 'public'"
                  >
                    <span class="vis-icon">🌍</span>
                    <span class="vis-label">{{ $t('dashboard.settings.showroom.public') }}</span>
                  </button>
                  <button 
                    type="button"
                    class="visibility-option"
                    :class="{ active: localShowroomForm.showroom_visibility === 'private' }"
                    @click="localShowroomForm.showroom_visibility = 'private'"
                  >
                    <span class="vis-icon">🔒</span>
                    <span class="vis-label">{{ $t('dashboard.settings.showroom.private') }}</span>
                  </button>
                  <button 
                    type="button"
                    class="visibility-option"
                    :class="{ active: localShowroomForm.showroom_visibility === 'password' }"
                    @click="localShowroomForm.showroom_visibility = 'password'"
                  >
                    <span class="vis-icon">🔑</span>
                    <span class="vis-label">{{ $t('dashboard.settings.showroom.password') }}</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Public URL Input -->
            <div v-if="localShowroomForm.showroom_visibility === 'public'" class="url-section">
              <div class="input-group">
                <label>{{ $t('dashboard.settings.showroom.urlLabel') }}</label>
                <div class="url-input-wrapper">
                  <span class="url-prefix">{{ origin }}/showroom/</span>
                  <input 
                    v-model="localShowroomForm.showroom_slug" 
                    type="text"
                    :placeholder="$t('dashboard.settings.showroom.urlPlaceholder')"
                    class="slug-field"
                    @input="checkSlugAvailability"
                  />
                  <div class="slug-status" v-if="slugStatus !== 'idle'">
                    <span v-if="slugStatus === 'checking'" class="status-checking">Checking...</span>
                    <span v-else-if="slugStatus === 'available'" class="status-ok">✅ Available</span>
                    <span v-else-if="slugStatus === 'taken'" class="status-error">❌ Taken</span>
                  </div>
                </div>
                <p v-if="slugStatus === 'taken'" class="input-error-msg">
                  Ce lien est déjà utilisé. Essayez-en un autre.
                </p>
              </div>
              
              <div v-if="showroomUrl" class="url-preview-card">
                <div class="preview-header">
                  <span class="preview-badge">🌍 {{ $t('dashboard.settings.showroom.publicUrl') }}</span>
                  <a :href="showroomUrl" target="_blank" class="preview-link">{{ showroomUrl }}</a>
                </div>
                <div class="preview-actions">
                  <button type="button" @click="copyShowroomUrl" class="action-btn">
                    📋 {{ $t('dashboard.settings.showroom.copy') }}
                  </button>
                  <button type="button" @click="openShowroomQR" class="action-btn">
                    📱 {{ $t('dashboard.settings.showroom.qrCode') }}
                  </button>
                  <a :href="showroomUrl" target="_blank" class="action-btn primary">
                    🔗 {{ $t('dashboard.settings.showroom.open') }}
                  </a>
                </div>
              </div>
            </div>

            <!-- Private Link Section -->
            <div v-if="localShowroomForm.showroom_visibility !== 'public'" class="private-section">
              <div class="private-link-card">
                <div class="private-header">
                  <span class="private-badge">🔒 {{ $t('dashboard.settings.showroom.privateLink') }}</span>
                  <span class="private-hint">{{ $t('dashboard.settings.showroom.privateLinkHint') }}</span>
                </div>
                <div v-if="privateShowroomUrl" class="private-url-row">
                  <input type="text" :value="privateShowroomUrl" readonly class="private-url-input" />
                  <button type="button" @click="copyPrivateLink" class="copy-btn">
                    📋 {{ $t('dashboard.settings.showroom.copy') }}
                  </button>
                </div>
                <p v-else class="pending-notice">
                  💡 {{ $t('dashboard.settings.showroom.savePending') }}
                </p>
              </div>

              <!-- Password Field -->
              <div v-if="localShowroomForm.showroom_visibility === 'password'" class="input-group password-group">
                <label>{{ $t('dashboard.settings.showroom.passwordLabel') }}</label>
                <input 
                  type="password"
                  v-model="newShowroomPassword" 
                  :placeholder="$t('dashboard.settings.showroom.passwordPlaceholder')"
                  class="input-modern"
                />
                <p class="input-hint">{{ $t('dashboard.settings.showroom.passwordHint') }}</p>
              </div>
            </div>
          </div>

          <!-- Appearance Section -->
          <div class="config-section">
            <h3 class="section-title">🎨 {{ $t('dashboard.settings.showroom.appearanceSection') }}</h3>
            
            <div class="appearance-grid">
              <!-- Theme Color -->
              <div class="input-group color-group">
                <label>{{ $t('dashboard.settings.showroom.themeColor') }}</label>
                <div class="color-selector">
                  <input type="color" v-model="localShowroomForm.theme_color" class="color-picker" />
                  <span class="color-hex">{{ localShowroomForm.theme_color }}</span>
                </div>
              </div>

              <!-- Banner Upload -->
              <div class="input-group banner-group">
                <label>{{ $t('dashboard.settings.showroom.bannerLabel') }} <span class="optional">({{ $t('dashboard.settings.profile.optional') }})</span></label>
                <div class="banner-upload-zone">
                  <div v-if="localShowroomForm.showroom_banner" class="banner-preview">
                    <img :src="`/storage/${localShowroomForm.showroom_banner}`" alt="Banner" />
                    <button type="button" @click="removeBanner" class="banner-remove">✕</button>
                  </div>
                  <label v-else class="banner-dropzone">
                    <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                    <span class="dropzone-icon">🖼️</span>
                    <span class="dropzone-text">{{ bannerFile ? bannerFile.name : $t('dashboard.settings.showroom.addBanner') }}</span>
                    <span class="dropzone-hint">{{ $t('dashboard.settings.showroom.bannerRecommended') }}</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Theme Selector -->
            <div class="input-group theme-group">
              <label>{{ $t('dashboard.settings.showroom.themeLabel') }}</label>
              <div class="themes-grid">
                <div 
                  v-for="theme in themes"
                  :key="theme.id"
                  class="theme-card"
                  :class="{ 
                    active: localShowroomForm.showroom_theme === theme.id,
                    locked: isThemeLocked(theme.id)
                  }"
                  @click="selectTheme(theme.id)"
                >
                  <div v-if="isThemeLocked(theme.id)" class="pro-badge">PRO</div>
                  <span class="theme-emoji">{{ theme.icon }}</span>
                  <span class="theme-title">{{ $t(`dashboard.settings.themes.${theme.id}.name`) }}</span>
                  <span class="theme-subtitle">{{ $t(`dashboard.settings.themes.${theme.id}.desc`) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Embed Section (Pro & Enterprise) -->
          <div v-if="['pro', 'enterprise'].includes(user?.plan)" class="config-section">
            <h3 class="section-title">🔌 {{ $t('dashboard.settings.showroom.embedSection') }}</h3>
            
            <div class="embed-card">
              <div class="embed-header">
                <strong>{{ $t('dashboard.settings.showroom.embedTitle') }}</strong>
                <p>{{ $t('dashboard.settings.showroom.embedDesc') }}</p>
              </div>
              
              <div class="embed-code-area">
                <code class="embed-code">
                  &lt;iframe 
                    src="{{ showroomUrl }}?embed=true" 
                    width="100%" 
                    height="600px" 
                    frameborder="0" 
                    allow="camera; microphone; fullscreen; accelerometer; gyroscope; magnetometer" 
                    allowfullscreen
                  &gt;&lt;/iframe&gt;
                </code>
                <button type="button" @click="copyEmbedCode" class="copy-embed-btn">
                  📋 {{ $t('dashboard.settings.showroom.embedCopy') }}
                </button>
              </div>
              <p class="embed-help">💡 {{ $t('dashboard.settings.showroom.embedHelp') }}</p>
            </div>
          </div>
        </div>
        
        <div class="card-actions">
          <button @click="updateShowroom" class="btn-save" :disabled="showroomLoading">
            <span class="btn-icon">{{ showroomLoading ? '⏳' : '💾' }}</span>
            {{ showroomLoading ? $t('dashboard.settings.showroom.saving') : $t('dashboard.settings.showroom.saveShowroom') }}
          </button>
        </div>
      </section>

      <!-- Enterprise Section (Teaser for non-Enterprise) -->
      <section 
        class="settings-card enterprise-card"
        :class="{ locked: user?.plan !== 'enterprise' }"
      >
        <div class="card-header">
          <div class="card-icon gradient-gold">🌐</div>
          <div>
            <h2>{{ $t('dashboard.customDomain.title') }}</h2>
            <p>{{ $t('dashboard.customDomain.description') }}</p>
          </div>
          <span class="enterprise-badge">Enterprise</span>
        </div>
        
        <div class="card-body">
          <!-- Locked Overlay -->
          <div v-if="user?.plan !== 'enterprise'" class="enterprise-overlay">
            <p>{{ $t('dashboard.customDomain.upgradePrompt') }}</p>
          </div>

          <div class="enterprise-content">
            <!-- DNS Instructions -->
            <div class="dns-info-card">
              <div class="dns-icon">📋</div>
              <div class="dns-content">
                <strong>{{ $t('dashboard.customDomain.dnsTitle') }}</strong>
                <code>CNAME → arviso.com</code>
                <p>{{ $t('dashboard.customDomain.dnsHint') }}</p>
              </div>
            </div>

            <!-- Current Status -->
            <div v-if="customDomain.request" class="domain-status-section">
              <div class="domain-status-card" :class="customDomain.request.status">
                <div class="domain-main">
                  <span class="domain-name">{{ customDomain.request.domain }}</span>
                  <span class="domain-badge" :class="customDomain.request.status">
                    {{ customDomain.request.status === 'pending' ? '⏳ ' + $t('dashboard.customDomain.pending') : 
                       customDomain.request.status === 'active' ? '✅ ' + $t('dashboard.customDomain.active') : '❌ ' + $t('dashboard.customDomain.rejected') }}
                  </span>
                </div>
                <p v-if="customDomain.request.message" class="domain-note">
                  💬 {{ customDomain.request.message }}
                </p>
                
                <div class="domain-actions-footer">
                  <button @click="resetDomainRequest" class="btn-change-domain">
                    🔄 {{ $t('dashboard.customDomain.change') }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Request Form -->
            <div v-else class="domain-request-form">
              <div class="input-group">
                <label>{{ $t('dashboard.customDomain.label') }}</label>
                <div class="domain-input-row">
                  <div class="domain-input-wrapper">
                    <span class="domain-prefix">https://</span>
                    <input 
                      v-model="customDomain.newDomain" 
                      type="text"
                      :placeholder="$t('dashboard.customDomain.placeholder')"
                      class="domain-input"
                      :disabled="customDomain.loading"
                    />
                  </div>
                  <button 
                    @click="submitDomainRequest" 
                    class="btn-request"
                    :disabled="customDomain.loading || !customDomain.newDomain"
                  >
                    {{ customDomain.loading ? '⏳' : '🚀' }}
                    {{ customDomain.loading ? $t('dashboard.customDomain.sending') : $t('dashboard.customDomain.submit') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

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

// Theme options (icons only, names come from translations)
const themes = [
  { id: 'grid', icon: '📦' },
  { id: 'hero', icon: '✨' },
  { id: 'list', icon: '📝' },
  { id: 'carousel', icon: '🎠' },
  { id: 'immersive', icon: '🏛️' },
  { id: 'technical', icon: '🔬' },
  { id: 'storytelling', icon: '📚' },
  { id: 'instagram', icon: '📱' }
]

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
  showroom_password: '',
  showroom_theme: 'grid',
  theme_color: '#6366f1',
  showroom_banner: ''
})

const logoFile = ref<File | null>(null)
const bannerFile = ref<File | null>(null)
const newShowroomPassword = ref('')
const showroomLoading = ref(false)

const customDomain = ref<{ request: any; newDomain: string; loading: boolean }>({
  request: null,
  newDomain: '',
  loading: false
})

const slugStatus = ref<'idle' | 'checking' | 'available' | 'taken'>('idle')
let slugCheckTimeout: any = null

const origin = ref('')

onMounted(async () => {
  origin.value = window.location.origin
  syncLocalForms()
  if (props.user?.plan === 'enterprise') {
    await fetchCustomDomain()
  }
})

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
    showroom_password: '',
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
    
    toast.success(t('dashboard.settings.profile.success'))
    logoFile.value = null
    await fetchUser()
    emit('refresh')
  } catch (e: any) {
    toast.error(t('dashboard.settings.profile.error'))
  }
}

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

    toast.success(t('dashboard.settings.showroom.success'))
    bannerFile.value = null
    newShowroomPassword.value = ''
    await fetchUser()
    emit('refresh')
  } catch (e) {
    toast.error(t('dashboard.settings.showroom.error'))
  } finally {
    showroomLoading.value = false
  }
}

const copyShowroomUrl = () => {
  if (showroomUrl.value) {
    navigator.clipboard.writeText(showroomUrl.value)
    toast.success(t('dashboard.settings.showroom.linkCopied'))
  }
}

const copyPrivateLink = () => {
  if (privateShowroomUrl.value) {
    navigator.clipboard.writeText(privateShowroomUrl.value)
    toast.success(t('dashboard.settings.showroom.privateLinkCopied'))
  }
}

const copyEmbedCode = () => {
  const code = `<iframe src="${showroomUrl.value}?embed=true" width="100%" height="600px" frameborder="0" allow="camera; microphone; fullscreen; accelerometer; gyroscope; magnetometer" allowfullscreen></iframe>`
  navigator.clipboard.writeText(code)
  toast.success(t('dashboard.settings.showroom.embedCopied'))
}

const openShowroomQR = () => {
  if (!showroomUrl.value) return
  emit('open-qr', {
    url: showroomUrl.value,
    title: 'Showroom',
    filename: 'qr-showroom'
  })
}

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
    const res = await useApi<any>('/api/custom-domain/request', {
      method: 'POST',
      body: { domain: customDomain.value.newDomain }
    })
    
    customDomain.value.request = res.request
    customDomain.value.newDomain = ''
    toast.success(t('dashboard.customDomain.success'))
    emit('refresh')
  } catch (e: any) {
    toast.error(e.data?.message || t('dashboard.customDomain.error'))
  } finally {
    customDomain.value.loading = false
  }
}

const isThemeLocked = (themeId: string) => {
  if (themeId === 'grid') return false
  return props.user?.plan === 'free'
}

const selectTheme = (themeId: string) => {
  if (isThemeLocked(themeId)) {
    toast.error(t('dashboard.settings.themes.locked'))
    return
  }
  localShowroomForm.value.showroom_theme = themeId
}

const checkSlugAvailability = () => {
  if (slugCheckTimeout) clearTimeout(slugCheckTimeout)
  slugStatus.value = 'checking'
  
  slugCheckTimeout = setTimeout(async () => {
    if (!localShowroomForm.value.showroom_slug) {
      slugStatus.value = 'idle'
      return
    }
    
    try {
      const res = await useApi<{available: boolean}>('/api/user/check-slug', {
        method: 'POST',
        body: { slug: localShowroomForm.value.showroom_slug }
      })
      slugStatus.value = res.available ? 'available' : 'taken'
    } catch (e) {
      console.error(e)
      slugStatus.value = 'idle'
    }
  }, 500)
}

const resetDomainRequest = () => {
  customDomain.value.request = null
  customDomain.value.newDomain = ''
}
</script>

<style scoped>
/* ============================================
   SETTINGS PAGE - PREMIUM DESIGN
   ============================================ */

.settings-page {
  display: flex;
  flex-direction: column;
  gap: 32px;
}

/* Page Header */
.settings-header {
  margin-bottom: 8px;
}

.header-content h1 {
  font-size: 28px;
  font-weight: 700;
  margin: 0 0 8px 0;
  background: linear-gradient(135deg, #fff 0%, rgba(255,255,255,0.7) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.header-subtitle {
  color: var(--text-muted);
  font-size: 15px;
  margin: 0;
}

/* Settings Grid */
.settings-grid {
  display: flex;
  flex-direction: column;
  gap: 28px;
}

/* ============================================
   CARDS BASE STYLING
   ============================================ */

.settings-card {
  background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 24px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.settings-card:hover {
  border-color: rgba(255,255,255,0.15);
  box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}

/* Card Header */
.card-header {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 24px 28px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  background: rgba(0,0,0,0.1);
}

.card-icon {
  width: 52px;
  height: 52px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}

.gradient-blue {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.gradient-purple {
  background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
  box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
}

.gradient-gold {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.card-header h2 {
  font-size: 18px;
  font-weight: 600;
  margin: 0;
  color: white;
}

.card-header p {
  font-size: 13px;
  color: var(--text-muted);
  margin: 4px 0 0 0;
}

/* Card Body */
.card-body {
  padding: 28px;
  transition: opacity 0.3s;
}

.card-body.disabled-section {
  opacity: 0.5;
  pointer-events: none;
}

/* Card Actions */
.card-actions {
  padding: 20px 28px;
  background: rgba(0,0,0,0.1);
  border-top: 1px solid rgba(255,255,255,0.08);
  display: flex;
  justify-content: flex-end;
}

/* ============================================
   FORM ELEMENTS
   ============================================ */

.input-group {
  margin-bottom: 24px;
}

.input-group:last-child {
  margin-bottom: 0;
}

.input-group label {
  display: block;
  font-size: 14px;
  font-weight: 500;
  color: white;
  margin-bottom: 10px;
}

.optional {
  font-weight: 400;
  color: var(--text-muted);
  font-size: 12px;
}

.input-modern {
  width: 100%;
  padding: 14px 18px;
  background: rgba(0,0,0,0.3);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 12px;
  color: white;
  font-size: 14px;
  font-family: inherit;
  transition: all 0.2s ease;
}

.input-modern:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(0,0,0,0.4);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
}

.input-modern::placeholder {
  color: rgba(255,255,255,0.3);
}

.textarea {
  resize: vertical;
  min-height: 100px;
  line-height: 1.5;
}

.input-hint {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 8px;
}

/* ============================================
   PROFILE CARD SPECIFIC
   ============================================ */

.profile-layout {
  display: flex;
  gap: 40px;
  align-items: flex-start;
}

.logo-upload-area {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.logo-frame {
  width: 140px;
  height: 140px;
  border-radius: 24px;
  overflow: hidden;
  background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
  border: 2px dashed rgba(255,255,255,0.2);
  position: relative;
  cursor: pointer;
  transition: all 0.3s ease;
}

.logo-frame:hover {
  border-color: var(--primary);
  border-style: solid;
}

.logo-frame.has-logo {
  border-style: solid;
  border-color: rgba(255,255,255,0.1);
}

.logo-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.logo-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  gap: 8px;
}

.empty-icon {
  font-size: 32px;
  opacity: 0.5;
}

.empty-text {
  font-size: 12px;
  color: var(--text-muted);
}

.logo-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.2s;
  cursor: pointer;
}

.logo-frame:hover .logo-overlay {
  opacity: 1;
}

.overlay-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  color: white;
  font-size: 13px;
}

.overlay-icon {
  font-size: 24px;
}

.upload-hint {
  font-size: 11px;
  color: var(--text-muted);
  text-align: center;
}

.profile-fields {
  flex: 1;
}

/* ============================================
   SHOWROOM CARD SPECIFIC
   ============================================ */

.toggle-wrapper {
  margin-left: auto;
  display: flex;
  align-items: center;
  gap: 12px;
}

.toggle-label {
  font-size: 13px;
  color: var(--text-muted);
  font-weight: 500;
}

.modern-toggle {
  position: relative;
  display: inline-block;
}

.modern-toggle input {
  display: none;
}

.toggle-track {
  display: block;
  width: 52px;
  height: 28px;
  background: rgba(255,255,255,0.1);
  border-radius: 28px;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
}

.toggle-track::after {
  content: '';
  position: absolute;
  top: 3px;
  left: 3px;
  width: 22px;
  height: 22px;
  background: white;
  border-radius: 50%;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.modern-toggle input:checked + .toggle-track {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.modern-toggle input:checked + .toggle-track::after {
  transform: translateX(24px);
}

/* Status Banner */
.status-banner {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px;
  border-radius: 12px;
  margin-bottom: 28px;
  font-size: 14px;
}

.status-banner.active {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.05) 100%);
  border: 1px solid rgba(16, 185, 129, 0.3);
  color: #34d399;
}

.status-banner.inactive {
  background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
  border: 1px solid rgba(255,255,255,0.1);
  color: var(--text-muted);
}

.status-icon {
  font-size: 18px;
}

/* Config Sections */
.config-section {
  margin-bottom: 32px;
}

.config-section:last-child {
  margin-bottom: 0;
}

.section-title {
  font-size: 16px;
  font-weight: 600;
  color: white;
  margin: 0 0 20px 0;
  padding-bottom: 12px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

/* Visibility Selector */
.visibility-selector {
  display: flex;
  gap: 12px;
}

.visibility-option {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 20px 16px;
  background: rgba(0,0,0,0.2);
  border: 2px solid rgba(255,255,255,0.1);
  border-radius: 16px;
  cursor: pointer;
  transition: all 0.2s ease;
  color: white;
}

.visibility-option:hover {
  background: rgba(255,255,255,0.05);
  border-color: rgba(255,255,255,0.2);
}

.visibility-option.active {
  background: rgba(99, 102, 241, 0.15);
  border-color: var(--primary);
  box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
}

.vis-icon {
  font-size: 28px;
}

.vis-label {
  font-size: 13px;
  font-weight: 600;
}

/* URL Section */
.url-section {
  margin-top: 24px;
}

.url-input-wrapper {
  display: flex;
  align-items: center;
  background: rgba(0,0,0,0.3);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 12px;
  padding: 0 18px;
  transition: all 0.2s ease;
}

.url-input-wrapper:focus-within {
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
}

.url-prefix {
  color: var(--text-muted);
  font-size: 14px;
  white-space: nowrap;
}

.slug-field {
  flex: 1;
  padding: 14px 8px;
  background: transparent;
  border: none;
  color: white;
  font-size: 14px;
}

.slug-field:focus {
  outline: none;
}

/* URL Preview Card */
.url-preview-card {
  margin-top: 20px;
  padding: 20px;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.05) 100%);
  border: 1px solid rgba(99, 102, 241, 0.2);
  border-radius: 16px;
}

.preview-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.preview-badge {
  background: rgba(99, 102, 241, 0.2);
  color: var(--primary);
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
}

.preview-link {
  color: white;
  text-decoration: none;
  font-size: 14px;
  word-break: break-all;
}

.preview-link:hover {
  text-decoration: underline;
}

.preview-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.action-btn {
  padding: 10px 16px;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 10px;
  color: white;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.action-btn:hover {
  background: rgba(255,255,255,0.12);
  border-color: rgba(255,255,255,0.2);
}

.action-btn.primary {
  background: linear-gradient(135deg, var(--primary) 0%, #4f46e5 100%);
  border-color: transparent;
}

.action-btn.primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

/* Private Section */
.private-section {
  margin-top: 24px;
}

.private-link-card {
  padding: 20px;
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%);
  border: 1px solid rgba(245, 158, 11, 0.2);
  border-radius: 16px;
  margin-bottom: 20px;
}

/* Slug Validation */
.slug-status {
  position: absolute;
  right: 12px;
  font-size: 13px;
  font-weight: 500;
  display: flex;
  align-items: center;
}

.status-checking { color: #f59e0b; }
.status-ok { color: #10b981; }
.status-error { color: #ef4444; }

.input-error-msg {
  color: #ef4444;
  font-size: 13px;
  margin-top: 6px;
  margin-left: 4px;
}

/* User Card */
.user-card-header {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 24px;
}

.private-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.private-badge {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
}

.private-hint {
  color: var(--text-muted);
  font-size: 12px;
}

.private-url-row {
  display: flex;
  gap: 10px;
}

.private-url-input {
  flex: 1;
  padding: 12px 16px;
  background: rgba(0,0,0,0.2);
  border: 1px solid rgba(245, 158, 11, 0.2);
  border-radius: 10px;
  color: var(--text-muted);
  font-size: 13px;
  font-family: monospace;
}

.copy-btn {
  padding: 12px 20px;
  background: rgba(245, 158, 11, 0.2);
  border: none;
  border-radius: 10px;
  color: #f59e0b;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.2s;
  font-weight: 500;
}

.copy-btn:hover {
  background: rgba(245, 158, 11, 0.3);
}

.pending-notice {
  color: var(--text-muted);
  font-size: 14px;
  margin: 0;
}

.password-group {
  margin-top: 20px;
}

/* Appearance Grid */
.appearance-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-bottom: 28px;
}

/* Color Selector */
.color-group {
  margin-bottom: 0;
}

.color-selector {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 12px 16px;
  background: rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
}

.color-picker {
  width: 48px;
  height: 48px;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  background: transparent;
}

.color-hex {
  font-family: monospace;
  font-size: 14px;
  color: var(--text-muted);
}

/* Banner Upload */
.banner-group {
  margin-bottom: 0;
}

.banner-upload-zone {
  border: 2px dashed rgba(255,255,255,0.15);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.2s;
}

.banner-upload-zone:hover {
  border-color: var(--primary);
}

.banner-preview {
  position: relative;
}

.banner-preview img {
  width: 100%;
  height: 120px;
  object-fit: cover;
}

.banner-remove {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 32px;
  height: 32px;
  background: rgba(0,0,0,0.6);
  backdrop-filter: blur(4px);
  border: none;
  border-radius: 50%;
  color: white;
  cursor: pointer;
  font-size: 16px;
  transition: all 0.2s;
}

.banner-remove:hover {
  background: #ef4444;
}

.banner-dropzone {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 32px;
  cursor: pointer;
  transition: background 0.2s;
}

.banner-dropzone:hover {
  background: rgba(255,255,255,0.02);
}

.dropzone-icon {
  font-size: 32px;
  margin-bottom: 8px;
}

.dropzone-text {
  font-size: 14px;
  color: white;
  margin-bottom: 4px;
}

.dropzone-hint {
  font-size: 12px;
  color: var(--text-muted);
}

/* Themes Grid */
.theme-group {
  margin-bottom: 0;
}

.themes-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.theme-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 20px 12px;
  background: rgba(0,0,0,0.2);
  border: 2px solid rgba(255,255,255,0.08);
  border-radius: 16px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.theme-card:hover {
  background: rgba(255,255,255,0.05);
  border-color: rgba(255,255,255,0.15);
  transform: translateY(-2px);
}

.theme-card.active {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0.08) 100%);
  border-color: var(--primary);
  box-shadow: 0 0 24px rgba(99, 102, 241, 0.2);
}

.theme-card.locked {
  opacity: 0.6;
  cursor: not-allowed;
  filter: grayscale(0.5);
  border-color: rgba(255,255,255,0.05);
}

.theme-card.locked:hover {
  transform: none;
  box-shadow: none;
  border-color: rgba(245, 158, 11, 0.3);
}

.pro-badge {
  position: absolute;
  top: 8px;
  right: 8px;
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  color: white;
  font-size: 10px;
  font-weight: 800;
  padding: 4px 8px;
  border-radius: 6px;
  box-shadow: 0 2px 8px rgba(99, 102, 241, 0.4);
  z-index: 2;
  letter-spacing: 0.5px;
}

.theme-emoji {
  font-size: 32px;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.theme-title {
  font-size: 14px;
  font-weight: 600;
  color: white;
}

.theme-subtitle {
  font-size: 11px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ============================================
   ENTERPRISE CARD SPECIFIC
   ============================================ */

.enterprise-card {
  border-color: rgba(245, 158, 11, 0.3);
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.05) 0%, rgba(255,255,255,0.02) 100%);
}

.enterprise-badge {
  margin-left: auto;
  padding: 6px 14px;
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
  color: white;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

/* DNS Info Card */
.dns-info-card {
  display: flex;
  align-items: flex-start;
  gap: 16px;
  padding: 20px 24px;
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0.05) 100%);
  border: 1px solid rgba(59, 130, 246, 0.2);
  border-radius: 16px;
  margin-bottom: 24px;
}

.dns-icon {
  font-size: 28px;
}

.dns-content {
  flex: 1;
}

.dns-content strong {
  display: block;
  font-size: 14px;
  color: white;
  margin-bottom: 8px;
}

.dns-content code {
  display: inline-block;
  padding: 6px 12px;
  background: rgba(0,0,0,0.3);
  border-radius: 8px;
  font-family: monospace;
  font-size: 14px;
  color: #60a5fa;
  margin-bottom: 8px;
}

.dns-content p {
  margin: 0;
  font-size: 13px;
  color: var(--text-muted);
}

/* Domain Status */
.domain-status-section {
  margin-bottom: 20px;
}

.domain-status-card {
  padding: 20px;
  border-radius: 16px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.03);
}

.domain-status-card.pending {
  border-color: rgba(245, 158, 11, 0.3);
  background: rgba(245, 158, 11, 0.05);
}

.domain-status-card.active {
  border-color: rgba(16, 185, 129, 0.3);
  background: rgba(16, 185, 129, 0.05);
}

.domain-status-card.rejected {
  border-color: rgba(239, 68, 68, 0.3);
  background: rgba(239, 68, 68, 0.05);
}

.domain-actions-footer {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid rgba(255,255,255,0.1);
  display: flex;
  justify-content: flex-end;
}

.btn-change-domain {
  background: transparent;
  border: 1px solid rgba(255,255,255,0.2);
  color: white;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 6px;
}

.btn-change-domain:hover {
  background: rgba(255,255,255,0.1);
  border-color: rgba(255,255,255,0.3);
}

/* Enterprise Teaser */
.enterprise-card.locked {
  position: relative;
  overflow: hidden;
}

.enterprise-card.locked .enterprise-content {
  filter: blur(4px);
  pointer-events: none;
  opacity: 0.5;
  user-select: none;
}

.enterprise-overlay {
  position: absolute;
  top: 55%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 10;
  width: 90%;
  text-align: center;
}

.enterprise-overlay p {
  background: rgba(15, 23, 42, 0.9);
  padding: 16px 24px;
  border-radius: 12px;
  border: 1px solid rgba(245, 158, 11, 0.3);
  color: #fff;
  font-weight: 600;
  box-shadow: 0 10px 30px rgba(0,0,0,0.5);
  display: inline-block;
  backdrop-filter: blur(8px);
}

.domain-main {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.domain-name {
  font-family: monospace;
  font-size: 18px;
  font-weight: 600;
  color: white;
}

.domain-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.domain-badge.pending { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
.domain-badge.active { background: rgba(16, 185, 129, 0.2); color: #10b981; }
.domain-badge.rejected { background: rgba(239, 68, 68, 0.2); color: #ef4444; }

.domain-note {
  margin: 16px 0 0 0;
  font-size: 14px;
  color: var(--text-muted);
}

/* Domain Request Form */
.domain-input-row {
  display: flex;
  gap: 12px;
}

.domain-input-wrapper {
  flex: 1;
  display: flex;
  align-items: center;
  background: rgba(0,0,0,0.3);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 12px;
  padding: 0 18px;
  transition: all 0.2s;
}

.domain-input-wrapper:focus-within {
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
}

.domain-prefix {
  color: var(--text-muted);
  font-size: 14px;
}

.domain-input {
  flex: 1;
  padding: 14px 8px;
  background: transparent;
  border: none;
  color: white;
  font-size: 14px;
}

.domain-input:focus {
  outline: none;
}

.btn-request {
  padding: 14px 24px;
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
  border: none;
  border-radius: 12px;
  color: white;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}

.btn-request:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
}

.btn-request:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Embed Card */
.embed-card {
  background: rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 16px;
  padding: 20px;
}

.embed-header {
  margin-bottom: 16px;
}

.embed-header strong {
  display: block;
  font-size: 15px;
  color: white;
  margin-bottom: 4px;
}

.embed-header p {
  color: var(--text-muted);
  font-size: 13px;
  margin: 0;
}

.embed-code-area {
  position: relative;
  background: rgba(0,0,0,0.4);
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 12px;
  border: 1px solid rgba(255,255,255,0.05);
}

.embed-code {
  display: block;
  font-family: monospace;
  font-size: 12px;
  color: #a5b4fc;
  margin-bottom: 12px;
  white-space: pre-wrap;
  word-break: break-all;
  line-height: 1.5;
}

.copy-embed-btn {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  font-weight: 600;
  color: white;
  background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
  border: 1px solid rgba(255,255,255,0.1);
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: auto;
}

.copy-embed-btn:hover {
  background: rgba(255,255,255,0.15);
  border-color: rgba(255,255,255,0.2);
}

.embed-help {
  font-size: 12px;
  color: var(--text-muted);
  margin: 0;
}

/* ============================================
   BUTTONS
   ============================================ */

.btn-save {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 28px;
  background: linear-gradient(135deg, var(--primary) 0%, #4f46e5 100%);
  border: none;
  border-radius: 14px;
  color: white;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
}

.btn-save:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.45);
}

.btn-save:disabled {
  opacity: 0.7;
  cursor: not-allowed;
  transform: none;
}

.btn-icon {
  font-size: 16px;
}

/* ============================================
   RESPONSIVE
   ============================================ */

@media (max-width: 900px) {
  .themes-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .appearance-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .profile-layout {
    flex-direction: column;
    align-items: center;
  }
  
  .logo-upload-area {
    margin-bottom: 24px;
  }
  
  .visibility-selector {
    flex-direction: column;
  }
  
  .card-header {
    flex-wrap: wrap;
    gap: 12px;
  }
  
  .toggle-wrapper {
    width: 100%;
    justify-content: flex-end;
    margin-top: 8px;
  }
  
  .domain-input-row {
    flex-direction: column;
  }
  
  .btn-request {
    width: 100%;
    justify-content: center;
  }
}
</style>
