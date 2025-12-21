<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()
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
  theme_color: '#6366f1',
  showroom_banner: ''
})
const bannerFile = ref<File | null>(null)

// Models
const models = ref<any[]>([])
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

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
    toast.success('Bannière supprimée')
  } catch (e) {
    toast.error('Erreur lors de la suppression')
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
    
    toast.success('Profil mis à jour !')
    logoFile.value = null
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    toast.error('Échec de la mise à jour')
  }
}

const updateShowroom = async () => {
  try {
    const formData = new FormData()
    formData.append('showroom_enabled', showroomForm.value.showroom_enabled ? '1' : '0')
    formData.append('showroom_slug', showroomForm.value.showroom_slug || '')
    formData.append('theme_color', showroomForm.value.theme_color || '')
    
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
    
    bannerFile.value = null
    toast.success('Showroom mis à jour !')
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    toast.error('Échec: ' + (e.message || 'Unknown error'))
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
  if (!confirm(`Supprimer "${model.name}" ? Cette action est irréversible.`)) return
  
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
  available: '✅ Disponible',
  out_of_stock: '❌ Rupture',
  coming_soon: '🔜 Bientôt',
  discontinued: '⛔ Arrêté'
}

const formatPrice = (price: any, currency: string) => {
  if (!price) return ''
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency }).format(price)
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
  if (user.value) {
    syncForms()
  } else {
    await fetchUser()
    if (user.value) syncForms()
  }
  await Promise.all([fetchModels(), fetchLeads(), fetchAnalytics(), fetchCollections(), fetchUsage()])
})
</script>

<template>
  <div class="dashboard-page">
    <AppHeader />
    <div class="dashboard-container">
      
      <!-- Header -->
      <div class="dashboard-header">
        <div>
          <h1>📊 Tableau de bord</h1>
          <p class="dashboard-subtitle">Bienvenue, {{ user?.name }} 👋</p>
        </div>
        
        <!-- Usage Bar -->
        <div v-if="usage" class="usage-bar">
          <div class="usage-item">
            <div class="usage-label">
              <span>📦 Modèles</span>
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
              <span>📁 Collections</span>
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
          📦 Produits
        </button>
        <button 
          @click="activeTab = 'activity'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'activity' }"
        >
          📈 Activité
        </button>
        <button 
          @click="activeTab = 'settings'" 
          class="tab-btn" 
          :class="{ active: activeTab === 'settings' }"
        >
          ⚙️ Paramètres
        </button>
      </div>

      <!-- Tab: Products -->
      <div v-if="activeTab === 'products'" class="tab-content">
        <!-- Stats Summary Mini -->
        <div class="stats-mini">
          <div class="stat-badge">
            <span class="badfe-label">Modèles</span>
            <span class="badge-value">{{ models.length }}</span>
          </div>
          <div class="stat-badge">
             <span class="badfe-label">Collections</span>
             <span class="badge-value">{{ collections.length }}</span>
          </div>
        </div>

        <!-- 3D Models -->
        <div class="dashboard-card">
          <div class="card-header-flex">
            <h2>3D Models</h2>
            <!-- Upload Form Inline Toggle? Or just Keep it -->
          </div>
          
          <!-- Upload Form -->
          <div class="upload-section">
            <h3>Ajouter un modèle</h3>
            <form @submit.prevent="uploadModel" class="upload-form">
              <input v-model="modelName" placeholder="Nom du modèle" required />
              <input v-model="modelDesc" placeholder="Description courte" />
              <div class="file-input-wrapper">
                <input type="file" @change="handleFileChange" accept=".glb,.gltf,.zip" required />
              </div>
              <button type="submit" :disabled="uploading" class="btn btn-success">
                {{ uploading ? 'Upload...' : '⬆️ Upload' }}
              </button>
            </form>
          </div>

          <!-- List -->
          <div class="models-grid">
            <div v-for="model in models" :key="model.id" class="model-card">
               <div class="model-preview">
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
                </div>
               <h4>{{ model.name }}</h4>
               <p>{{ model.description }}</p>
               
               <div class="model-meta">
                 <span v-if="model.price" class="price-tag">{{ formatPrice(model.price, model.currency || 'EUR') }}</span>
                 <span v-if="model.category" class="category-tag">{{ model.category }}</span>
               </div>
               
               <div class="visibility-row">
                 <select 
                   :value="model.visibility || 'private'" 
                   @change="updateVisibility(model, ($event.target as HTMLSelectElement).value)"
                   class="visibility-select"
                 >
                   <option value="private">🔒 Privé</option>
                   <option value="public">🌐 Public</option>
                   <option value="featured">⭐ Featured</option>
                 </select>
               </div>
               
               <div class="card-actions">
                 <button @click="openQR(model)" class="btn-qr" title="QR Code">📱</button>
                 <button @click="openEditModal(model)" class="btn-edit" title="Éditer">✏️</button>
                 <NuxtLink :to="`/viewer?modelId=${model.id}`" class="btn-view-ar">AR</NuxtLink>
                 <button @click="deleteModel(model)" class="btn-delete" title="Supprimer">🗑️</button>
               </div>
            </div>
            <div v-if="models.length === 0" class="empty-state">
              Aucun modèle pour le moment.
            </div>
          </div>
        </div>

        <!-- Collections -->
        <div class="dashboard-card">
          <h2>📁 Collections</h2>
          <div class="collection-form">
            <input v-model="newCollectionName" placeholder="Nouvelle collection..." @keyup.enter="createCollection" />
            <button @click="createCollection" class="btn btn-primary">+ Créer</button>
          </div>
          <div v-if="collections.length === 0" class="empty-state">
            Aucune collection. Créez-en une pour organiser vos modèles.
          </div>
          <div v-else class="collections-list">
            <div v-for="col in collections" :key="col.id" class="collection-item">
              <div class="collection-info">
                <span class="collection-color" :style="{ background: col.color }"></span>
                <strong>{{ col.name }}</strong>
                <span class="collection-count">{{ col.models_count || 0 }} modèle(s)</span>
              </div>
              <button @click="deleteCollection(col)" class="btn-delete-small">🗑️</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Activity -->
      <div v-if="activeTab === 'activity'" class="tab-content">
        <!-- Analytics Chart -->
        <div v-if="analytics" class="dashboard-card">
          <div class="card-header-flex">
            <h2>📊 Statistiques</h2>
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
              <div class="stat-value">{{ leads.length }}</div>
              <div class="stat-label">Demandes reçues</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{ models.length }}</div>
              <div class="stat-label">Modèles actifs</div>
            </div>
          </div>
          
          <!-- Chart -->
          <div v-if="analytics.chart_data" class="chart-container">
            <h3>Vues par jour</h3>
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
          
          <!-- Pro: Model Breakdown -->
          <div v-if="analytics.model_breakdown && analytics.model_breakdown.length > 0" class="model-breakdown">
            <h3>
              Vues par modèle 
              <span class="premium-badge">PRO</span>
            </h3>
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

        <!-- Leads -->
        <div class="dashboard-card">
          <h2>📧 Demandes de Devis ({{ leads.length }})</h2>
          <div v-if="leads.length === 0" class="empty-state">
            Aucune demande reçue pour le moment.
          </div>
          <div v-else class="leads-list">
            <div v-for="lead in leads" :key="lead.id" class="lead-card">
              <div class="lead-header">
                <strong>{{ lead.name }}</strong>
                <span class="lead-date">{{ new Date(lead.created_at).toLocaleDateString('fr-FR') }}</span>
              </div>
              <div class="lead-info">
                <span>📧 {{ lead.email }}</span>
                <span v-if="lead.phone">📞 {{ lead.phone }}</span>
                <span v-if="lead.company">🏢 {{ lead.company }}</span>
              </div>
              <div v-if="lead.model" class="lead-model">
                Produit : <strong>{{ lead.model.name }}</strong>
              </div>
              <div v-if="lead.message" class="lead-message">{{ lead.message }}</div>
              <button @click="deleteLead(lead)" class="btn-delete-lead">🗑️</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Settings -->
      <div v-if="activeTab === 'settings'" class="tab-content">
        <!-- Company Info -->
        <div class="dashboard-card">
          <h2>🏢 Informations Entreprise</h2>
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
                  <label>Nom de l'entreprise</label>
                  <input v-model="companyForm.company_name" placeholder="Votre entreprise" />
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

        <!-- Showroom Settings -->
        <div class="dashboard-card">
          <h2>🌐 Configuration Showroom</h2>
          <p class="card-subtitle">Personnalisez votre espace public</p>
          
          <div class="showroom-form">
            <div class="form-row">
              <label class="toggle-label">
                <input type="checkbox" v-model="showroomForm.showroom_enabled" @change="updateShowroom" class="toggle-input" />
                <span class="toggle-switch"></span>
                <span>Activer le Showroom</span>
              </label>
            </div>

            <div v-if="showroomForm.showroom_enabled" class="showroom-options">
              <div class="form-group">
                <label>Slug URL (Adresse web)</label>
                <div class="input-with-prefix">
                  <span class="prefix">arviso.com/showroom/</span>
                  <input v-model="showroomForm.showroom_slug" placeholder="mon-entreprise" pattern="[a-z0-9-]+" />
                </div>
              </div>

              <div class="form-group">
                <label>Couleur principale</label>
                <div class="color-picker-wrapper">
                  <input type="color" v-model="showroomForm.theme_color" class="color-input" />
                  <span class="color-value">{{ showroomForm.theme_color }}</span>
                </div>
              </div>

              <!-- Banner Upload (Premium only) -->
              <div class="form-group banner-upload">
                <label>
                  Bannière Header 
                  <span class="premium-badge">PRO</span>
                </label>
                <p class="form-hint">Image de fond en filigrane (1920x400 recommandé)</p>
                <div v-if="showroomForm.showroom_banner" class="banner-preview">
                  <img :src="`/storage/${showroomForm.showroom_banner}`" alt="Bannière" />
                  <button type="button" @click="removeBanner" class="btn-remove-banner">✕</button>
                </div>
                <label v-else class="banner-upload-btn">
                  <input type="file" @change="handleBannerChange" accept="image/*" hidden />
                  🖼️ Télécharger une bannière
                </label>
              </div>

              <div v-if="showroomUrl" class="showroom-url-box">
                <span class="url-text">{{ showroomUrl }}</span>
                <button type="button" @click="copyShowroomUrl" class="btn-copy">📋 Copier</button>
                <a :href="showroomUrl" target="_blank" class="btn-preview">🔗 Voir en ligne</a>
              </div>
            </div>

            <button type="button" @click="updateShowroom" class="btn btn-primary">💾 Sauvegarder Showroom</button>
          </div>
        </div>
      </div>

    </div>

    
    <!-- Edit Modal -->
    <div v-if="editingModel" class="modal-overlay" @click.self="closeEditModal">
      <div class="edit-modal">
        <div class="modal-header">
          <h2>Éditer le produit</h2>
          <button @click="closeEditModal" class="btn-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="form-group">
            <label>Nom</label>
            <input v-model="editForm.name" placeholder="Nom du produit" />
          </div>
          
          <div class="form-group">
            <label>Description courte</label>
            <input v-model="editForm.description" placeholder="Description courte (max 500 car.)" />
          </div>
          
          <div class="form-group">
            <label>Description détaillée</label>
            <textarea v-model="editForm.long_description" rows="4" placeholder="Description détaillée du produit..."></textarea>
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
            <label>📁 Collection</label>
            <select v-model="editForm.collection_id">
              <option :value="null">-- Aucune collection --</option>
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
        </div>
        
        <div class="modal-footer">
          <button @click="closeEditModal" class="btn btn-secondary">Annuler</button>
          <button @click="saveModel" class="btn btn-primary">Enregistrer</button>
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
.upload-section {
  background: rgba(255, 255, 255, 0.03);
  padding: 20px;
  border-radius: 16px;
  margin-bottom: 30px;
}

.upload-section h3 {
  margin-top: 0;
  font-size: 16px;
  margin-bottom: 15px;
}

.upload-form {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr auto;
  gap: 15px;
  align-items: center;
}

/* Models Grid */
.models-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

.model-card {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 15px;
  transition: transform 0.2s;
}

.model-card:hover {
  transform: translateY(-5px);
  background: rgba(255, 255, 255, 0.05);
}

.model-preview {
  height: 140px;
  background: rgba(0, 0, 0, 0.3);
  border-radius: 12px;
  margin-bottom: 12px;
  overflow: hidden;
  position: relative;
}

.model-preview model-viewer {
  width: 100%;
  height: 100%;
  --poster-color: transparent;
  pointer-events: none;
}

.model-card h4 {
  margin: 0 0 5px 0;
  font-size: 16px;
}

.model-card p {
  font-size: 12px;
  color: var(--text-muted);
  margin: 0 0 10px 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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
  .upload-form {
    grid-template-columns: 1fr;
  }
  .form-grid {
    grid-template-columns: 1fr;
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
/* Tabs */
.tabs-nav {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  overflow-x: auto;
  padding-bottom: 5px;
}

.tab-btn {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  padding: 10px 20px;
  border-radius: 12px;
  color: var(--text-muted);
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.tab-btn:hover {
  background: rgba(255, 255, 255, 0.1);
  color: var(--text-color);
}

.tab-btn.active {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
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
  background: rgba(100, 116, 139, 0.3);
  color: #94a3b8;
}

.plan-badge.pro {
  background: linear-gradient(135deg, #f59e0b, #ef4444);
  color: white;
}

.plan-badge.enterprise {
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: white;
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
</style>
