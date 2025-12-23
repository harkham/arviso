<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()
const { t } = useI18n()
const toast = useToast()

// Tabs
const activeTab = ref('products')

// QR Modal State
const qrModal = ref({ show: false, url: '', title: '', filename: '' })
const openQR = (model: any) => {
  const url = `${window.location.origin}/viewer?modelId=${model.id}`
  qrModal.value = { show: true, url, title: model.name, filename: `qr-${model.name}` }
}
const openShowroomQR = () => {
  if (!showroomUrl.value) return
  qrModal.value = { show: true, url: showroomUrl.value, title: 'Showroom', filename: 'qr-showroom' }
}
const closeQR = () => { qrModal.value.show = false }

// Company Form
const companyForm = ref({
  company_name: '',
  company_description: '',
  company_logo: ''
})

// Showroom Form
const showroomForm = ref({
  showroom_enabled: false,
  showroom_slug: '',
  showroom_visibility: 'public',
  showroom_private_token: '',
  showroom_password: '',
  theme_color: '#6366f1',
  showroom_banner: ''
})
const newShowroomPassword = ref('')
const bannerFile = ref<File | null>(null)

// Models
const models = ref<any[]>([])
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

// NEW: Upload & Filter State
const isDragging = ref(false)
const selectedCollection = ref<number | null>(null)
const showAddCollection = ref(false)

// Computed: Filtered models by collection
const filteredModels = computed(() => {
  if (!selectedCollection.value) return models.value
  return models.value.filter(m => m.collection_id === selectedCollection.value)
})

// Handle drag-drop
const handleDrop = (e: DragEvent) => {
  isDragging.value = false
  const files = e.dataTransfer?.files
  if (files && files[0]) {
    modelFile.value = files[0]
    modelName.value = files[0].name.replace(/\.[^/.]+$/, '') // Auto-fill name from filename
  }
}

// Clear upload
const clearUpload = () => {
  modelFile.value = null
  modelName.value = ''
  modelDesc.value = ''
}

// Logo
const logoFile = ref<File | null>(null)

// Usage/Limits
const usage = ref<any>(null)
const fetchUsage = async () => {
  try {
    const response = await fetch('/api/user/usage', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    if (response.ok) {
      usage.value = await response.json()
    }
  } catch (e) {
    console.error('Failed to fetch usage', e)
  }
}

// Custom Domain (Enterprise only)
const customDomain = ref<{ request: any; newDomain: string; loading: boolean }>({
  request: null,
  newDomain: '',
  loading: false
})

const fetchCustomDomain = async () => {
  if (user.value?.plan !== 'enterprise') return
  try {
    const response = await $fetch<any>('/api/custom-domain/status', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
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
    const response = await $fetch<any>('/api/custom-domain/request', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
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

// Computed
const showroomUrl = computed(() => {
  if (showroomForm.value.showroom_slug) {
    return `${window.location.origin}/showroom/${showroomForm.value.showroom_slug}`
  }
  return ''
})


const syncForms = () => {
  if (!user.value) return
  companyForm.value = { 
    company_name: user.value.company_name || '',
    company_description: user.value.company_description || '',
    company_logo: user.value.company_logo || ''
  }
  showroomForm.value = {
    showroom_enabled: Boolean(user.value.showroom_enabled),
    showroom_slug: user.value.showroom_slug || '',
    showroom_visibility: user.value.showroom_visibility || 'public',
    showroom_private_token: user.value.showroom_private_token || '',
    showroom_password: '', // Never show password
    theme_color: user.value.theme_color || '#6366f1',
    showroom_banner: user.value.showroom_banner || ''
  }
}

// Banner handlers
const handleBannerChange = (e: Event) => {
  const file = (e.target as HTMLInputElement).files?.[0]
  if (file) bannerFile.value = file
}

const removeBanner = async () => {
  try {
    await $fetch('/api/user/profile', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: { showroom_banner: null }
    })
    showroomForm.value.showroom_banner = ''
    await fetchUser()
    toast.success(t('dashboard.banner.deleted'))
  } catch (e) {
    toast.error(t('dashboard.banner.deleteError'))
  }
}

const updateProfile = async () => {
  try {
    const formData = new FormData()
    formData.append('company_name', companyForm.value.company_name || '')
    formData.append('company_description', companyForm.value.company_description || '')
    
    if (logoFile.value) {
      formData.append('company_logo', logoFile.value)
    }

    const response = await fetch('/api/user/profile', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: formData
    })
    
    if (!response.ok) throw new Error('Update failed')
    
    toast.success(t('dashboard.profile.success'))
    logoFile.value = null
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    toast.error(t('dashboard.profile.error'))
  }
}

const updateShowroom = async () => {
  try {
    const formData = new FormData()
    formData.append('showroom_enabled', showroomForm.value.showroom_enabled ? '1' : '0')
    formData.append('showroom_slug', showroomForm.value.showroom_slug || '')
    formData.append('theme_color', showroomForm.value.theme_color || '')
    formData.append('showroom_visibility', showroomForm.value.showroom_visibility || 'public')
    
    // Only send password if it's being set (not empty)
    if (newShowroomPassword.value) {
      formData.append('showroom_password', newShowroomPassword.value)
    }
    
    if (bannerFile.value) {
      formData.append('showroom_banner', bannerFile.value)
    }

    const response = await fetch('/api/user/showroom', {
      method: 'POST',
      headers: { 
        Authorization: `Bearer ${token.value}` 
      },
      body: formData
    })
    
    if (!response.ok) {
      const data = await response.json()
      throw new Error(data.message || 'Update failed')
    }
    
    const result = await response.json()
    
    // Update private token if returned
    if (result.private_link) {
      showroomForm.value.showroom_private_token = result.private_link.replace('/s/', '')
    }
    
    bannerFile.value = null
    newShowroomPassword.value = '' // Clear password field
    toast.success(t('dashboard.showroom.success'))
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    toast.error(t('dashboard.showroom.error') + ': ' + (e.message || 'Unknown error'))
  }
}

// Computed: Private showroom URL
const privateShowroomUrl = computed(() => {
  if (showroomForm.value.showroom_private_token) {
    return `${window.location.origin}/s/${showroomForm.value.showroom_private_token}`
  }
  return ''
})

// Copy private link
const copyPrivateLink = () => {
  if (privateShowroomUrl.value) {
    navigator.clipboard.writeText(privateShowroomUrl.value)
    toast.success(t('dashboard.showroom.privateLinkCopied'))
  }
}

const updateVisibility = async (model: any, visibility: string) => {
  try {
    const response = await fetch(`/api/models/${model.id}/visibility`, {
      method: 'PATCH',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: JSON.stringify({ visibility })
    })
    
    if (!response.ok) throw new Error('Update failed')
    await fetchModels()
  } catch (e) {
    toast.error('Échec du changement de visibilité')
  }
}

const handleLogoChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  if (target.files && target.files[0]) logoFile.value = target.files[0]
}

const fetchModels = async () => {
  try {
    const data = await $fetch('/api/models', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    models.value = data as any[] || []
  } catch (e) {
    console.error(e)
  }
}

const handleFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  if (target.files && target.files[0]) modelFile.value = target.files[0]
}

const uploadModel = async () => {
  if (!modelFile.value) return

  uploading.value = true
  const formData = new FormData()
  formData.append('file', modelFile.value)
  formData.append('name', modelName.value)
  formData.append('description', modelDesc.value)

  try {
    const response = await fetch('/api/models', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: formData
    })

    if (!response.ok) throw new Error('Upload failed')
    toast.success('Modèle uploadé !')
    modelFile.value = null
    modelName.value = ''
    modelDesc.value = ''
    await fetchModels()
  } catch (e) {
    toast.error('Échec de l\'upload')
  } finally {
    uploading.value = false
  }
}

const deleteModel = async (model: any) => {
  if (!confirm(t('dashboard.models.confirmDelete', { name: model.name }))) return
  
  try {
    const response = await fetch(`/api/models/${model.id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    if (!response.ok) throw new Error('Delete failed')
    
    await fetchModels()
  } catch (e) {
    toast.error('Échec de la suppression')
  }
}

const convertModel = async (model: any) => {
  const targetFormat = model.file_path ? 'usdz' : 'glb'
  
  try {
    const response = await fetch(`/api/models/${model.id}/convert`, {
      method: 'POST',
      headers: { 
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ target_format: targetFormat })
    })
    
    if (!response.ok) {
      const data = await response.json()
      throw new Error(data.error || 'Conversion failed')
    }
    
    toast.success(`Conversion vers ${targetFormat.toUpperCase()} en cours...`)
    await fetchModels()
    
    // Start polling for this model's conversion status
    startConversionPolling(model.id, targetFormat)
  } catch (e: any) {
    toast.error(e.message || 'Échec de la conversion')
  }
}

// Polling for conversion status
const conversionPollingIntervals = ref<Record<number, ReturnType<typeof setInterval>>>({})

const startConversionPolling = (modelId: number, targetFormat: string) => {
  // Clear any existing polling for this model
  if (conversionPollingIntervals.value[modelId]) {
    clearInterval(conversionPollingIntervals.value[modelId])
  }
  
  // Poll every 5 seconds
  conversionPollingIntervals.value[modelId] = setInterval(async () => {
    try {
      const data = await $fetch('/api/models', {
        headers: { Authorization: `Bearer ${token.value}` }
      }) as any[]
      
      const model = data.find(m => m.id === modelId)
      if (!model) {
        stopConversionPolling(modelId)
        return
      }
      
      if (model.conversion_status === 'completed') {
        toast.success(`✅ Conversion ${targetFormat.toUpperCase()} terminée pour "${model.name}" !`)
        stopConversionPolling(modelId)
        models.value = data
      } else if (model.conversion_status === 'failed') {
        toast.error(`❌ Échec de conversion pour "${model.name}"`)
        stopConversionPolling(modelId)
        models.value = data
      }
    } catch (e) {
      console.error('Polling error:', e)
    }
  }, 5000)
}

const stopConversionPolling = (modelId: number) => {
  if (conversionPollingIntervals.value[modelId]) {
    clearInterval(conversionPollingIntervals.value[modelId])
    delete conversionPollingIntervals.value[modelId]
  }
}

// Cleanup polling on unmount
onUnmounted(() => {
  Object.keys(conversionPollingIntervals.value).forEach(id => {
    clearInterval(conversionPollingIntervals.value[Number(id)])
  })
})

const copyShowroomUrl = () => {
  navigator.clipboard.writeText(showroomUrl.value)
  toast.success('URL copiée !')
}

// Edit Modal
const editingModel = ref<any>(null)
const editForm = ref({
  name: '',
  description: '',
  long_description: '',
  price: null as number | null,
  currency: 'EUR',
  category: '',
  collection_id: null as number | null,
  status: 'available',
  specifications: [] as { key: string; value: string }[]
})

const openEditModal = (model: any) => {
  editingModel.value = model
  editForm.value = {
    name: model.name || '',
    description: model.description || '',
    long_description: model.long_description || '',
    price: model.price ? parseFloat(model.price) : null,
    currency: model.currency || 'EUR',
    category: model.category || '',
    collection_id: model.collection_id || null,
    status: model.status || 'available',
    ar_scale_locked: model.ar_scale_locked || false,
    embed_enabled: model.embed_enabled || false,
    specifications: model.specifications 
      ? Object.entries(model.specifications).map(([key, value]) => ({ key, value: value as string }))
      : []
  }
}

const closeEditModal = () => {
  editingModel.value = null
}

const addSpec = () => {
  editForm.value.specifications.push({ key: '', value: '' })
}

const removeSpec = (index: number) => {
  editForm.value.specifications.splice(index, 1)
}

const saveModel = async () => {
  if (!editingModel.value) return
  
  try {
    // Convert specs array to object
    const specsObject: Record<string, string> = {}
    editForm.value.specifications.forEach(spec => {
      if (spec.key.trim()) {
        specsObject[spec.key.trim()] = spec.value
      }
    })

    const response = await fetch(`/api/models/${editingModel.value.id}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: JSON.stringify({
        name: editForm.value.name,
        description: editForm.value.description,
        long_description: editForm.value.long_description,
        price: editForm.value.price,
        currency: editForm.value.currency,
        category: editForm.value.category,
        collection_id: editForm.value.collection_id,
        status: editForm.value.status,
        ar_scale_locked: editForm.value.ar_scale_locked,
        embed_enabled: editForm.value.embed_enabled,
        specifications: Object.keys(specsObject).length > 0 ? specsObject : null
      })
    })

    if (!response.ok) throw new Error('Save failed')
    
    toast.success('Modèle mis à jour !')
    closeEditModal()
    await fetchModels()
  } catch (e) {
    toast.error('Échec de la sauvegarde')
  }
}

const statusLabels: Record<string, string> = {
  available: '✅ ' + t('dashboard.models.status.available'),
  out_of_stock: '❌ ' + t('dashboard.models.status.outOfStock'),
  coming_soon: '🔜 ' + t('dashboard.models.status.comingSoon'),
  discontinued: '⛔ ' + t('dashboard.models.status.discontinued')
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency }).format(price)
}

// Embed Widget helpers
const getEmbedCode = (modelId: number) => {
  const origin = window.location.origin
  return `<script src="${origin}/widget/arviso-widget.js" defer><\/script>\n<div class="arviso-ar-widget" data-model-id="${modelId}"></div>`
}

const copyEmbedCode = (modelId: number) => {
  navigator.clipboard.writeText(getEmbedCode(modelId))
  toast.success('Code embed copié !')
}

// Leads
const leads = ref<any[]>([])
const fetchLeads = async () => {
  try {
    leads.value = await $fetch('/api/leads', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
  } catch (e) {
    console.error('Failed to fetch leads')
  }
}

const deleteLead = async (lead: any) => {
  if (!confirm('Supprimer ce lead ?')) return
  
  try {
    await fetch(`/api/leads/${lead.id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    await fetchLeads()
  } catch (e) {
    toast.error('Échec de la suppression')
  }
}

// Analytics
const analytics = ref<any>(null)
const analyticsPeriod = ref(7)

const fetchAnalytics = async () => {
  try {
    analytics.value = await $fetch(`/api/analytics?days=${analyticsPeriod.value}`, {
      headers: { Authorization: `Bearer ${token.value}` }
    })
  } catch (e) {
    console.error('Failed to fetch analytics')
  }
}

const changeAnalyticsPeriod = async (days: number) => {
  analyticsPeriod.value = days
  await fetchAnalytics()
}

const getBarHeight = (views: number): number => {
  if (!analytics.value?.chart_data) return 0
  const maxViews = Math.max(...analytics.value.chart_data.map((d: any) => d.views), 1)
  return (views / maxViews) * 100
}

// Collections
const collections = ref<any[]>([])
const newCollectionName = ref('')

const fetchCollections = async () => {
  try {
    collections.value = await $fetch('/api/collections', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
  } catch (e) {
    console.error('Failed to fetch collections')
  }
}

const createCollection = async () => {
  if (!newCollectionName.value.trim()) return
  
  try {
    await fetch('/api/collections', {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: JSON.stringify({ name: newCollectionName.value })
    })
    newCollectionName.value = ''
    await fetchCollections()
  } catch (e) {
    toast.error('Échec de la création')
  }
}

const deleteCollection = async (col: any) => {
  if (!confirm(`Supprimer la collection "${col.name}" ?`)) return
  
  try {
    await fetch(`/api/collections/${col.id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    await fetchCollections()
  } catch (e) {
    toast.error('Échec de la suppression')
  }
}

// Fetch all data on mount
onMounted(async () => {
  // Check if returning from successful checkout
  const route = useRoute()
  if (route.query.checkout === 'success' && route.query.plan) {
    try {
      const result = await $fetch<any>('/api/subscription/verify', {
        method: 'POST',
        headers: { Authorization: `Bearer ${token.value}` },
        body: { plan: route.query.plan }
      })
      if (result.upgraded) {
        toast.success(`🎉 Félicitations ! Vous êtes maintenant ${result.plan.toUpperCase()} !`)
        // Refresh user data to get new plan
        await fetchUser()
      }
    } catch (e) {
      console.error('Failed to verify subscription', e)
    }
  }

  if (user.value) {
    syncForms()
  } else {
    await fetchUser()
    if (user.value) syncForms()
  }
  await Promise.all([fetchModels(), fetchLeads(), fetchAnalytics(), fetchCollections(), fetchUsage(), fetchCustomDomain()])
})
</script>

<template>
  <div class="dashboard-page">
    <AppHeader />
    <div class="dashboard-container">
      
      <!-- Header -->
      <div class="dashboard-header">
        <div>
          <h1>📊 {{ $t('dashboard.title') }}</h1>
          <p class="dashboard-subtitle">{{ $t('dashboard.welcome') }}, {{ user?.name }} 👋</p>
        </div>
        
        <!-- Usage Bar -->
        <div v-if="usage" class="usage-bar">
          <div class="usage-item">
            <div class="usage-label">
              <span>📦 {{ $t('dashboard.stats.models') }}</span>
              <strong>{{ usage.models.used }} / {{ usage.models.limit === -1 ? '∞' : usage.models.limit }}</strong>
            </div>
            <div class="usage-progress">
              <div 
                class="usage-fill"
                :style="{ width: usage.models.limit === -1 ? '10%' : `${(usage.models.used / usage.models.limit) * 100}%` }"
                :class="{ 'at-limit': usage.models.limit !== -1 && usage.models.used >= usage.models.limit }"
              ></div>
            </div>
          </div>
          <div class="usage-item">
            <div class="usage-label">
              <span>📁 {{ $t('dashboard.stats.collections') }}</span>
              <strong>{{ usage.collections.used }} / {{ usage.collections.limit === -1 ? '∞' : usage.collections.limit }}</strong>
            </div>
            <div class="usage-progress">
              <div 
                class="usage-fill"
                :style="{ width: usage.collections.limit === -1 ? '10%' : `${(usage.collections.used / usage.collections.limit) * 100}%` }"
                :class="{ 'at-limit': usage.collections.limit !== -1 && usage.collections.used >= usage.collections.limit }"
              ></div>
            </div>
          </div>
          <div class="plan-badge" :class="usage.plan">
            {{ usage.plan_name }}
          </div>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="tabs-nav">
        <button 
          @click="activeTab = 'products'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'products' }"
        >
          📦 {{ $t('dashboard.tabs.products') }}
        </button>
        <button 
          @click="activeTab = 'stats'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'stats' }"
        >
          📊 {{ $t('dashboard.tabs.stats') }}
        </button>
        <button 
          @click="activeTab = 'showroom'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'showroom' }"
        >
          🌐 {{ $t('dashboard.tabs.showroom') }}
        </button>
        <button 
          @click="activeTab = 'settings'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'settings' }"
        >
          ⚙️ {{ $t('dashboard.tabs.settings') }}
        </button>
      </div>

      <!-- Tab: Products -->
      <div v-if="activeTab === 'products'" class="tab-content">
        <!-- Stats Summary Mini -->
        <div class="stats-mini">
          <div class="stat-badge">
            <span class="badfe-label">{{ $t('dashboard.stats.models') }}</span>
            <span class="badge-value">{{ models.length }}</span>
          </div>
          <div class="stat-badge">
             <span class="badfe-label">{{ $t('dashboard.stats.collections') }}</span>
             <span class="badge-value">{{ collections.length }}</span>
          </div>
        </div>

        <!-- 3D Models -->
        <div class="dashboard-card">
          <div class="card-header-flex">
            <h2>{{ $t('dashboard.models.title') }}</h2>
            <!-- Upload Form Inline Toggle? Or just Keep it -->
          </div>
          
          <!-- NEW: Premium Upload Zone -->
          <div 
            class="upload-zone" 
            :class="{ 'drag-over': isDragging }"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop"
          >
            <div class="upload-zone-content">
              <div class="upload-icon">
                <span v-if="!modelFile">📦</span>
                <span v-else>✅</span>
              </div>
              <div class="upload-text" v-if="!modelFile">
                <h3>{{ $t('dashboard.models.upload.title') }}</h3>
                <p>{{ $t('dashboard.models.upload.subtitle') }}</p>
              </div>
              <div class="upload-text" v-else>
                <h3>{{ modelFile.name }}</h3>
                <p>{{ (modelFile.size / 1024 / 1024).toFixed(2) }} MB</p>
              </div>
              <input 
                type="file" 
                @change="handleFileChange" 
                accept=".glb,.gltf,.zip" 
                class="upload-input-hidden"
                id="model-file-input"
              />
              <label for="model-file-input" class="btn-browse" v-if="!modelFile">
                {{ $t('common.browse') }}
              </label>
            </div>
            
            <!-- Upload Form (appears when file selected) -->
            <form v-if="modelFile" @submit.prevent="uploadModel" class="upload-details">
              <div class="upload-fields">
                <input v-model="modelName" placeholder="Nom du modèle *" required class="input-modern" />
                <input v-model="modelDesc" placeholder="Description (optionnel)" class="input-modern" />
              </div>
              <div class="upload-actions">
                <button type="button" @click="clearUpload" class="btn-cancel">Annuler</button>
                <button type="submit" :disabled="uploading" class="btn-upload-primary">
                  {{ uploading ? '⏳ Upload...' : '🚀 Publier le modèle' }}
                </button>
              </div>
            </form>
          </div>

          <!-- Collection Filter Bar -->
          <div class="filter-bar" v-if="collections.length > 0 || models.length > 0">
            <div class="filter-chips">
              <button 
                class="filter-chip" 
                :class="{ active: !selectedCollection }"
                @click="selectedCollection = null"
              >
                {{ $t('common.all') }} ({{ models.length }})
              </button>
              <button 
                v-for="col in collections" 
                :key="col.id"
                class="filter-chip"
                :class="{ active: selectedCollection === col.id }"
                :style="{ '--chip-color': col.color }"
                @click="selectedCollection = col.id"
              >
                {{ col.name }} ({{ col.models_count || 0 }})
              </button>
              <button class="filter-chip add-collection" @click="showAddCollection = !showAddCollection">
                + Collection
              </button>
            </div>
            <!-- Inline Add Collection -->
            <div v-if="showAddCollection" class="add-collection-inline">
              <input 
                v-model="newCollectionName" 
                placeholder="Nom de la collection" 
                @keyup.enter="createCollection"
                class="input-modern small"
              />
              <button @click="createCollection" class="btn-create-collection">Créer</button>
            </div>
          </div>

          <!-- Models Grid - Redesigned -->
          <div class="models-grid-new">
            <div 
              v-for="model in filteredModels" 
              :key="model.id" 
              class="model-card-new"
            >
              <!-- Preview -->
              <div class="card-preview">
                <ClientOnly>
                  <model-viewer 
                    :src="`/storage/${model.file_path}`"
                    camera-orbit="45deg 55deg 2.5m"
                    disable-zoom
                    disable-pan
                    disable-tap
                    interaction-prompt="none"
                    loading="lazy"
                  ></model-viewer>
                </ClientOnly>
                
                <!-- Status Dots -->
                <div class="status-dots">
                  <span class="dot green" v-if="model.file_path" title="Android (GLB)"></span>
                  <span class="dot blue" v-if="model.usdz_path" title="iOS (USDZ)"></span>
                  <span class="dot orange pulse" v-if="model.conversion_status === 'pending' || model.conversion_status === 'processing'" title="Conversion en cours"></span>
                  <span class="dot red" v-if="model.conversion_status === 'failed'" title="Erreur conversion"></span>
                </div>
                
                <!-- Hover Actions -->
                <div class="card-hover-actions">
                  <button @click="openQR(model)" title="QR Code">📱</button>
                  <button @click="openEditModal(model)" title="Modifier">✏️</button>
                  <NuxtLink :to="`/viewer?modelId=${model.id}`" title="Voir en AR">👁️</NuxtLink>
                  <button @click="deleteModel(model)" title="Supprimer" class="delete">🗑️</button>
                </div>
              </div>
              
              <!-- Info -->
              <div class="card-info">
                <div class="card-header">
                  <h4>{{ model.name }}</h4>
                  <select 
                    :value="model.visibility || 'private'" 
                    @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
                    class="visibility-mini"
                  >
                    <option value="private">🔒</option>
                    <option value="public">🌐</option>
                    <option value="featured">⭐</option>
                  </select>
                </div>
                <p class="card-desc" v-if="model.description">{{ model.description }}</p>
                
                <div class="card-footer">
                  <span v-if="model.price" class="price-mini">{{ formatPrice(model.price, model.currency || 'EUR') }}</span>
                  <span v-if="model.category" class="category-mini">{{ model.category }}</span>
                  
                  <!-- Convert Button (subtle) -->
                  <button 
                    v-if="(model.file_path && !model.usdz_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing') ||
                          (model.usdz_path && !model.file_path && model.conversion_status !== 'pending' && model.conversion_status !== 'processing')"
                    @click="convertModel(model)"
                    class="btn-convert-mini"
                  >
                    🔄 {{ model.file_path ? 'iOS' : 'Android' }}
                  </button>
                </div>
              </div>
            </div>
            
            <div v-if="filteredModels.length === 0" class="empty-state-new">
              <span class="empty-icon">📦</span>
              <h3>{{ $t('dashboard.models.empty.title') }}</h3>
              <p v-if="selectedCollection">{{ $t('dashboard.models.empty.collection') }}</p>
              <p v-else>{{ $t('dashboard.models.empty.subtitle') }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Stats -->
      <div v-if="activeTab === 'stats'" class="tab-content">
        <!-- Analytics Chart -->
        <div v-if="analytics" class="dashboard-card">
          <div class="card-header-flex">
            <h2>
              📊 {{ $t('dashboard.stats.title') }}
              <span class="premium-badge">PRO</span>
            </h2>
            <div class="period-toggle">
              <button 
                :class="{ active: analyticsPeriod === 7 }" 
                @click="changeAnalyticsPeriod(7)"
              >7 jours</button>
              <button 
                :class="{ active: analyticsPeriod === 30 }" 
                @click="changeAnalyticsPeriod(30)"
              >30 jours</button>
            </div>
          </div>
          
          <!-- Summary Stats -->
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-value">{{ analytics.total_views }}</div>
              <div class="stat-label">Vues totales</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{ models.length }}</div>
              <div class="stat-label">Modèles actifs</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{ collections.length }}</div>
              <div class="stat-label">Collections</div>
            </div>
          </div>
          
          <!-- Chart -->
          <div v-if="analytics.chart_data" class="chart-container">
            <h3>{{ $t('dashboard.stats.viewsPerDay') }}</h3>
            <div class="bar-chart">
              <div 
                v-for="(day, index) in analytics.chart_data" 
                :key="index" 
                class="bar-item"
              >
                <div 
                  class="bar" 
                  :style="{ height: `${getBarHeight(day.views)}%` }"
                  :title="`${day.views} vues`"
                >
                  <span v-if="day.views > 0" class="bar-value">{{ day.views }}</span>
                </div>
                <span class="bar-label">{{ day.label }}</span>
              </div>
            </div>
          </div>
          
          <!-- Model Breakdown -->
          <div v-if="analytics.model_breakdown && analytics.model_breakdown.length > 0" class="model-breakdown">
            <h3>{{ $t('dashboard.stats.viewsPerModel') }}</h3>
            <table class="breakdown-table">
              <thead>
                <tr>
                  <th>Modèle</th>
                  <th>Vues</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in analytics.model_breakdown" :key="item.model3d_id">
                  <td>{{ item.model3d?.name || 'N/A' }}</td>
                  <td class="views-cell">{{ item.views }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Tab: Settings -->
      <div v-if="activeTab === 'settings'" class="tab-content">
        <!-- Company Info -->
        <div class="dashboard-card">
          <h2>🏢 {{ $t('dashboard.company.title') }}</h2>
          <form @submit.prevent="updateProfile" class="company-form">
            <div class="company-layout">
              <!-- Logo Section -->
              <div class="logo-section">
                <div class="logo-container">
                  <img v-if="companyForm.company_logo" :src="`/storage/${companyForm.company_logo}`" class="logo-preview" alt="Logo" />
                  <div v-else class="logo-placeholder">
                    <span class="logo-icon">🏢</span>
                  </div>
                </div>
                <label class="logo-upload-btn">
                  <input type="file" @change="handleLogoChange" accept="image/*" hidden />
                  {{ logoFile ? logoFile.name : '📷 Changer le logo' }}
                </label>
              </div>
              
              <!-- Form Fields -->
              <div class="fields-section">
                <div class="form-group">
                  <label>{{ $t('dashboard.company.nameLabel') }}</label>
                  <input v-model="companyForm.company_name" :placeholder="$t('dashboard.company.namePlaceholder')" />
                </div>
                <div class="form-group">
                  <label>Description</label>
                  <textarea v-model="companyForm.company_description" rows="3" placeholder="Présentez votre activité à vos clients..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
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
              <p v-if="customDomain.request.status === 'pending'" class="domain-hint">
                Notre équipe configure votre domaine. Vous recevrez un email une fois actif.
              </p>
              <p v-if="customDomain.request.status === 'active'" class="domain-hint success">
                Votre showroom est accessible via <a :href="'https://' + customDomain.request.domain" target="_blank">{{ customDomain.request.domain }}</a>
              </p>
            </div>
          </div>
          
          <!-- Request Form (if no pending/active request) -->
          <div v-else class="domain-request-form">
            <div class="form-group">
              <label>Votre domaine souhaité</label>
              <div class="slug-input-group">
                <span class="slug-prefix">https://</span>
                <input 
                  v-model="customDomain.newDomain" 
                  placeholder="ar.votreentreprise.com" 
                  class="slug-input"
                />
              </div>
              <p class="form-hint">Vous devrez configurer un CNAME pointant vers notre serveur.</p>
            </div>
            <button 
              type="button" 
              @click="submitDomainRequest" 
              class="btn btn-primary"
              :disabled="!customDomain.newDomain || customDomain.loading"
            >
              {{ customDomain.loading ? 'Envoi...' : '📨 Soumettre la demande' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Tab: Showroom -->
      <div v-if="activeTab === 'showroom'" class="tab-content showroom-tab">
        
        <!-- Status Card -->
        <div class="showroom-status-card" :class="{ active: showroomForm.showroom_enabled }">
          <div class="status-content">
            <div class="status-icon">{{ showroomForm.showroom_enabled ? '🟢' : '🔴' }}</div>
            <div class="status-text">
              <h3>{{ showroomForm.showroom_enabled ? $t('dashboard.showroom.statusActive') : $t('dashboard.showroom.statusInactive') }}</h3>
              <p>{{ showroomForm.showroom_enabled ? $t('dashboard.showroom.activeDesc') : $t('dashboard.showroom.inactiveDesc') }}</p>
            </div>
          </div>
          <label class="big-toggle">
            <input type="checkbox" v-model="showroomForm.showroom_enabled" @change="updateShowroom" />
            <span class="toggle-track">
              <span class="toggle-thumb"></span>
            </span>
          </label>
        </div>

        <div v-if="showroomForm.showroom_enabled" class="showroom-sections">
          
          <!-- Visibility & Access Section -->
          <div class="dashboard-card showroom-section">
            <div class="section-header">
              <span class="section-icon">🔒</span>
              <h3>Visibilité & Accès</h3>
            </div>
            
            <!-- Visibility Selector -->
            <div class="visibility-options">
              <label class="visibility-option" :class="{ active: showroomForm.showroom_visibility === 'public' }">
                <input type="radio" v-model="showroomForm.showroom_visibility" value="public" />
                <div class="option-content">
                  <span class="option-icon">🌍</span>
                  <div class="option-text">
                    <strong>Public</strong>
                    <p>Tout le monde peut voir votre showroom via l'URL publique</p>
                  </div>
                </div>
              </label>
              
              <label class="visibility-option" :class="{ active: showroomForm.showroom_visibility === 'private' }">
                <input type="radio" v-model="showroomForm.showroom_visibility" value="private" />
                <div class="option-content">
                  <span class="option-icon">🔗</span>
                  <div class="option-text">
                    <strong>Lien Privé</strong>
                    <p>Seules les personnes avec le lien peuvent accéder</p>
                  </div>
                </div>
              </label>
              
              <label class="visibility-option" :class="{ active: showroomForm.showroom_visibility === 'password' }">
                <input type="radio" v-model="showroomForm.showroom_visibility" value="password" />
                <div class="option-content">
                  <span class="option-icon">🔐</span>
                  <div class="option-text">
                    <strong>Protégé par Mot de Passe</strong>
                    <p>Lien privé + mot de passe requis</p>
                  </div>
                </div>
              </label>
            </div>
            
            <!-- Public URL (for public mode) -->
            <div v-if="showroomForm.showroom_visibility === 'public'" class="url-config">
              <div class="form-group">
                <label>Adresse de votre showroom</label>
                <div class="slug-input-group">
                  <span class="slug-prefix">{{ window?.location?.origin }}/showroom/</span>
                  <input 
                    v-model="showroomForm.showroom_slug" 
                    placeholder="mon-entreprise" 
                    pattern="[a-z0-9-]+"
                    class="slug-input"
                  />
                </div>
              </div>
              <div v-if="showroomUrl" class="url-actions">
                <div class="live-url">
                  <span class="url-badge public">🌍 Public</span>
                  <a :href="showroomUrl" target="_blank" class="url-link">{{ showroomUrl }}</a>
                </div>
                <div class="url-buttons">
                  <button type="button" @click="copyShowroomUrl" class="btn-action">
                    📋 Copier le lien
                  </button>
                  <button type="button" @click="openShowroomQR" class="btn-action">
                    📱 QR Code
                  </button>
                  <a :href="showroomUrl" target="_blank" class="btn-action primary">
                    🔗 Ouvrir
                  </a>
                </div>
              </div>
            </div>
            
            <!-- Private Link (for private/password modes) -->
            <div v-if="showroomForm.showroom_visibility !== 'public'" class="private-link-section">
              <div class="private-link-box">
                <div class="link-header">
                  <span class="url-badge private">🔒 Lien Privé</span>
                  <span class="link-hint">Ce lien n'est pas indexé par Google</span>
                </div>
                <div v-if="privateShowroomUrl" class="link-row">
                  <input type="text" :value="privateShowroomUrl" readonly class="private-link-input" />
                  <button type="button" @click="copyPrivateLink" class="btn-copy">
                    📋 Copier
                  </button>
                </div>
                <p v-else class="link-pending">
                  💡 Le lien privé sera généré après la sauvegarde
                </p>
              </div>
              
              <!-- Password Input (for password mode) -->
              <div v-if="showroomForm.showroom_visibility === 'password'" class="password-section">
                <div class="form-group">
                  <label>Mot de passe du showroom</label>
                  <p class="form-hint">Laissez vide pour garder le mot de passe actuel</p>
                  <input 
                    type="password" 
                    v-model="newShowroomPassword" 
                    placeholder="Nouveau mot de passe (min. 4 caractères)"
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
              <div class="form-group">
                <label>{{ $t('dashboard.showroom.themeColor') }}</label>
                <p class="form-hint">Cette couleur sera utilisée pour les boutons et accents</p>
                <div class="color-picker-row">
                  <input type="color" v-model="showroomForm.theme_color" class="color-picker-large" />
                  <div class="color-preview" :style="{ background: showroomForm.theme_color }">
                    <span class="color-hex">{{ showroomForm.theme_color }}</span>
                  </div>
                  <div class="color-presets">
                    <button 
                      v-for="color in ['#6366f1', '#8b5cf6', '#ec4899', '#ef4444', '#f59e0b', '#10b981']" 
                      :key="color"
                      @click="showroomForm.theme_color = color"
                      class="color-preset"
                      :style="{ background: color }"
                      :class="{ active: showroomForm.theme_color === color }"
                    ></button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Banner Section (Premium) -->
          <div class="dashboard-card showroom-section premium-section">
            <div class="section-header">
              <span class="section-icon">🖼️</span>
              <h3>{{ $t('dashboard.showroom.banner') }}</h3>
              <span class="premium-badge">PRO</span>
            </div>
            <p class="section-desc">Ajoutez une image de fond en filigrane pour personnaliser l'en-tête de votre showroom</p>
            
            <div class="banner-config">
              <div v-if="showroomForm.showroom_banner" class="banner-current">
                <img :src="`/storage/${showroomForm.showroom_banner}`" alt="Bannière actuelle" />
                <div class="banner-overlay">
                  <button type="button" @click="removeBanner" class="btn-remove">
                    🗑️ Supprimer
                  </button>
                </div>
              </div>
              <label v-else class="banner-upload-zone">
                <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                <div class="upload-content">
                  <span class="upload-icon">📤</span>
                  <span class="upload-text">Cliquez pour télécharger</span>
                  <span class="upload-hint">PNG, JPG, WebP • 1920×400 recommandé</span>
                </div>
              </label>
            </div>
          </div>

          <!-- Save Button -->
          <div class="showroom-save">
            <button type="button" @click="updateShowroom" class="btn-save-showroom">
              💾 {{ $t('dashboard.showroom.save') }}
            </button>
          </div>

        </div>
      </div>

    </div>

    
    <!-- Edit Modal -->
    <div v-if="editingModel" class="modal-overlay" @click.self="closeEditModal">
      <div class="edit-modal">
        <div class="modal-header">
          <h2>{{ $t('dashboard.models.edit.title') }}</h2>
          <button @click="closeEditModal" class="btn-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="form-group">
            <label>{{ $t('dashboard.models.edit.name') }}</label>
            <input v-model="editForm.name" :placeholder="$t('dashboard.models.edit.name')" />
          </div>
          
          <div class="form-group">
            <label>{{ $t('dashboard.models.edit.shortDescription') }}</label>
            <input v-model="editForm.description" :placeholder="$t('dashboard.models.edit.shortDescription') + ' (max 500 car.)'" />
          </div>
          
          <div class="form-group">
            <label>{{ $t('dashboard.models.edit.longDescription') }}</label>
            <textarea v-model="editForm.long_description" rows="4" :placeholder="$t('dashboard.models.edit.longDescription') + '...'"></textarea>
          </div>
          
          <div class="form-row-2">
            <div class="form-group">
              <label>Prix</label>
              <input v-model.number="editForm.price" type="number" step="0.01" min="0" placeholder="0.00" />
            </div>
            <div class="form-group">
              <label>Devise</label>
              <select v-model="editForm.currency">
                <option value="EUR">EUR (€)</option>
                <option value="USD">USD ($)</option>
                <option value="GBP">GBP (£)</option>
              </select>
            </div>
          </div>
          
          <div class="form-group">
            <label>📁 {{ $t('dashboard.models.edit.collection') }}</label>
            <select v-model="editForm.collection_id">
              <option :value="null">{{ $t('dashboard.models.edit.noCollection') }}</option>
              <option v-for="col in collections" :key="col.id" :value="col.id">
                {{ col.name }}
              </option>
            </select>
          </div>
          
          <div class="form-row-2">
            <div class="form-group">
              <label>Catégorie (optionnel)</label>
              <input v-model="editForm.category" placeholder="Badge affiché (ex: Promo, Nouveau...)" />
            </div>
            <div class="form-group">
              <label>Statut</label>
              <select v-model="editForm.status">
                <option value="available">✅ Disponible</option>
                <option value="out_of_stock">❌ Rupture de stock</option>
                <option value="coming_soon">🔜 Bientôt disponible</option>
                <option value="discontinued">⛔ Arrêté</option>
              </select>
            </div>
          </div>
          
          <div class="form-group">
            <label>Caractéristiques</label>
            <div class="specs-list">
              <div v-for="(spec, index) in editForm.specifications" :key="index" class="spec-row">
                <input v-model="spec.key" placeholder="Nom (ex: Dimensions)" />
                <input v-model="spec.value" placeholder="Valeur (ex: 120x80x40 cm)" />
                <button type="button" @click="removeSpec(index)" class="btn-remove-spec">✕</button>
              </div>
              <button type="button" @click="addSpec" class="btn-add-spec">+ Ajouter une caractéristique</button>
            </div>
          </div>
          
          <!-- AR Options -->
          <div class="form-group ar-options">
            <label>🔒 Options AR</label>
            <label class="checkbox-option">
              <input type="checkbox" v-model="editForm.ar_scale_locked" />
              <span class="checkbox-label">
                <strong>Verrouiller l'échelle</strong>
                <small>Empêche le redimensionnement en réalité augmentée (taille réelle uniquement)</small>
              </span>
            </label>
          </div>
          
          <!-- Embed Widget Section -->
          <div class="form-group embed-section">
            <label>🌐 {{ $t('dashboard.models.edit.embed') }}</label>
            <label class="checkbox-option">
              <input type="checkbox" v-model="editForm.embed_enabled" />
              <span class="checkbox-label">
                <strong>{{ $t('dashboard.models.edit.enableEmbed') }}</strong>
                <small>{{ $t('dashboard.models.edit.embedHelp') }}</small>
              </span>
            </label>
            
            <div v-if="editForm.embed_enabled && editingModel" class="embed-code-section">
              <label>Code à copier :</label>
              <div class="embed-code-box">
                <code>{{ getEmbedCode(editingModel.id) }}</code>
                <button type="button" @click="copyEmbedCode(editingModel.id)" class="btn-copy-embed">
                  📋 Copier
                </button>
              </div>
              <p class="embed-hint">
                Collez ce code sur votre site pour afficher un bouton "Voir en AR"
              </p>
            </div>
          </div>
        </div>
        
        <div class="modal-footer">
          <button @click="closeEditModal" class="btn btn-secondary">{{ $t('dashboard.models.edit.cancel') }}</button>
          <button @click="saveModel" class="btn btn-primary">{{ $t('dashboard.models.edit.save') }}</button>
        </div>
      </div>
    </div>
    
    <div class="glow glow-dashboard"></div>
    
    <!-- QR Modal -->
    <QRModal 
      :show="qrModal.show"
      :url="qrModal.url"
      :title="qrModal.title"
      :filename="qrModal.filename"
      @close="closeQR"
    />
  </div>
</template>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  padding: 100px 20px 40px; /* Increased top padding for fixed header */
  position: relative;
  overflow-x: hidden;
}

.btn-studio {
  text-decoration: none;
  padding: 8px 16px;
  background: linear-gradient(135deg, #c084fc 0%, #818cf8 100%);
  color: white;
  border-radius: 12px;
  font-weight: 600;
  font-size: 14px;
  box-shadow: 0 4px 15px rgba(129, 140, 248, 0.3);
  transition: all 0.3s ease;
}

.btn-studio:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(129, 140, 248, 0.5);
}

.dashboard-container {
  max-width: 1000px;
  margin: 0 auto;
  position: relative;
  z-index: 10;
  display: flex;
  flex-direction: column;
  gap: 30px;
}

/* Header */
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 30px;
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
}

.dashboard-header h1 {
  margin: 0;
  font-size: 24px;
}

.user-actions {
  display: flex;
  align-items: center;
  gap: 20px;
}

.btn-logout {
  background: transparent;
  border: 1px solid #ef4444;
  color: #ef4444;
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-logout:hover {
  background: #ef4444;
  color: white;
}

/* Cards */
.dashboard-card {
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 30px;
}

.dashboard-card h2 {
  font-size: 20px;
  margin-top: 0;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
  padding-bottom: 15px;
}

/* Forms */
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.full-width {
  grid-column: 1 / -1;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  color: var(--text-muted);
}

.form-group input,
.form-group textarea,
.upload-form input {
  width: 100%;
  padding: 12px;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-family: inherit;
}

.form-group input:focus,
.upload-form input:focus {
  border-color: var(--primary);
  outline: none;
}

.btn {
  padding: 12px 24px;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.2s;
}

.btn-primary {
  background: var(--primary);
  color: white;
}

.btn-success {
  background: #10b981;
  color: white;
}

.btn:hover {
  opacity: 0.9;
}

/* Company Section Layout */
.company-form {
  padding: 0;
}

.company-layout {
  display: flex;
  gap: 40px;
  align-items: flex-start;
}

.logo-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  flex-shrink: 0;
}

.logo-container {
  width: 120px;
  height: 120px;
  border-radius: 20px;
  overflow: hidden;
  background: rgba(0, 0, 0, 0.3);
  border: 2px solid var(--glass-border);
}

.logo-preview {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.logo-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
}

.logo-icon {
  font-size: 40px;
  opacity: 0.5;
}

.logo-upload-btn {
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid rgba(99, 102, 241, 0.3);
  color: var(--primary);
  padding: 10px 16px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  text-align: center;
  white-space: nowrap;
}

.logo-upload-btn:hover {
  background: rgba(99, 102, 241, 0.2);
  border-color: var(--primary);
}

.fields-section {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

@media (max-width: 600px) {
  .company-layout {
    flex-direction: column;
    align-items: stretch;
  }
  
  .logo-section {
    align-items: center;
  }
}

.file-name {
  font-size: 12px;
  color: var(--text-muted);
}

/* Upload Section */
/* ==== NEW PREMIUM UPLOAD ZONE ==== */
.upload-zone {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
  border: 2px dashed rgba(99, 102, 241, 0.3);
  border-radius: 20px;
  padding: 40px;
  margin-bottom: 30px;
  transition: all 0.3s ease;
  text-align: center;
}

.upload-zone.drag-over {
  border-color: rgba(99, 102, 241, 0.8);
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.15));
  transform: scale(1.01);
}

.upload-zone-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
}

.upload-icon {
  font-size: 48px;
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}

.upload-text h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
  color: white;
}

.upload-text p {
  margin: 4px 0 0;
  font-size: 14px;
  color: var(--text-muted);
}

.upload-input-hidden {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.btn-browse {
  background: rgba(99, 102, 241, 0.2);
  border: 1px solid rgba(99, 102, 241, 0.4);
  color: var(--primary);
  padding: 10px 24px;
  border-radius: 10px;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-browse:hover {
  background: rgba(99, 102, 241, 0.3);
  border-color: var(--primary);
}

.upload-details {
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.upload-fields {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 16px;
}

.input-modern {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  padding: 12px 16px;
  color: white;
  font-size: 14px;
  transition: all 0.2s;
}

.input-modern:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(255, 255, 255, 0.08);
}

.input-modern.small {
  padding: 8px 12px;
  font-size: 13px;
}

.upload-actions {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.btn-cancel {
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: var(--text-muted);
  padding: 12px 24px;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-cancel:hover {
  border-color: rgba(255, 255, 255, 0.4);
  color: white;
}

.btn-upload-primary {
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  border: none;
  color: white;
  padding: 12px 32px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
}

.btn-upload-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
}

.btn-upload-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

/* ==== COLLECTION FILTER BAR ==== */
.filter-bar {
  margin-bottom: 24px;
}

.filter-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.filter-chip {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: var(--text-muted);
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.2s;
}

.filter-chip:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.filter-chip.active {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.2));
  border-color: rgba(99, 102, 241, 0.5);
  color: white;
}

.filter-chip.add-collection {
  border-style: dashed;
  color: var(--primary);
}

.add-collection-inline {
  display: flex;
  gap: 8px;
  margin-top: 12px;
}

.btn-create-collection {
  background: var(--primary);
  border: none;
  color: white;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 13px;
  cursor: pointer;
  white-space: nowrap;
}

/* ==== NEW MODEL CARDS ==== */
.models-grid-new {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 24px;
}

.model-card-new {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.model-card-new:hover {
  border-color: rgba(99, 102, 241, 0.3);
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.card-preview {
  height: 180px;
  background: linear-gradient(135deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.2));
  position: relative;
  overflow: hidden;
}

.card-preview model-viewer {
  width: 100%;
  height: 100%;
  --poster-color: transparent;
  pointer-events: none;
}

/* Status Dots */
.status-dots {
  position: absolute;
  top: 12px;
  left: 12px;
  display: flex;
  gap: 6px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.dot.green { background: #10b981; }
.dot.blue { background: #6366f1; }
.dot.orange { background: #f59e0b; }
.dot.red { background: #ef4444; }

.dot.pulse {
  animation: dot-pulse 1.5s infinite;
}

@keyframes dot-pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(0.8); }
}

/* Hover Actions */
.card-hover-actions {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
  padding: 40px 12px 12px;
  display: flex;
  justify-content: center;
  gap: 8px;
  opacity: 0;
  transform: translateY(10px);
  transition: all 0.3s ease;
}

.model-card-new:hover .card-hover-actions {
  opacity: 1;
  transform: translateY(0);
}

.card-hover-actions button,
.card-hover-actions a {
  background: rgba(255, 255, 255, 0.15);
  border: none;
  color: white;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  font-size: 16px;
}

.card-hover-actions button:hover,
.card-hover-actions a:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: scale(1.1);
}

.card-hover-actions .delete:hover {
  background: rgba(239, 68, 68, 0.5);
}

/* Card Info */
.card-info {
  padding: 16px;
}

.card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 6px;
}

.card-info h4 {
  margin: 0;
  font-size: 15px;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  flex: 1;
}

.visibility-mini {
  background: rgba(255, 255, 255, 0.1);
  border: none;
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  cursor: pointer;
}

.card-desc {
  font-size: 13px;
  color: var(--text-muted);
  margin: 0 0 12px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card-footer {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
}

.price-mini {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
}

.category-mini {
  background: rgba(99, 102, 241, 0.2);
  color: #a5b4fc;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 12px;
}

.btn-convert-mini {
  background: rgba(99, 102, 241, 0.15);
  border: 1px solid rgba(99, 102, 241, 0.3);
  color: #a5b4fc;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  cursor: pointer;
  margin-left: auto;
  transition: all 0.2s;
}

.btn-convert-mini:hover {
  background: rgba(99, 102, 241, 0.25);
  border-color: rgba(99, 102, 241, 0.5);
}

/* Empty State */
.empty-state-new {
  grid-column: 1 / -1;
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
}

.empty-icon {
  font-size: 48px;
  display: block;
  margin-bottom: 16px;
  opacity: 0.5;
}

.empty-state-new h3 {
  margin: 0 0 8px;
  color: white;
  font-size: 18px;
}

.empty-state-new p {
  margin: 0;
  font-size: 14px;
}

.link-view {
  display: block;
  text-align: center;
  font-size: 12px;
  color: var(--primary);
  text-decoration: none;
  border: 1px solid var(--glass-border);
  padding: 6px;
  border-radius: 8px;
}

.link-view, .btn-view-ar {
  display: block;
  text-align: center;
  font-size: 13px;
  color: white;
  text-decoration: none;
  background: var(--primary);
  padding: 8px;
  border-radius: 8px;
  transition: background 0.2s;
}

.link-view:hover, .btn-view-ar:hover {
  background: var(--primary-dark);
}

.card-actions {
  display: flex;
  gap: 8px;
  align-items: center;
}

.btn-qr {
  background: transparent;
  border: 1px solid #06b6d4;
  color: #06b6d4;
  padding: 8px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-qr:hover {
  background: rgba(6, 182, 212, 0.1);
}

.btn-delete {
  background: transparent;
  border: 1px solid #ef4444;
  color: #ef4444;
  padding: 8px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
  font-size: 14px;
}

.btn-delete:hover {
  background: #ef4444;
  color: white;
}

.empty-state {
  grid-column: 1 / -1;
  text-align: center;
  padding: 40px;
  color: var(--text-muted);
}

.glow {
  position: absolute;
  width: 800px;
  height: 800px;
  border-radius: 50%;
  filter: blur(100px);
  opacity: 0.1;
  pointer-events: none;
}

.glow-dashboard {
  background: var(--accent);
  top: 0;
  right: 0;
  transform: translate(30%, -30%);
}

@media (max-width: 768px) {
  .dashboard-page {
    padding: 90px 12px 30px;
  }
  
  .dashboard-container {
    gap: 20px;
  }
  
  .dashboard-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
    padding: 20px;
  }
  
  .dashboard-header h1 {
    font-size: 20px;
  }
  
  .dashboard-subtitle {
    font-size: 13px;
  }
  
  .usage-bar {
    width: 100%;
    flex-wrap: wrap;
    gap: 12px;
  }
  
  .usage-item {
    flex: 1 1 calc(50% - 6px);
    min-width: 120px;
  }
  
  .plan-badge {
    flex: 0 0 100%;
    text-align: center;
  }
  
  /* Tabs Mobile */
  .tabs-nav {
    padding: 6px;
    gap: 6px;
    margin-bottom: 20px;
  }
  
  .tab-btn {
    padding: 12px 16px;
    font-size: 13px;
    gap: 6px;
  }
  
  /* Cards */
  .dashboard-card {
    padding: 20px;
    border-radius: 16px;
  }
  
  .dashboard-card h2 {
    font-size: 17px;
    margin-bottom: 15px;
    padding-bottom: 10px;
  }
  
  /* Model Grid */
  .models-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .model-card {
    padding: 15px;
  }
  
  .model-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }
  
  .card-actions {
    width: 100%;
    justify-content: flex-start;
  }
  
  .upload-form {
    grid-template-columns: 1fr;
  }
  
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  /* Stats */
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  
  .stat-card {
    padding: 15px;
  }
  
  .stat-value {
    font-size: 24px;
  }
  
  /* Bar Chart */
  .bar-chart {
    height: 120px;
  }
}

@media (max-width: 480px) {
  .dashboard-page {
    padding: 85px 10px 20px;
  }
  
  .dashboard-header h1 {
    font-size: 18px;
  }
  
  .tab-btn {
    padding: 10px 12px;
    font-size: 12px;
  }
  
  .usage-item {
    flex: 1 1 100%;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .model-meta {
    flex-direction: column;
    gap: 6px;
  }
  
  .card-actions {
    flex-wrap: wrap;
    gap: 8px;
  }
  
  .card-actions button,
  .card-actions a {
    flex: 1 1 auto;
    text-align: center;
    justify-content: center;
  }
}

/* Showroom Settings */
.card-subtitle {
  color: var(--text-muted);
  font-size: 14px;
  margin-top: -10px;
  margin-bottom: 20px;
}

.showroom-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.showroom-options {
  display: flex;
  flex-direction: column;
  gap: 15px;
  padding: 15px;
  background: rgba(255, 255, 255, 0.03);
  border-radius: 12px;
}

.toggle-label {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
}

.toggle-input {
  display: none;
}

.toggle-switch {
  width: 48px;
  height: 26px;
  background: #444;
  border-radius: 13px;
  position: relative;
  transition: background 0.3s;
}

.toggle-switch::after {
  content: '';
  position: absolute;
  width: 22px;
  height: 22px;
  background: white;
  border-radius: 50%;
  top: 2px;
  left: 2px;
  transition: transform 0.3s;
}

.toggle-input:checked + .toggle-switch {
  background: var(--primary);
}

.toggle-input:checked + .toggle-switch::after {
  transform: translateX(22px);
}

.input-with-prefix {
  display: flex;
  align-items: center;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  overflow: hidden;
}

.input-with-prefix .prefix {
  padding: 12px;
  color: var(--text-muted);
  font-size: 14px;
  background: rgba(0, 0, 0, 0.2);
}

.input-with-prefix input {
  flex: 1;
  border: none;
  background: transparent;
  padding: 12px;
  color: white;
}

.color-input {
  width: 60px;
  height: 40px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}

.showroom-url-box {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px;
  background: rgba(0, 0, 0, 0.3);
  border-radius: 12px;
  flex-wrap: wrap;
}

.url-text {
  flex: 1;
  font-family: monospace;
  font-size: 13px;
  color: var(--primary);
  word-break: break-all;
}

.btn-copy, .btn-preview {
  padding: 8px 12px;
  border-radius: 8px;
  font-size: 13px;
  cursor: pointer;
  text-decoration: none;
}

.btn-copy {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  color: white;
}

.btn-preview {
  background: var(--primary);
  border: none;
  color: white;
}

/* Visibility Select */
.visibility-row {
  margin: 10px 0;
}

.visibility-select {
  width: 100%;
  padding: 8px 12px;
  background: rgba(0, 0, 0, 0.3);
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  color: white;
  font-size: 13px;
  cursor: pointer;
}

.visibility-select option {
  background: #222;
  color: white;
}

/* Model Meta (Price & Category) */
.model-meta {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin: 8px 0;
}

/* Format Badges */
.format-badges {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
  margin: 8px 0;
}

.format-badge {
  font-size: 11px;
  padding: 3px 8px;
  border-radius: 12px;
  font-weight: 500;
}

.format-badge.android {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
  border: 1px solid rgba(16, 185, 129, 0.3);
}

.format-badge.ios {
  background: rgba(99, 102, 241, 0.2);
  color: #6366f1;
  border: 1px solid rgba(99, 102, 241, 0.3);
}

.format-badge.converting {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
  border: 1px solid rgba(245, 158, 11, 0.3);
  animation: pulse 1.5s infinite;
}

.format-badge.failed {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.3);
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

/* Convert Button */
.btn-convert {
  width: 100%;
  padding: 8px 12px;
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.2));
  border: 1px solid rgba(99, 102, 241, 0.4);
  color: #a5b4fc;
  border-radius: 8px;
  font-size: 12px;
  cursor: pointer;
  transition: all 0.2s;
  margin-bottom: 8px;
}

.btn-convert:hover {
  background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(139, 92, 246, 0.3));
  border-color: rgba(99, 102, 241, 0.6);
  color: white;
}

.price-tag {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.category-tag {
  background: rgba(99, 102, 241, 0.2);
  color: var(--primary);
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
}

.btn-edit {
  padding: 8px 12px;
  background: rgba(99, 102, 241, 0.2);
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
}

/* Edit Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(10px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
}

.edit-modal {
  background: #1a1a2e;
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  width: 100%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
  border-bottom: 1px solid var(--glass-border);
}

.modal-header h2 {
  margin: 0;
  font-size: 20px;
}

.btn-close {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: none;
  background: rgba(255,255,255,0.1);
  color: white;
  cursor: pointer;
  font-size: 18px;
}

.modal-body {
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.modal-footer {
  padding: 20px;
  border-top: 1px solid var(--glass-border);
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.form-row-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.btn-secondary {
  background: rgba(255,255,255,0.1);
  border: 1px solid var(--glass-border);
}

/* Specifications */
.specs-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.spec-row {
  display: grid;
  grid-template-columns: 1fr 1fr auto;
  gap: 10px;
}

.btn-remove-spec {
  width: 36px;
  height: 40px;
  border-radius: 8px;
  border: none;
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
  cursor: pointer;
}

.btn-add-spec {
  padding: 10px;
  background: rgba(99, 102, 241, 0.1);
  border: 1px dashed var(--primary);
  border-radius: 8px;
  color: var(--primary);
  cursor: pointer;
  text-align: center;
}

/* AR Options */
.ar-options {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid var(--glass-border);
}

.checkbox-option {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 16px;
  background: rgba(0,0,0,0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s;
}

.checkbox-option:hover {
  background: rgba(255,255,255,0.05);
}

.checkbox-option input[type="checkbox"] {
  width: 22px;
  height: 22px;
  accent-color: var(--primary);
  margin-top: 2px;
}

.checkbox-label {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.checkbox-label strong {
  font-size: 15px;
}

.checkbox-label small {
  color: var(--text-muted);
  font-size: 13px;
}

/* Embed Section */
.embed-section {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid var(--glass-border);
}

.embed-code-section {
  margin-top: 16px;
}

.embed-code-box {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  background: rgba(0,0,0,0.3);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  padding: 16px;
  margin-top: 8px;
}

.embed-code-box code {
  flex: 1;
  font-family: 'Monaco', 'Consolas', monospace;
  font-size: 12px;
  color: #a5b4fc;
  white-space: pre-wrap;
  word-break: break-all;
  line-height: 1.5;
}

.btn-copy-embed {
  padding: 10px 16px;
  background: var(--primary);
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.2s;
}

.btn-copy-embed:hover {
  background: #4f46e5;
}

.embed-hint {
  color: var(--text-muted);
  font-size: 12px;
  margin: 12px 0 0;
}

@media (max-width: 600px) {
  .form-row-2 {
    grid-template-columns: 1fr;
  }
  .spec-row {
    grid-template-columns: 1fr auto;
  }
  .spec-row input:first-child {
    grid-column: 1 / -1;
  }
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 20px;
}

.stat-card {
  background: rgba(99, 102, 241, 0.1);
  border: 1px solid rgba(99, 102, 241, 0.2);
  border-radius: 16px;
  padding: 20px;
  text-align: center;
}

.stat-value {
  font-size: 32px;
  font-weight: 700;
  color: var(--primary);
}

.stat-label {
  font-size: 13px;
  color: var(--text-muted);
  margin-top: 5px;
}

/* Leads List */
.leads-list {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.lead-card {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  padding: 15px;
  position: relative;
}

.lead-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
}

.lead-date {
  color: var(--text-muted);
  font-size: 12px;
}

.lead-info {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
  font-size: 13px;
  color: var(--text-muted);
  margin-bottom: 10px;
}

.lead-model {
  font-size: 13px;
  color: var(--primary);
  margin-bottom: 8px;
}

.lead-message {
  font-size: 14px;
  color: rgba(255,255,255,0.8);
  background: rgba(0,0,0,0.2);
  padding: 10px;
  border-radius: 8px;
}

.btn-delete-lead {
  position: absolute;
  top: 10px;
  right: 10px;
  background: none;
  border: none;
  cursor: pointer;
  opacity: 0.5;
}

.btn-delete-lead:hover {
  opacity: 1;
}

/* Collections */
.collection-form {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.collection-form input {
  flex: 1;
}

.collections-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.collection-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 15px;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
  border-radius: 10px;
}

.collection-info {
  display: flex;
  align-items: center;
  gap: 12px;
}

.collection-color {
  width: 12px;
  height: 12px;
  border-radius: 50%;
}

.collection-count {
  color: var(--text-muted);
  font-size: 13px;
}

.btn-delete-small {
  background: none;
  border: none;
  cursor: pointer;
  opacity: 0.5;
  font-size: 14px;
}

.btn-delete-small:hover {
  opacity: 1;
}
/* Tabs - Redesigned */
.tabs-nav {
  display: flex;
  gap: 8px;
  margin-bottom: 30px;
  overflow-x: auto;
  padding: 8px;
  background: rgba(0, 0, 0, 0.2);
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  scrollbar-width: none;
  -ms-overflow-style: none;
}

.tabs-nav::-webkit-scrollbar {
  display: none;
}

.tab-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  background: transparent;
  border: none;
  padding: 14px 24px;
  border-radius: 12px;
  color: var(--text-muted);
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.3s ease;
  white-space: nowrap;
  position: relative;
}

.tab-btn .tab-icon {
  font-size: 18px;
}

.tab-btn:hover {
  background: rgba(255, 255, 255, 0.05);
  color: var(--text-color);
}

.tab-btn.active {
  background: var(--primary);
  color: white;
  box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
  transform: scale(1.02);
}

.tab-content {
  display: flex;
  flex-direction: column;
  gap: 30px;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Stats Mini */
.stats-mini {
  display: flex;
  gap: 15px;
  margin-bottom: 10px;
}

.stat-badge {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  padding: 8px 16px;
  border-radius: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 13px;
}

.badge-value {
  font-weight: 700;
  color: var(--primary);
}

.card-header-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

/* Upload Form Refinement */
.upload-section {
  background: rgba(255, 255, 255, 0.03);
  border: 1px dashed var(--glass-border);
  border-radius: 16px;
  padding: 20px;
  margin-bottom: 30px;
}

.upload-section h3 {
  margin-top: 0;
  font-size: 16px;
  margin-bottom: 15px;
}

/* Premium Badge - Striking Design */
.premium-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: white;
  background: linear-gradient(135deg, #f59e0b, #ef4444);
  border-radius: 6px;
  box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
  animation: badge-pulse 2s ease-in-out infinite;
}

@keyframes badge-pulse {
  0%, 100% { box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4); }
  50% { box-shadow: 0 4px 16px rgba(245, 158, 11, 0.6); }
}

/* Form Hint */
.form-hint {
  font-size: 13px;
  color: var(--text-muted);
  margin: 4px 0 12px 0;
}

/* Banner Upload */
.banner-upload-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 20px;
  background: rgba(255, 255, 255, 0.03);
  border: 2px dashed var(--glass-border);
  border-radius: 16px;
  color: var(--text-muted);
  font-size: 15px;
  cursor: pointer;
  transition: all 0.2s;
}

.banner-upload-btn:hover {
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--primary);
  color: white;
}

/* Banner Preview */
.banner-preview {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  max-height: 120px;
}

.banner-preview img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.btn-remove-banner {
  position: absolute;
  top: 8px;
  right: 8px;
  width: 28px;
  height: 28px;
  background: rgba(239, 68, 68, 0.9);
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 14px;
  cursor: pointer;
  transition: transform 0.2s;
}

.btn-remove-banner:hover {
  transform: scale(1.1);
}

/* Usage Bar */
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 30px;
  flex-wrap: wrap;
}

.usage-bar {
  display: flex;
  align-items: center;
  gap: 20px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  padding: 12px 20px;
  border-radius: 16px;
}

/* Responsive: Dashboard Header & Usage Bar */
@media (max-width: 768px) {
  .dashboard-header {
    flex-direction: column;
    gap: 16px;
  }
  
  .dashboard-header h1 {
    font-size: 24px;
  }
  
  .usage-bar {
    width: 100%;
    flex-wrap: wrap;
    gap: 12px;
    padding: 12px 16px;
  }
  
  .usage-item {
    flex: 1;
    min-width: 100px;
  }
  
  .plan-badge {
    padding: 4px 10px;
    font-size: 11px;
  }
}

.usage-item {
  min-width: 140px;
}

.usage-label {
  display: flex;
  justify-content: space-between;
  font-size: 13px;
  margin-bottom: 6px;
  color: var(--text-muted);
}

.usage-label strong {
  color: white;
}

.usage-progress {
  height: 6px;
  background: rgba(255,255,255,0.1);
  border-radius: 3px;
  overflow: hidden;
}

.usage-fill {
  height: 100%;
  background: linear-gradient(90deg, #10b981, #34d399);
  border-radius: 3px;
  transition: width 0.5s ease;
}

.usage-fill.at-limit {
  background: linear-gradient(90deg, #ef4444, #f87171);
}

/* Plan Badge */
.plan-badge {
  padding: 6px 14px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border-radius: 8px;
}

.plan-badge.free {
  background: rgba(148, 163, 184, 0.2);
  color: #94a3b8;
  border: 1px solid rgba(148, 163, 184, 0.3);
}

.plan-badge.pro {
  background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(99, 102, 241, 0.2));
  color: #a78bfa;
  border: 1px solid rgba(139, 92, 246, 0.3);
  box-shadow: 0 0 15px rgba(139, 92, 246, 0.1);
}

.plan-badge.enterprise {
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(249, 115, 22, 0.2));
  color: #fbbf24;
  border: 1px solid rgba(245, 158, 11, 0.3);
  box-shadow: 0 0 15px rgba(245, 158, 11, 0.1);
}

/* Period Toggle */
.period-toggle {
  display: flex;
  gap: 6px;
  background: rgba(255,255,255,0.05);
  padding: 4px;
  border-radius: 10px;
}

.period-toggle button {
  padding: 6px 14px;
  font-size: 13px;
  background: transparent;
  border: none;
  color: var(--text-muted);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.period-toggle button.active {
  background: var(--primary);
  color: white;
}

/* Bar Chart */
.chart-container {
  margin-top: 30px;
}

.chart-container h3 {
  margin: 0 0 20px 0;
  font-size: 16px;
  color: var(--text-muted);
}

.bar-chart {
  display: flex;
  align-items: flex-end;
  gap: 4px;
  height: 150px;
  padding: 10px 0;
  border-bottom: 1px solid var(--glass-border);
}

.bar-item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  min-width: 0;
}

.bar {
  width: 100%;
  max-width: 40px;
  background: linear-gradient(to top, var(--primary), #818cf8);
  border-radius: 4px 4px 0 0;
  min-height: 4px;
  position: relative;
  transition: height 0.5s ease;
}

.bar-value {
  position: absolute;
  top: -20px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 11px;
  color: white;
  white-space: nowrap;
}

.bar-label {
  font-size: 10px;
  color: var(--text-muted);
  white-space: nowrap;
}

/* Model Breakdown */
.model-breakdown {
  margin-top: 30px;
}

.model-breakdown h3 {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0 0 15px 0;
  font-size: 16px;
}

.breakdown-table {
  width: 100%;
  border-collapse: collapse;
}

.breakdown-table th,
.breakdown-table td {
  padding: 10px 12px;
  text-align: left;
  border-bottom: 1px solid var(--glass-border);
}

.breakdown-table th {
  font-size: 12px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.breakdown-table .views-cell {
  text-align: right;
  font-weight: 600;
  color: var(--primary);
}

/* ========== SHOWROOM TAB ========== */
.showroom-tab {
  max-width: 900px;
}

.showroom-sections {
  display: flex;
  flex-direction: column;
  gap: 24px;
  margin-top: 24px;
}

/* Status Card */
.showroom-status-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05));
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 20px;
  padding: 28px 32px;
  transition: all 0.4s ease;
}

.showroom-status-card.active {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05));
  border-color: rgba(16, 185, 129, 0.3);
}

.status-content {
  display: flex;
  align-items: center;
  gap: 20px;
}

.status-icon {
  font-size: 36px;
}

.status-text h3 {
  margin: 0;
  font-size: 20px;
  font-weight: 600;
}

.status-text p {
  margin: 4px 0 0;
  color: var(--text-muted);
  font-size: 14px;
}

/* Big Toggle */
.big-toggle {
  position: relative;
  cursor: pointer;
}

.big-toggle input {
  opacity: 0;
  position: absolute;
}

.toggle-track {
  display: block;
  width: 64px;
  height: 36px;
  background: rgba(255,255,255,0.1);
  border-radius: 18px;
  position: relative;
  transition: background 0.3s;
}

.big-toggle input:checked + .toggle-track {
  background: #10b981;
}

.toggle-thumb {
  position: absolute;
  top: 4px;
  left: 4px;
  width: 28px;
  height: 28px;
  background: white;
  border-radius: 50%;
  transition: transform 0.3s;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.big-toggle input:checked + .toggle-track .toggle-thumb {
  transform: translateX(28px);
}

/* Section Headers */
.showroom-section {
  padding: 28px !important;
}

.section-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
}

.section-icon {
  font-size: 24px;
}

.section-header h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
}

.section-desc {
  color: var(--text-muted);
  font-size: 14px;
  margin: -10px 0 20px;
}

/* URL Config */
.url-config {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.slug-input-group {
  display: flex;
  align-items: center;
  background: rgba(0,0,0,0.2);
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid var(--glass-border);
}

.slug-prefix {
  padding: 14px 16px;
  background: rgba(255,255,255,0.05);
  color: var(--text-muted);
  font-size: 14px;
  white-space: nowrap;
}

.slug-input {
  flex: 1;
  padding: 14px 16px;
  background: transparent;
  border: none;
  color: white;
  font-size: 16px;
  font-weight: 500;
}

.slug-input:focus {
  outline: none;
}

.url-actions {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.live-url {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  background: rgba(99, 102, 241, 0.1);
  border-radius: 12px;
  border: 1px solid rgba(99, 102, 241, 0.2);
}

.url-badge {
  padding: 4px 10px;
  background: #10b981;
  color: white;
  font-size: 11px;
  font-weight: 700;
  border-radius: 6px;
  text-transform: uppercase;
}

.url-link {
  color: #818cf8;
  text-decoration: none;
  font-size: 14px;
  word-break: break-all;
}

.url-buttons {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.btn-action {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 20px;
  background: rgba(255,255,255,0.05);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-size: 14px;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.2s;
}

.btn-action:hover {
  background: rgba(255,255,255,0.1);
  border-color: var(--primary);
}

.btn-action.primary {
  background: var(--primary);
  border-color: var(--primary);
}

.btn-action.primary:hover {
  opacity: 0.9;
}

/* Color Picker */
.color-picker-row {
  display: flex;
  align-items: center;
  gap: 20px;
  flex-wrap: wrap;
}

.color-picker-large {
  width: 60px;
  height: 60px;
  border: none;
  border-radius: 16px;
  cursor: pointer;
  padding: 0;
}

.color-preview {
  width: 120px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.color-hex {
  color: white;
  text-shadow: 0 1px 3px rgba(0,0,0,0.3);
  font-weight: 600;
  font-size: 14px;
}

.color-presets {
  display: flex;
  gap: 10px;
}

.color-preset {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.2s;
}

.color-preset:hover {
  transform: scale(1.1);
}

.color-preset.active {
  border-color: white;
  box-shadow: 0 0 12px rgba(255,255,255,0.5);
}

/* Banner Section */
.premium-section {
  border: 1px dashed rgba(245, 158, 11, 0.3);
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.03) 0%, transparent 100%);
}

.banner-config {
  margin-top: 16px;
}

.banner-current {
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  max-height: 200px;
}

.banner-current img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.banner-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s;
}

.banner-current:hover .banner-overlay {
  opacity: 1;
}

.btn-remove {
  padding: 12px 24px;
  background: rgba(239, 68, 68, 0.9);
  border: none;
  border-radius: 12px;
  color: white;
  font-size: 14px;
  cursor: pointer;
}

.banner-upload-zone {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 48px;
  border: 2px dashed var(--glass-border);
  border-radius: 16px;
  cursor: pointer;
  transition: all 0.3s;
}

.banner-upload-zone:hover {
  border-color: var(--primary);
  background: rgba(99, 102, 241, 0.05);
}

.upload-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.upload-icon {
  font-size: 36px;
}

.upload-text {
  font-size: 16px;
  font-weight: 500;
}

.upload-hint {
  font-size: 13px;
  color: var(--text-muted);
}

/* Save Button */
/* Visibility Options */
.visibility-options {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 24px;
}

.visibility-option {
  display: block;
  padding: 16px;
  background: rgba(0,0,0,0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s;
}

.visibility-option:hover {
  background: rgba(255,255,255,0.05);
  border-color: rgba(255,255,255,0.15);
}

.visibility-option.active {
  border-color: var(--primary);
  background: rgba(99, 102, 241, 0.1);
}

.visibility-option input[type="radio"] {
  display: none;
}

.option-content {
  display: flex;
  align-items: center;
  gap: 16px;
}

.option-icon {
  font-size: 28px;
}

.option-text strong {
  display: block;
  font-size: 15px;
  margin-bottom: 4px;
}

.option-text p {
  margin: 0;
  font-size: 13px;
  color: var(--text-muted);
}

/* Private Link Section */
.private-link-section {
  margin-top: 24px;
}

.private-link-box {
  background: rgba(0,0,0,0.2);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  padding: 20px;
}

.link-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.link-hint {
  color: var(--text-muted);
  font-size: 12px;
}

.link-row {
  display: flex;
  gap: 12px;
}

.private-link-input {
  flex: 1;
  padding: 12px 16px;
  background: rgba(0,0,0,0.3);
  border: 1px solid var(--glass-border);
  border-radius: 10px;
  color: white;
  font-size: 14px;
  font-family: monospace;
}

.btn-copy {
  padding: 12px 20px;
  background: var(--primary);
  border: none;
  border-radius: 10px;
  color: white;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-copy:hover {
  background: #4f46e5;
}

.link-pending {
  color: var(--text-muted);
  font-size: 14px;
  margin: 0;
}

/* Password Section */
.password-section {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid var(--glass-border);
}

.password-input {
  width: 100%;
  padding: 14px 18px;
  background: rgba(0,0,0,0.3);
  border: 1px solid var(--glass-border);
  border-radius: 12px;
  color: white;
  font-size: 15px;
}

.password-input:focus {
  outline: none;
  border-color: var(--primary);
}

/* URL Badge Variants */
.url-badge.public {
  background: rgba(16, 185, 129, 0.15);
  color: #34d399;
}

.url-badge.private {
  background: rgba(99, 102, 241, 0.15);
  color: #a5b4fc;
}

.showroom-save {
  margin-top: 8px;
}

.btn-save-showroom {
  width: 100%;
  padding: 18px 32px;
  background: linear-gradient(135deg, var(--primary), #8b5cf6);
  border: none;
  border-radius: 16px;
  color: white;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
}

.btn-save-showroom:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
}

/* Custom Domain (Enterprise) */
.enterprise-section {
  border: 1px solid rgba(245, 158, 11, 0.3);
  background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), transparent);
}

.enterprise-badge {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.domain-status-card {
  padding: 20px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
}

.domain-status-card.pending {
  border-color: rgba(245, 158, 11, 0.5);
  background: rgba(245, 158, 11, 0.1);
}

.domain-status-card.active {
  border-color: rgba(16, 185, 129, 0.5);
  background: rgba(16, 185, 129, 0.1);
}

.domain-status-card.rejected {
  border-color: rgba(239, 68, 68, 0.5);
  background: rgba(239, 68, 68, 0.1);
}

.domain-info {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
}

.domain-url {
  font-family: monospace;
  font-size: 16px;
  font-weight: 600;
  color: var(--primary);
}

.domain-badge {
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 600;
}

.domain-badge.pending {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
}

.domain-badge.active {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
}

.domain-badge.rejected {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
}

.domain-hint {
  margin: 0;
  font-size: 13px;
  color: var(--text-muted);
}

.domain-hint.success {
  color: #10b981;
}

.domain-hint.success a {
  color: #10b981;
  text-decoration: underline;
}

.domain-request-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
</style>
