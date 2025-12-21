<script setup lang="ts">
definePageMeta({
  middleware: 'auth'
})

const { user, fetchUser, token } = useAuth()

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
  theme_color: '#6366f1'
})

// Models
const models = ref<any[]>([])
const modelFile = ref<File | null>(null)
const modelName = ref('')
const modelDesc = ref('')
const uploading = ref(false)

// Logo
const logoFile = ref<File | null>(null)

// Computed
const showroomUrl = computed(() => {
  if (showroomForm.value.showroom_slug) {
    return `${window.location.origin}/showroom/${showroomForm.value.showroom_slug}`
  }
  return ''
})

// Init data
onMounted(async () => {
  if (user.value) {
    syncForms()
  } else {
    await fetchUser()
    if (user.value) syncForms()
  }
  await fetchModels()
})

const syncForms = () => {
  if (!user.value) return
  companyForm.value = { 
    company_name: user.value.company_name || '',
    company_description: user.value.company_description || '',
    company_logo: user.value.company_logo || ''
  }
  showroomForm.value = {
    showroom_enabled: user.value.showroom_enabled || false,
    showroom_slug: user.value.showroom_slug || '',
    theme_color: user.value.theme_color || '#6366f1'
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
    
    alert('Profil mis à jour !')
    logoFile.value = null
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    alert('Échec de la mise à jour')
  }
}

const updateShowroom = async () => {
  try {
    const response = await fetch('/api/user/showroom', {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: JSON.stringify(showroomForm.value)
    })
    
    if (!response.ok) {
      const data = await response.json()
      throw new Error(data.message || 'Update failed')
    }
    
    alert('Showroom mis à jour !')
    await fetchUser()
    if (user.value) syncForms()
  } catch (e: any) {
    alert('Échec: ' + (e.message || 'Unknown error'))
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
    alert('Échec du changement de visibilité')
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
    alert('Modèle uploadé !')
    modelFile.value = null
    modelName.value = ''
    modelDesc.value = ''
    await fetchModels()
  } catch (e) {
    alert('Échec de l\'upload')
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
    alert('Échec de la suppression')
  }
}

const copyShowroomUrl = () => {
  navigator.clipboard.writeText(showroomUrl.value)
  alert('URL copiée !')
}
</script>

<template>
  <div class="dashboard-page">
    <AppHeader />
    <div class="dashboard-container">
      
      <!-- Header -->
      <div class="dashboard-header">
        <h1>Dashboard</h1>
        <div class="user-actions">
           <NuxtLink to="/studio" class="btn-studio">✨ Open Studio</NuxtLink>
           <span>{{ user?.name }}</span>
           <button @click="useAuth().logout()" class="btn-logout">Logout</button>
        </div>
      </div>

      <!-- Company Info -->
      <div class="dashboard-card">
        <h2>Company Information</h2>
        <form @submit.prevent="updateProfile" class="dashboard-form">
          <div class="form-grid">
            <div class="form-group">
              <label>Company Name</label>
              <input v-model="companyForm.company_name" placeholder="Enter company name" />
            </div>
            <div class="form-group">
              <label>Logo</label>
              <div class="logo-upload-area">
                <img v-if="companyForm.company_logo" :src="`/storage/${companyForm.company_logo}`" class="logo-preview" alt="Logo" />
                <div v-else class="logo-placeholder">No logo</div>
                <input type="file" @change="handleLogoChange" accept="image/*" class="file-input" />
                <span v-if="logoFile" class="file-name">{{ logoFile.name }}</span>
              </div>
            </div>
            <div class="form-group full-width">
              <label>Description</label>
              <textarea v-model="companyForm.company_description" rows="3" placeholder="Tell us about your company"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Save Info</button>
        </form>
      </div>

      <!-- Showroom Settings -->
      <div class="dashboard-card">
        <h2>🌐 Showroom Public</h2>
        <p class="card-subtitle">Partagez un lien avec vos clients pour visualiser vos modèles en AR</p>
        
        <div class="showroom-form">
          <div class="form-row">
            <label class="toggle-label">
              <input type="checkbox" v-model="showroomForm.showroom_enabled" class="toggle-input" />
              <span class="toggle-switch"></span>
              <span>Activer le Showroom</span>
            </label>
          </div>

          <div v-if="showroomForm.showroom_enabled" class="showroom-options">
            <div class="form-group">
              <label>Slug URL</label>
              <div class="input-with-prefix">
                <span class="prefix">/showroom/</span>
                <input v-model="showroomForm.showroom_slug" placeholder="mon-entreprise" pattern="[a-z0-9-]+" />
              </div>
            </div>

            <div class="form-group">
              <label>Couleur du thème</label>
              <input type="color" v-model="showroomForm.theme_color" class="color-input" />
            </div>

            <div v-if="showroomUrl" class="showroom-url-box">
              <span class="url-text">{{ showroomUrl }}</span>
              <button type="button" @click="copyShowroomUrl" class="btn-copy">📋 Copier</button>
              <a :href="showroomUrl" target="_blank" class="btn-preview">🔗 Voir</a>
            </div>
          </div>

          <button type="button" @click="updateShowroom" class="btn btn-primary">Enregistrer Showroom</button>
        </div>
      </div>

      <!-- 3D Models -->
      <div class="dashboard-card">
        <h2>3D Models</h2>
        
        <!-- Upload Form -->
        <div class="upload-section">
          <h3>Upload New Model</h3>
          <form @submit.prevent="uploadModel" class="upload-form">
            <input v-model="modelName" placeholder="Model Name" required />
            <input v-model="modelDesc" placeholder="Description" />
            <div class="file-input-wrapper">
              <input type="file" @change="handleFileChange" accept=".glb,.gltf,.zip" required />
            </div>
            <button type="submit" :disabled="uploading" class="btn btn-success">
              {{ uploading ? 'Uploading...' : 'Upload Model' }}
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
             
             <!-- Visibility Select -->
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
               <NuxtLink :to="`/viewer?modelId=${model.id}`" class="btn-view-ar">View in AR</NuxtLink>
               <button @click="deleteModel(model)" class="btn-delete" title="Supprimer">🗑️</button>
             </div>
          </div>
          <div v-if="models.length === 0" class="empty-state">
            No models uploaded yet.
          </div>
        </div>
      </div>

    </div>
    
    <div class="glow glow-dashboard"></div>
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

/* Logo Upload */
.logo-upload-area {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.logo-preview {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border-radius: 12px;
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid var(--glass-border);
}

.logo-placeholder {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(0, 0, 0, 0.2);
  border: 1px dashed var(--glass-border);
  border-radius: 12px;
  font-size: 12px;
  color: var(--text-muted);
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
</style>
